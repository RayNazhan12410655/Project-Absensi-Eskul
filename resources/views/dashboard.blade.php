<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-4 lg:px-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Today's Status -->
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Status Hari Ini</h3>
                            @if($todayAttendance)
                                <p class="text-2xl font-bold text-blue-600">
                                    {{ $todayAttendance->check_in ? 'Sudah Check In' : 'Belum Check In' }}
                                </p>
                                @if($todayAttendance->check_in)
                                    <p class="text-sm text-blue-600">Check-in: {{ $todayAttendance->check_in ?: 'Belum check in' }}</p>
                                @endif
                            @else
                                <p class="text-2xl font-bold text-gray-600">Belum Check In</p>
                            @endif
                        </div>

                        <!-- Monthly Stats -->
                        <div class="bg-green-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Bulan Ini</h3>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['present_days'] }} Hari</p>
                            <p class="text-sm text-green-600">Hadir</p>
                        </div>

                        <!-- Working Hours -->
                        <div class="bg-purple-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Total Jam</h3>
                            <p class="text-2xl font-bold text-purple-600">{{ number_format($stats['total_hours'], 1) }}j</p>
                            <p class="text-sm text-purple-600">Bulan Ini</p>
                        </div>

                        <!-- Late Days -->
                        <div class="bg-yellow-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-800 mb-2">Hari Terlambat</h3>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late_days'] }}</p>
                            <p class="text-sm text-yellow-600">Bulan Ini</p>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Aksi Cepat</h3>
                        <div class="flex space-x-4">
                            @if(!$todayAttendance || !$todayAttendance->check_in)
                                <form method="POST" action="{{ route('attendance.check-in') }}">
                                    @csrf
                                    <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                        Masuk
                                    </button>
                                </form>
                            @else
                                <span class="bg-gray-300 text-gray-600 font-bold py-2 px-4 rounded cursor-not-allowed">
                                    Sudah Check In
                                </span>
                            @endif

                            @if($todayAttendance && $todayAttendance->check_in && !$todayAttendance->check_out)
                                <form method="POST" action="{{ route('attendance.check-out') }}">
                                    @csrf
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                        Check Out
                                    </button>
                                </form>
                            @else
                                <span class="bg-gray-300 text-gray-600 font-bold py-2 px-4 rounded cursor-not-allowed">
                                    Check Out
                                </span>
                            @endif

                            <a href="{{ route('attendance.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                    <!-- Recent Attendance -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Absensi Terbaru</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check In</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check Out</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jam</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($monthlyAttendance as $attendance)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $attendance->date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->check_in ? $attendance->check_in->format('H:i') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->check_out ? $attendance->check_out->format('H:i') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->formatted_working_hours }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    @if($attendance->status === 'present') bg-green-100 text-green-800
                                                    @elseif($attendance->status === 'absent') bg-red-100 text-red-800
                                                    @elseif($attendance->status === 'late') bg-yellow-100 text-yellow-800
                                                    @else bg-orange-100 text-orange-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                                Tidak ada catatan absensi ditemukan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
