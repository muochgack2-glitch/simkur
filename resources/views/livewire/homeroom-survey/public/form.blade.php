<div class="max-w-4xl mx-auto px-4 py-2 sm:py-4">
    
    <!-- Student Info Card -->
    <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 mb-4 sm:mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">{{ $student->name }}</h2>
                <p class="text-sm text-gray-600 mt-0.5">
                    @if($student->schoolClass)
                        Kelas: {{ $student->schoolClass->name }}
                    @endif
                </p>
            </div>
            <div class="sm:text-right border-t sm:border-t-0 pt-2 sm:pt-0 border-gray-100">
                <div class="text-xs text-gray-500">Periode</div>
                <div class="text-sm sm:text-base font-semibold text-gray-800">{{ $period->name }}</div>
            </div>
        </div>
    </div>

    <!-- Instructions Card -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 sm:p-6 mb-6 sm:mb-8">
        <div class="flex items-start">
            <svg class="w-6 h-6 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="text-sm text-blue-900">
                <p class="font-semibold mb-2">Petunjuk Pengisian:</p>
                <ul class="list-disc list-inside space-y-1 ml-1">
                    <li>Pilih <strong>{{ $period->max_choices_per_question }} guru</strong> untuk setiap pertanyaan</li>
                    <li>Urutkan dari pilihan <strong>paling sesuai</strong> (Pilihan 1) hingga kurang sesuai</li>
                    <li>Anda <strong>tidak boleh</strong> memilih guru yang sama dalam 1 pertanyaan</li>
                    <li>Jawaban Anda <strong>bersifat rahasia</strong> dan tidak akan dilihat oleh guru</li>
                    <li>Pastikan semua pilihan sudah terisi sebelum submit</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-start space-x-2">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-sm">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Survey Form -->
    <form wire:submit.prevent="submit">
        
        @foreach($questions as $index => $question)
            @php
                $questionNumber = $index + 1;
                $maxChoices = $period->max_choices_per_question;
            @endphp
            
            <!-- Question Card -->
            <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 mb-4 sm:mb-6">
                <div class="mb-4">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-bold text-sm mr-3">
                            {{ $questionNumber }}
                        </span>
                        <div>
                            <h3 class="text-base sm:text-lg font-bold text-gray-800 mb-1.5">{{ $question->question_title }}</h3>
                            <p class="text-sm text-gray-600 leading-relaxed">{{ $question->question_description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Dropdowns -->
                <div class="space-y-4 ml-0 sm:ml-11">
                    @for ($rank = 1; $rank <= $maxChoices; $rank++)
                        @php
                            $weight = $maxChoices - $rank + 1;
                        @endphp
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Pilihan {{ $rank }}
                                <span class="text-xs text-gray-500 font-normal ml-1">({{ $weight }} poin)</span>
                                <span class="text-red-500">*</span>
                            </label>
                            <select 
                                wire:model="answers.{{ $questionNumber }}.{{ $rank }}"
                                class="w-full px-3.5 py-2.5 text-base border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            >
                                <option value="">-- Pilih Guru --</option>
                                @foreach($candidates as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endfor
                </div>
            </div>
        @endforeach

        <!-- Submit Button -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6">
            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-xs sm:text-sm text-gray-600 text-center sm:text-left">
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    Jawaban Anda akan tersimpan <strong>secara rahasia</strong>
                </div>
                
                <button 
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:confirm="Pastikan semua pilihan sudah benar. Anda tidak dapat mengubah jawaban setelah submit. Lanjutkan?"
                    class="w-full sm:w-auto px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center space-x-2"
                >
                    <span wire:loading.remove>Kirim Jawaban</span>
                    <span wire:loading>Menyimpan...</span>
                    <svg wire:loading.remove class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <svg wire:loading class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </form>

    <!-- Help Section -->
    <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
        <h4 class="font-semibold text-gray-800 text-sm mb-2">Mengapa harus memilih {{ $period->max_choices_per_question }} guru?</h4>
        <p class="text-xs text-gray-600">
            Sistem menggunakan <strong>ranked choice</strong> untuk pemetaan yang lebih akurat. 
            Pilihan pertama akan mendapat bobot lebih tinggi ({{ $period->max_choices_per_question }} poin), 
            sedangkan pilihan terakhir mendapat bobot terendah (1 poin). 
            Ini membantu sekolah menentukan guru wali yang paling sesuai dengan preferensi Anda.
        </p>
    </div>

</div>
