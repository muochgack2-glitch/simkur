<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
            <a href="{{ route('homeroom-survey.admin.periods.index') }}" wire:navigate class="hover:text-gray-900">Kelola Periode</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span>Edit Periode</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Periode Angket</h1>
        <p class="text-gray-600 mt-1">Perbarui data periode pengisian angket pemetaan guru wali</p>
    </div>

    <!-- Warning jika sudah ada responses -->
    @if($hasResponses)
        <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="text-sm text-yellow-800">
                    <p class="font-medium">Perhatian!</p>
                    <p class="mt-1">Periode ini sudah memiliki <strong>{{ $period->getResponseCount() }} responden</strong>. Tahun ajaran tidak dapat diubah untuk menjaga integritas data.</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Form -->
    <form wire:submit.prevent="save">
        <div class="bg-white rounded-lg shadow-sm p-6 space-y-6">
            
            <!-- Nama Periode -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Nama Periode <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       wire:model="name" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="Contoh: Pemetaan Guru Wali 2026/2027">
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tahun Ajaran -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Tahun Ajaran <span class="text-red-500">*</span>
                </label>
                <select wire:model="academic_year_id" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('academic_year_id') border-red-500 @enderror"
                        @if($hasResponses) disabled @endif>
                    <option value="">-- Pilih Tahun Ajaran --</option>
                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}">
                            {{ $year->name }} @if($year->is_active) (Aktif) @endif
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                @if($hasResponses)
                    <p class="mt-1 text-xs text-gray-500">Tahun ajaran tidak dapat diubah karena sudah ada siswa yang mengisi angket.</p>
                @endif
            </div>

            <!-- Tanggal -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Tanggal Mulai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Mulai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           wire:model="start_date" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('start_date') border-red-500 @enderror">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal Selesai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Selesai <span class="text-red-500">*</span>
                    </label>
                    <input type="date" 
                           wire:model="end_date" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('end_date') border-red-500 @enderror">
                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Max Choices Per Question (NEW) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Jumlah Pilihan Guru per Pertanyaan <span class="text-red-500">*</span>
                </label>
                <input type="number" 
                       wire:model="max_choices_per_question" 
                       min="3"
                       max="10"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('max_choices_per_question') border-red-500 @enderror">
                @error('max_choices_per_question')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Siswa akan diminta memilih <strong>{{ $max_choices_per_question }} guru</strong> per pertanyaan (ranked choice). 
                    Scoring: Pilihan 1 = {{ $max_choices_per_question }} poin, Pilihan 2 = {{ $max_choices_per_question - 1 }} poin, dst.
                </p>
            </div>

            <!-- PIN Akses Siswa -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    PIN Akses Angket (Opsional)
                </label>
                <input type="text" 
                       wire:model="access_pin" 
                       maxlength="20"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('access_pin') border-red-500 @enderror"
                       placeholder="Contoh: 1234 atau WALI26">
                @error('access_pin')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Jika diisi, siswa harus memasukkan PIN ini setelah memilih kelas dan nama. Kosongkan jika tanpa PIN.
                </p>
            </div>

            <!-- Upload SK Penugasan Guru Wali (PDF) -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    SK Penugasan Guru Wali (PDF, Opsional)
                </label>
                @if($existing_sk_path)
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 p-3 rounded-lg bg-green-50 border border-green-200 text-sm">
                        <a href="{{ route('guru-wali.sk.download', $period->id) }}" target="_blank" class="text-green-800 font-medium hover:underline">
                            📄 Lihat / Unduh SK Tersimpan
                        </a>
                        <button type="button"
                                wire:click="deleteSk"
                                wire:confirm="Yakin ingin menghapus file SK Penugasan ini?"
                                class="text-red-600 hover:text-red-800 text-xs font-semibold">
                            Hapus SK
                        </button>
                    </div>
                @endif
                <input type="file"
                       wire:model="sk_file"
                       accept="application/pdf"
                       class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white @error('sk_file') border-red-500 @enderror">
                @error('sk_file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <div wire:loading wire:target="sk_file" class="mt-1 text-xs text-blue-600">Mengunggah file SK...</div>
                <p class="mt-1 text-xs text-gray-500">Format PDF, maksimal 5 MB. Guru wali dapat mengunduh SK ini dari menu Binaan Saya.</p>
            </div>

            <!-- Deskripsi/Petunjuk -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Deskripsi/Petunjuk untuk Siswa
                </label>
                <textarea wire:model="description" 
                          rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="Petunjuk yang akan ditampilkan kepada siswa saat mengisi angket..."></textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Deskripsi ini akan ditampilkan di halaman publik angket untuk siswa.</p>
            </div>

            <!-- Status Aktif -->
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input type="checkbox" 
                           wire:model="is_active" 
                           id="is_active"
                           class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                </div>
                <div class="ml-3">
                    <label for="is_active" class="text-sm font-medium text-gray-700">
                        Aktifkan periode ini
                    </label>
                    <p class="text-xs text-gray-500 mt-1">
                        Hanya 1 periode yang bisa aktif. Jika diaktifkan, periode lain akan otomatis dinonaktifkan.
                    </p>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                <div class="flex items-start">
                    <svg class="w-5 h-5 text-gray-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <div class="text-sm text-gray-700">
                        <p class="font-medium mb-1">Statistik Periode:</p>
                        <ul class="space-y-1">
                            <li>• Total Responden: <strong>{{ $period->getResponseCount() }}</strong></li>
                            <li>• Tingkat Partisipasi: <strong>{{ number_format($period->getParticipationRate(), 1) }}%</strong></li>
                            <li>• Dibuat oleh: <strong>{{ $period->creator->name }}</strong></li>
                            <li>• Dibuat pada: <strong>{{ $period->created_at->format('d M Y H:i') }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>

        <!-- Action Buttons -->
        <div class="mt-6 flex items-center gap-3">
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
                <span wire:loading.remove>Simpan Perubahan</span>
                <span wire:loading>Menyimpan...</span>
            </button>

            <a href="{{ route('homeroom-survey.admin.periods.index') }}" 
               wire:navigate
               class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                Batal
            </a>
        </div>
    </form>
</div>
