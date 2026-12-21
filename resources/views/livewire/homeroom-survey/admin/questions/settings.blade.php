<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb & Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
            <a href="{{ route('homeroom-survey.admin.periods.index') }}" wire:navigate class="hover:text-gray-900">Kelola Periode</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span>Pengaturan Pertanyaan</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Pengaturan Pertanyaan Global</h1>
        <p class="text-gray-600 mt-1">Ubah 3 pertanyaan angket pemetaan guru wali. Perubahan berlaku untuk semua periode.</p>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form -->
    <form wire:submit.prevent="save" class="space-y-6">
        @foreach([1, 2, 3] as $num)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center gap-3 mb-4">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-bold text-sm">
                        {{ $num }}
                    </span>
                    <h2 class="text-lg font-semibold text-gray-800">Pertanyaan {{ $num }}</h2>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Judul Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               wire:model="questions.{{ $num }}.title"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('questions.'.$num.'.title') border-red-500 @enderror"
                               placeholder="Masukkan judul pertanyaan {{ $num }}">
                        @error('questions.'.$num.'.title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi / Kalimat Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <textarea wire:model="questions.{{ $num }}.description"
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('questions.'.$num.'.description') border-red-500 @enderror"
                                  placeholder="Masukkan kalimat pertanyaan lengkap untuk siswa..."></textarea>
                        @error('questions.'.$num.'.description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Actions -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <button type="submit"
                        wire:loading.attr="disabled"
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="save">Simpan Pengaturan</span>
                    <span wire:loading wire:target="save">Menyimpan...</span>
                </button>

                <a href="{{ route('homeroom-survey.admin.periods.index') }}"
                   wire:navigate
                   class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
                    Kembali
                </a>
            </div>

            <button type="button"
                    wire:click="resetToDefault"
                    wire:confirm="Yakin ingin mengembalikan 3 pertanyaan ke teks default?"
                    class="px-4 py-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-medium rounded-lg transition text-sm">
                Reset ke Default
            </button>
        </div>
    </form>

</div>
