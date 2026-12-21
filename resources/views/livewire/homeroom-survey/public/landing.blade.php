<div class="max-w-md mx-auto px-4">
    
    <!-- Welcome Card -->
    <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang</h2>
            <p class="text-gray-600">Silakan isi identitas Anda untuk melanjutkan ke survey pemetaan guru wali</p>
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

            <!-- Validation Form -->
            <form wire:submit.prevent="submit">
                <!-- Name Input -->
                <div class="mb-4">
                    <label for="name_part" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Anda <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="name_part"
                        wire:model="name_part"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name_part') border-red-500 @enderror"
                        placeholder="Masukkan minimal 1 kata dari nama Anda"
                        autofocus
                    >
                    @error('name_part')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">Contoh: Jika nama Anda "Ahmad Suryanto", masukkan "Ahmad" atau "Suryanto"</p>
                </div>

                <!-- Birth Date Input -->
                <div class="mb-6">
                    <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Lahir <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="date" 
                        id="birth_date"
                        wire:model="birth_date"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('birth_date') border-red-500 @enderror"
                    >
                    @error('birth_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Flash Messages -->
                @if (session()->has('error'))
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-start space-x-2">
                        <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="text-sm">{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Submit Button -->
                <button 
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200 flex items-center justify-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled"
                >
                    <span wire:loading.remove>Lanjutkan ke Survey</span>
                    <span wire:loading>Memvalidasi...</span>
                    <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                    <svg wire:loading class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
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
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="font-semibold text-gray-800 mb-3 flex items-center">
            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Bantuan
        </h3>
        <div class="space-y-2 text-sm text-gray-600">
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Masukkan <strong>minimal 1 kata</strong> dari nama lengkap Anda</p>
            </div>
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Pastikan <strong>tanggal lahir</strong> sesuai dengan data di sekolah</p>
            </div>
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Setiap siswa <strong>hanya dapat mengisi 1 kali</strong> per periode</p>
            </div>
            <div class="flex items-start space-x-2">
                <span class="text-blue-600 font-semibold">•</span>
                <p>Jika mengalami masalah, hubungi <strong>admin sekolah</strong></p>
            </div>
        </div>
    </div>

</div>
