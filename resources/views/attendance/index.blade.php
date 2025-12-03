<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Catatan Absensi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Monthly Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-blue-800">Total Hari</h3>
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['total_days'] }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-green-800">Hadir</h3>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['present_days'] }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-yellow-800">Terlambat</h3>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late_days'] }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg">
                            <h3 class="font-semibold text-red-800">Tidak Hadir</h3>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['absent_days'] }}</p>
                        </div>
                    </div>

                    <!-- Today's Attendance -->
                    @if($todayAttendance)
                        <div class="mb-8 p-6 bg-gray-50 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Absensi Hari Ini</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <strong>Check In:</strong> {{ $todayAttendance->check_in ?: 'Belum check in' }}
                                </div>
                                <div>
                                    <strong>Check Out:</strong> {{ $todayAttendance->check_out ?: 'Belum check out' }}
                                </div>
                                <div>
                                    <strong>Status:</strong>
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full
                                        @if($todayAttendance->status === 'present') bg-green-100 text-green-800
                                        @elseif($todayAttendance->status === 'absent') bg-red-100 text-red-800
                                        @elseif($todayAttendance->status === 'late') bg-yellow-100 text-yellow-800
                                        @else bg-orange-100 text-orange-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $todayAttendance->status)) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Check In/Out Buttons -->
                            <div class="mt-4 flex space-x-4">
                                @if(!$todayAttendance->check_in)
                                    <form method="POST" action="{{ route('attendance.check-in') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                            Check In Sekarang
                                        </button>
                                    </form>
                                @endif

                                @if($todayAttendance->check_in && !$todayAttendance->check_out)
                                    <form method="POST" action="{{ route('attendance.check-out') }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                            Check Out Sekarang
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="mb-8 p-6 bg-yellow-50 rounded-lg">
                            <h3 class="text-lg font-semibold mb-4">Tidak Ada Catatan Absensi Hari Ini</h3>
                            <form method="POST" action="{{ route('attendance.check-in') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                    Check In Sekarang
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- Monthly Attendance Table -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Catatan Absensi Bulanan</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Hari</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check In</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check Out</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Jam Kerja</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($monthlyAttendance as $attendance)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $attendance->date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->date->format('l') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->check_in ?: '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->check_out ?: '-' }}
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
                                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 py-8">
                                                Tidak ada catatan absensi ditemukan untuk bulan ini.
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
