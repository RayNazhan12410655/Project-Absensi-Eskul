<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $todayAttendance = $user->today_attendance;
        $monthlyAttendance = $user->monthly_attendance;
        $stats = $user->attendance_stats;

        return view('attendance.index', compact('todayAttendance', 'monthlyAttendance', 'stats'));
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $today = today();

        // Check if already checked in today
        $existingAttendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($existingAttendance && $existingAttendance->check_in) {
            return back()->with('error', 'You have already checked in today.');
        }

        $checkInTime = now()->format('H:i:s');
        $status = $this->determineStatus($checkInTime);

        if ($existingAttendance) {
            $existingAttendance->update([
                'check_in' => $checkInTime,
                'status' => $status
            ]);
        } else {
            Attendance::create([
                'user_id' => $user->id,
                'date' => $today,
                'check_in' => $checkInTime,
                'status' => $status
            ]);
        }

        return back()->with('success', 'Check-in successful!');
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = today();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in) {
            return back()->with('error', 'You must check-in first before checking out.');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'You have already checked out today.');
        }

        $checkOutTime = now()->format('H:i:s');
        $workingHours = $this->calculateWorkingHours($attendance->check_in, $checkOutTime);

        $attendance->update([
            'check_out' => $checkOutTime,
            'working_hours' => $workingHours
        ]);

        return back()->with('success', 'Check-out successful!');
    }

    public function adminIndex()
    {
        $query = Attendance::with('user');

        if (request('trashed') === 'true') {
            $query->onlyTrashed();
        }

        if (request('user_id')) {
            $query->where('user_id', request('user_id'));
        }

        if (request('date_from')) {
            $query->where('date', '>=', request('date_from'));
        }

        if (request('date_to')) {
            $query->where('date', '<=', request('date_to'));
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $users = User::all();
        $stats = $this->getOverallStats();

        return view('admin.attendance.index', compact('attendances', 'users', 'stats'));
    }

    public function adminShow(User $user)
    {
        $attendances = $user->attendances()
            ->orderBy('date', 'desc')
            ->paginate(30);

        $stats = $user->attendance_stats;

        return view('admin.attendance.show', compact('user', 'attendances', 'stats'));
    }

    public function adminCreate()
    {
        $users = User::all();
        return view('admin.attendance.create', compact('users'));
    }

    public function adminStore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day',
            'notes' => 'nullable|string'
        ]);

        $attendance = Attendance::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'date' => $request->date
            ],
            [
                'check_in' => $request->check_in,
                'check_out' => $request->check_out,
                'status' => $request->status,
                'notes' => $request->notes,
                'working_hours' => $request->check_in && $request->check_out
                    ? $this->calculateWorkingHours($request->check_in, $request->check_out)
                    : null
            ]
        );

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance record created successfully.');
    }

    public function adminEdit(Attendance $attendance)
    {
        $users = User::all();
        return view('admin.attendance.edit', compact('attendance', 'users'));
    }

    public function adminUpdate(Request $request, Attendance $attendance)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day',
            'notes' => 'nullable|string'
        ]);

        $attendance->update([
            'user_id' => $request->user_id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => $request->status,
            'notes' => $request->notes,
            'working_hours' => $request->check_in && $request->check_out
                ? $this->calculateWorkingHours($request->check_in, $request->check_out)
                : null
        ]);

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance record updated successfully.');
    }

    public function adminDestroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('admin.attendance.index')->with('success', 'Attendance record deleted successfully.');
    }

    public function adminRestore($id)
    {
        $attendance = Attendance::withTrashed()->findOrFail($id);
        $attendance->restore();
        return redirect()->route('admin.attendance.index')->with('success', 'Attendance record restored successfully.');
    }

    public function adminForceDelete($id)
    {
        $attendance = Attendance::withTrashed()->findOrFail($id);
        $attendance->forceDelete();
        return redirect()->route('admin.attendance.index')->with('success', 'Attendance record permanently deleted.');
    }

    public function export(Request $request)
    {
        $date = $request->get('date');
        return Excel::download(new AttendanceExport($date), 'attendance_' . ($date ?: 'all') . '.xlsx');
    }

    private function determineStatus($checkInTime)
    {
        $checkInCarbon = Carbon::createFromFormat('H:i:s', $checkInTime);
        $lateThreshold = Carbon::createFromTime(9, 0, 0); // 9:00 AM

        return $checkInCarbon->greaterThan($lateThreshold) ? 'late' : 'present';
    }

    private function calculateWorkingHours($checkIn, $checkOut)
    {
        $checkInCarbon = $this->parseTime($checkIn);
        $checkOutCarbon = $this->parseTime($checkOut);

        $diffInMinutes = $checkOutCarbon->diffInMinutes($checkInCarbon);
        return round($diffInMinutes / 60, 2);
    }

    private function parseTime($time)
    {
        if ($time instanceof Carbon) {
            return $time;
        }

        // Try H:i:s first, then H:i if fails
        try {
            return Carbon::createFromFormat('H:i:s', $time);
        } catch (\Exception $e) {
            try {
                return Carbon::createFromFormat('H:i', $time)->second(0);
            } catch (\Exception $e) {
                throw new \Exception('Invalid time format: ' . $time);
            }
        }
    }

    private function getOverallStats()
    {
        $thisMonth = Attendance::thisMonth()->get();

        return [
            'total_records' => $thisMonth->count(),
            'present_count' => $thisMonth->where('status', 'present')->count(),
            'absent_count' => $thisMonth->where('status', 'absent')->count(),
            'late_count' => $thisMonth->where('status', 'late')->count(),
            'half_day_count' => $thisMonth->where('status', 'half_day')->count(),
            'total_working_hours' => $thisMonth->sum('working_hours')
        ];
    }
}
