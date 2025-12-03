<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <!-- Statistics Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Total Pengguna</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalUsers }}</p>
                        </div>

                        <div class="bg-green-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Absensi Hari Ini</h3>
                            <p class="text-3xl font-bold text-green-600">{{ $todayAttendances }}</p>
                        </div>

                        <div class="bg-purple-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Bulan Ini</h3>
                            <p class="text-3xl font-bold text-purple-600">{{ $thisMonthAttendances }}</p>
                        </div>

                        <div class="bg-yellow-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-800 mb-2">Terlambat Hari Ini</h3>
                            <p class="text-3xl font-bold text-yellow-600">{{ $lateToday }}</p>
                        </div>
                    </div>

                    <!-- Monthly Status Chart -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-4">Status Absensi Bulanan</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="bg-green-100 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-green-800">{{ $monthlyStats['present'] ?? 0 }}</p>
                                <p class="text-sm text-green-600">Hadir</p>
                            </div>
                            <div class="bg-red-100 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-red-800">{{ $monthlyStats['absent'] ?? 0 }}</p>
                                <p class="text-sm text-red-600">Tidak Hadir</p>
                            </div>
                            <div class="bg-yellow-100 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-yellow-800">{{ $monthlyStats['late'] ?? 0 }}</p>
                                <p class="text-sm text-yellow-600">Terlambat</p>
                            </div>
                            <div class="bg-orange-100 p-4 rounded-lg text-center">
                                <p class="text-2xl font-bold text-orange-800">{{ $monthlyStats['half_day'] ?? 0 }}</p>
                                <p class="text-sm text-orange-600">Setengah Hari</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Attendance -->
                    <div class="mb-8">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold">Absensi Terbaru</h3>
                            <a href="{{ route('admin.attendance.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Lihat Semua
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Karyawan</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check In</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check Out</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($recentAttendances as $attendance)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $attendance->user->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->check_in ?: '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $attendance->check_out ?: '-' }}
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
                                            <td colspan="5" class="px-6 py-4 text-center text-gray-500 py-8">
                                                Tidak ada catatan absensi terbaru.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Aksi Cepat</h3>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('admin.attendance.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Tambah Absensi
                            </a>
                            <a href="{{ route('admin.attendance.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Kelola Absensi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
