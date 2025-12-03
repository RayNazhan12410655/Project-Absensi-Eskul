<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kelola Absensi
            </h2>
            <a href="{{ route('admin.attendance.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Tambah Absensi Baru
            </a>
        </div>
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
                    <!-- Statistics -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-blue-800">Total Catatan</h3>
                            <p class="text-2xl font-bold text-blue-600">{{ $stats['total_records'] }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-green-800">Hadir</h3>
                            <p class="text-2xl font-bold text-green-600">{{ $stats['present_count'] }}</p>
                        </div>
                        <div class="bg-red-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-red-800">Tidak Hadir</h3>
                            <p class="text-2xl font-bold text-red-600">{{ $stats['absent_count'] }}</p>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg text-center">
                            <h3 class="font-semibold text-yellow-800">Terlambat</h3>
                            <p class="text-2xl font-bold text-yellow-600">{{ $stats['late_count'] }}</p>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="mb-6 flex flex-wrap gap-4">
                        <form method="GET" class="flex gap-4">
                            <select name="user_id" class="border border-gray-300 rounded px-3 py-2">
                                <option value="">Nama Pengguna</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="border border-gray-300 rounded px-3 py-2">
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="border border-gray-300 rounded px-3 py-2">
                            <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                Filter
                            </button>
                        </form>

                        <!-- Tab untuk Aktif/Dihapus -->
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.attendance.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded {{ !request('trashed') ? 'bg-gray-300' : '' }}">Aktif</a>
                            <a href="{{ route('admin.attendance.index', ['trashed' => 'true']) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded {{ request('trashed') ? 'bg-gray-300' : '' }}">Dihapus</a>
                        </div>

                        <!-- Export Form -->
                        <form method="GET" action="{{ route('admin.attendance.export') }}" class="flex gap-4">
                            <input type="date" name="date" value="{{ request('date') }}" class="border border-gray-300 rounded px-3 py-2" placeholder="Pilih tanggal untuk export">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Export ke Excel
                            </button>
                        </form>
                    </div>

                    <!-- Attendance Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Karyawan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check In</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Check Out</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Jam Kerja</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider border-b">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($attendances as $attendance)
                                    <tr class="hover:bg-gray-50 {{ $attendance->trashed() ? 'bg-red-50' : '' }}">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <a href="{{ route('admin.attendance.show', $attendance->user) }}" class="text-blue-600 hover:text-blue-900">
                                                {{ $attendance->user->name }}
                                            </a>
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
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            @if($attendance->trashed())
                                                <form method="POST" action="{{ route('admin.attendance.restore', $attendance->id) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Pulihkan</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.attendance.force-delete', $attendance->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus permanen catatan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus Permanen</button>
                                                </form>
                                            @else
                                                <a href="{{ route('admin.attendance.edit', $attendance) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                                <form method="POST" action="{{ route('admin.attendance.destroy', $attendance) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500 py-8">
                                            Tidak ada catatan absensi ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($attendances->hasPages())
                        <div class="mt-6">
                            {{ $attendances->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
