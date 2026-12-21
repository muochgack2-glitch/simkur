<div class="max-w-md mx-auto px-4">

    <!-- Welcome Card -->
    <div class="bg-white rounded-xl shadow-lg p-5 sm:p-8 mb-6">
        <div class="text-center mb-5 sm:mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-blue-100 rounded-full mb-3 sm:mb-4">
                <svg class="w-7 h-7 sm:w-8 sm:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-1.5 sm:mb-2">Selamat Datang</h2>
            <p class="text-sm sm:text-base text-gray-600">Pilih kelas dan nama Anda untuk melanjutkan ke survey pemetaan guru wali</p>
            <a href="{{ route('public.guru-wali.info') }}" class="inline-flex items-center gap-1 mt-2 text-xs sm:text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline">
                ℹ️ Mengenal apa itu Guru Wali
            </a>
        </div>

        @if($activePeriod)
            <!-- Period Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="text-sm">
                        <p class="font-semibold text-blue-900 mb-1">Periode Survey Aktif</p>
                        <p class="text-blue-800">{{ $activePeriod->name }}</p>
                        @if($activePeriod->academicYear)
                            <p class="text-blue-700 text-xs mt-0.5">Tahun Ajaran {{ $activePeriod->academicYear->name }}</p>
                        @endif
                        <p class="text-blue-700 text-xs mt-1">
                            {{ \Carbon\Carbon::parse($activePeriod->start_date)->format('d M Y') }} -
                            {{ \Carbon\Carbon::parse($activePeriod->end_date)->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if (session()->has('success'))
                <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-start space-x-2">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span class="text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-start space-x-2">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Validation Form -->
            <form wire:submit.prevent="submit">
                <!-- Class Select -->
                <div class="mb-4">
                    <label for="class_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Kelas <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="class_id"
                        wire:model.live="class_id"
                        class="w-full px-3.5 py-2.5 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('class_id') border-red-500 @enderror"
                    >
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Student Select -->
                <div class="mb-4">
                    <label for="student_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Pilih Nama Anda <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="student_id"
                        wire:model="student_id"
                        class="w-full px-3.5 py-2.5 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100 @error('student_id') border-red-500 @enderror"
                        @disabled(!$class_id)
                    >
                        <option value="">{{ $class_id ? '-- Pilih Nama Siswa --' : '-- Pilih kelas terlebih dahulu --' }}</option>
                        @foreach($students as $student)
                            @php $alreadySubmitted = in_array($student->id, $submittedIds); @endphp
                            <option value="{{ $student->id }}" @disabled($alreadySubmitted)>
                                {{ $student->name }}{{ $alreadySubmitted ? ' (Sudah mengisi)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('student_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <div wire:loading wire:target="class_id" class="mt-1 text-xs text-blue-600">
                        Memuat daftar siswa...
                    </div>
                </div>

                <!-- Access PIN Input (shown only if period has PIN) -->
                @if(filled($activePeriod->access_pin))
                    <div class="mb-6">
                        <label for="access_pin" class="block text-sm font-medium text-gray-700 mb-2">
                            PIN Akses <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="access_pin"
                            wire:model="access_pin"
                            autocomplete="off"
                            class="w-full px-3.5 py-2.5 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('access_pin') border-red-500 @enderror"
                            placeholder="Masukkan PIN dari guru / admin"
                        >
                        @error('access_pin')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @else
                    <div class="mb-2"></div>
                @endif

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove wire:target="submit">Lanjutkan ke Survey</span>
                    <span wire:loading wire:target="submit">Memvalidasi...</span>
                    <svg wire:loading.remove wire:target="submit" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                    <svg wire:loading wire:target="submit" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </form>

        @else
            <!-- No Active Period -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <svg class="w-12 h-12 text-yellow-600 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="text-lg font-semibold text-yellow-900 mb-2">Tidak Ada Survey Aktif</h3>
                <p class="text-sm text-yellow-800">Saat ini tidak ada periode survey yang sedang berjalan. Silakan hubungi admin untuk informasi lebih lanjut.</p>
            </div>
        @endif
    </div>

    <!-- Help Section -->
    <div class="bg-white rounded-lg shadow p-5 sm:p-6">
        <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Bantuan
        </h3>
        <div class="space-y-2 text-sm text-gray-600">
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Pilih <strong>kelas</strong> Anda, lalu pilih <strong>nama lengkap</strong> sesuai daftar</p>
            </div>
            @if($activePeriod && filled($activePeriod->access_pin))
                <div class="flex items-start space-x-2">
                    <span class="text-blue-600 font-semibold">•</span>
                    <p>Masukkan <strong>PIN akses</strong> yang diberikan oleh guru / admin</p>
                </div>
            @endif
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Setiap siswa <strong>hanya dapat mengisi 1 kali</strong> per periode</p>
            </div>
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Jika nama Anda belum muncul atau mengalami masalah, hubungi <strong>admin sekolah</strong></p>
            </div>
        </div>
    </div>

</div>
