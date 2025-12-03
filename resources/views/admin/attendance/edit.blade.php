<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Absensi
            </h2>
            <a href="{{ route('admin.attendance.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.attendance.update', $attendance) }}">
                        @csrf
                        @method('PUT')

                        <!-- User Selection -->
                        <div class="mb-4">
                            <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Employee</label>
                            <select name="user_id" id="user_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('user_id') border-red-500 @enderror" required>
                                <option value="">Select Employee</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $attendance->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date -->
                        <div class="mb-4">
                            <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                            <input type="date" name="date" id="date" value="{{ old('date', $attendance->date->format('Y-m-d')) }}"
                                   class="w-full border border-gray-300 rounded px-3 py-2 @error('date') border-red-500 @enderror" required>
                            @error('date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Check In Time -->
                        <div class="mb-4">
                            <label for="check_in" class="block text-sm font-medium text-gray-700 mb-2">Check In Time</label>
                            <input type="time" name="check_in" id="check_in" value="{{ old('check_in', $attendance->check_in ?: '') }}"
                                   class="w-full border border-gray-300 rounded px-3 py-2 @error('check_in') border-red-500 @enderror">
                            @error('check_in')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Check Out Time -->
                        <div class="mb-4">
                            <label for="check_out" class="block text-sm font-medium text-gray-700 mb-2">Waktu Check Out</label>
                            <input type="time" name="check_out" id="check_out" value="{{ old('check_out', $attendance->check_out ?: '') }}"
                                   class="w-full border border-gray-300 rounded px-3 py-2 @error('check_out') border-red-500 @enderror">
                            @error('check_out')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" id="status" class="w-full border border-gray-300 rounded px-3 py-2 @error('status') border-red-500 @enderror" required>
                                <option value="present" {{ old('status', $attendance->status) == 'present' ? 'selected' : '' }}>Hadir</option>
                                <option value="absent" {{ old('status', $attendance->status) == 'absent' ? 'selected' : '' }}>Tidak Hadir</option>
                                <option value="late" {{ old('status', $attendance->status) == 'late' ? 'selected' : '' }}>Terlambat</option>
                                <option value="half_day" {{ old('status', $attendance->status) == 'half_day' ? 'selected' : '' }}>Setengah Hari</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="mb-6">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="w-full border border-gray-300 rounded px-3 py-2 @error('notes') border-red-500 @enderror"
                                      placeholder="Catatan tambahan...">{{ old('notes', $attendance->notes) }}</textarea>
                            @error('notes')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                                Perbarui Catatan Absensi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
