<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumb -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
            <a href="{{ route('homeroom-survey.admin.periods.index') }}" wire:navigate class="hover:text-gray-900">Kelola Periode</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span>Hasil Rekapitulasi</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Hasil Rekapitulasi</h1>
        <p class="text-gray-600 mt-1">Lihat hasil scoring dan rekomendasi guru wali berdasarkan pilihan siswa</p>
    </div>

    <!-- Period Info -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-600">Periode</div>
                <div class="text-lg font-semibold text-gray-900">{{ $period->name }}</div>
                <div class="text-sm text-gray-600 mt-1">
                    {{ $period->academicYear->name }} • 
                    {{ $period->start_date->format('d M Y') }} - {{ $period->end_date->format('d M Y') }}
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('homeroom-survey.admin.monitoring.results.export', $period->id) }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export Excel
                </a>
                @if($period->is_active)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        ● Aktif
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                        ○ Tidak Aktif
                    </span>
                @endif
            </div>
        </div>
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

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-sm mb-6">
        <div class="border-b border-gray-200 overflow-x-auto">
            <nav class="flex -mb-px min-w-max">
                <!-- Tab: Per Guru -->
                <button 
                    wire:click="setActiveTab('teachers')"
                    class="px-6 py-4 text-sm font-medium border-b-2 transition {{ $activeTab === 'teachers' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Rekapitulasi per Guru
                    </span>
                </button>

                <!-- Tab: Per Siswa -->
                <button 
                    wire:click="setActiveTab('students')"
                    class="px-6 py-4 text-sm font-medium border-b-2 transition whitespace-nowrap {{ $activeTab === 'students' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        Detail per Siswa
                    </span>
                </button>

                <!-- Tab: Penetapan Guru Wali -->
                <button 
                    wire:click="setActiveTab('assignments')"
                    class="px-6 py-4 text-sm font-medium border-b-2 transition whitespace-nowrap {{ $activeTab === 'assignments' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Penetapan Guru Wali
                        @if($assignmentTotal > 0)
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">
                                {{ $assignmentTotal }}
                            </span>
                        @endif
                    </span>
                </button>
            </nav>
        </div>
    </div>

    <!-- Tab Content: Per Guru -->
    @if($activeTab === 'teachers')
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <!-- Search & Sort -->
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1 max-w-md">
                    <input type="text" 
                           wire:model.live.debounce.300ms="searchTeacher" 
                           placeholder="Cari nama guru..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div class="text-sm text-gray-600">
                    Total: <strong>{{ $teacherResults->total() }}</strong> guru
                </div>
            </div>

            <!-- Teachers Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rank
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <button wire:click="sortTeachersBy('name')" class="flex items-center hover:text-gray-700">
                                    Nama Guru
                                    @if($sortBy === 'name')
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($sortDirection === 'asc')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            @endif
                                        </svg>
                                    @endif
                                </button>
                            </th>
                            @for($rank = 1; $rank <= $maxChoices; $rank++)
                                <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Pilihan {{ $rank }}
                                </th>
                            @endfor
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Total Sebutan
                            </th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <button wire:click="sortTeachersBy('total_score')" class="flex items-center hover:text-gray-700 mx-auto">
                                    Total Poin
                                    @if($sortBy === 'total_score')
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            @if($sortDirection === 'asc')
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                            @else
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            @endif
                                        </svg>
                                    @endif
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($teacherResults as $index => $result)
                            @php
                                $displayRank = ($teacherResults->currentPage() - 1) * $teacherResults->perPage() + $index + 1;
                                $isTopThree = $displayRank <= 3 && $sortBy === 'total_score' && $sortDirection === 'desc';
                            @endphp
                            <tr class="hover:bg-gray-50 {{ $isTopThree ? 'bg-yellow-50' : '' }}">
                                <!-- Rank -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($isTopThree)
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-bold text-white
                                            {{ $displayRank === 1 ? 'bg-yellow-500' : ($displayRank === 2 ? 'bg-gray-400' : 'bg-orange-400') }}">
                                            {{ $displayRank }}
                                        </span>
                                    @else
                                        <span class="text-sm text-gray-900">{{ $displayRank }}</span>
                                    @endif
                                </td>

                                <!-- Teacher Name -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $result['teacher_name'] }}</div>
                                            @if($result['teacher']->nip_nuptk)
                                                <div class="text-xs text-gray-500">NIP: {{ $result['teacher']->nip_nuptk }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Choice Breakdown -->
                                @for($rank = 1; $rank <= $maxChoices; $rank++)
                                    <td class="px-4 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                        {{ $result['rank_breakdown'][$rank] ?? 0 }}
                                    </td>
                                @endfor

                                <!-- Total Mentions -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $result['total_mentions'] }}
                                    </span>
                                </td>

                                <!-- Total Score -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="text-lg font-bold {{ $isTopThree ? 'text-yellow-600' : 'text-gray-900' }}">
                                        {{ $result['total_score'] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 5 + $maxChoices }}" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="mt-2">Belum ada data hasil survey.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination & Per Page -->
            <div class="mt-4 pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <span>
                        Menampilkan {{ $teacherResults->firstItem() ?? 0 }}–{{ $teacherResults->lastItem() ?? 0 }} dari {{ $teacherResults->total() }} data
                    </span>
                    <label class="inline-flex items-center gap-1.5">
                        <span>Per halaman:</span>
                        <select wire:model.live="perPage" class="px-2.5 py-1 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </label>
                </div>
                @if($teacherResults->hasPages())
                    <div>
                        {{ $teacherResults->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Legend -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-blue-900">
                    <p class="font-semibold mb-2">Keterangan:</p>
                    <ul class="list-disc list-inside space-y-1 ml-1">
                        <li><strong>Pilihan 1-{{ $maxChoices }}:</strong> Jumlah siswa yang memilih guru tersebut di ranking tersebut</li>
                        <li><strong>Total Sebutan:</strong> Total berapa kali guru dipilih (semua ranking)</li>
                        <li><strong>Total Poin:</strong> Skor akumulasi (Pilihan 1 = {{ $maxChoices }} poin, menurun hingga Pilihan {{ $maxChoices }} = 1 poin)</li>
                        <li><strong>Top 3:</strong> Guru dengan total poin tertinggi ditandai dengan highlight kuning</li>
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Tab Content: Per Siswa -->
    @if($activeTab === 'students')
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <!-- Search & Filter -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div class="md:col-span-2">
                    <input type="text" 
                           wire:model.live.debounce.300ms="searchStudent" 
                           placeholder="Cari nama atau NIS siswa..."
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <div>
                    <select wire:model.live="filterClass" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Kelas</option>
                        <optgroup label="Per Tingkat">
                            <option value="grade:X">Kelas X</option>
                            <option value="grade:XI">Kelas XI</option>
                            <option value="grade:XII">Kelas XII</option>
                        </optgroup>
                        @if(isset($classes) && $classes->isNotEmpty())
                            <optgroup label="Per Kelas">
                                @foreach($classes as $className)
                                    <option value="{{ $className }}">{{ $className }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>
            </div>

            <!-- Students Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIS</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guru Rekomendasi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Isi</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($studentResults as $index => $response)
                            <tr class="hover:bg-gray-50">
                                <!-- Number -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $studentResults->firstItem() + $index }}
                                </td>

                                <!-- NIS -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $response->student->nis ?? '-' }}
                                </td>

                                <!-- Name -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $response->student->name }}</div>
                                    @if($response->student->nisn)
                                        <div class="text-xs text-gray-500">NISN: {{ $response->student->nisn }}</div>
                                    @endif
                                </td>

                                <!-- Class -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $response->student->schoolClass ? $response->student->schoolClass->name : '-' }}
                                </td>

                                <!-- Recommended Teacher -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($response->recommended_teacher)
                                        <div class="flex items-center">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                ⭐ {{ $response->recommended_teacher->name }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <!-- Submitted Date -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-center">
                                    <div>{{ $response->submitted_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $response->submitted_at->format('H:i') }}</div>
                                </td>

                                <!-- Action -->
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="inline-flex items-center gap-3">
                                        <button
                                            wire:click="toggleStudentDetail({{ $response->student_id }})"
                                            class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                            {{ $expandedStudentId === $response->student_id ? 'Tutup' : 'Detail' }}
                                        </button>
                                        <button
                                            wire:click="deleteResponse({{ $response->id }})"
                                            wire:confirm="Yakin ingin menghapus jawaban {{ addslashes($response->student->name) }}? Siswa tersebut akan bisa mengisi angket kembali."
                                            class="text-red-600 hover:text-red-900 text-sm font-medium">
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Expanded Detail Row -->
                            @if($expandedStudentId === $response->student_id)
                                <tr class="bg-gray-50">
                                    <td colspan="7" class="px-6 py-4">
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                            @foreach($response->getAnswersByQuestion() as $questionNumber => $answers)
                                                <div class="bg-white rounded-lg p-4 border border-gray-200">
                                                    <h4 class="font-semibold text-gray-800 mb-3">Pertanyaan {{ $questionNumber }}</h4>
                                                    <div class="space-y-2">
                                                        @foreach($answers as $answer)
                                                            <div class="flex items-center justify-between text-sm">
                                                                <span class="text-gray-600">Pilihan {{ $answer->choice_rank }}:</span>
                                                                <span class="font-medium text-gray-900">{{ $answer->teacher->name }}</span>
                                                                <span class="text-xs text-gray-500">({{ $answer->weight }} poin)</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        
                                        <!-- Teacher Scores Summary -->
                                        <div class="mt-4 bg-blue-50 rounded-lg p-4 border border-blue-200">
                                            <h4 class="font-semibold text-blue-900 mb-2">Skor per Guru:</h4>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($response->teacher_scores as $teacherId => $score)
                                                    @php
                                                        $teacher = $response->teachers_map->get($teacherId);
                                                    @endphp
                                                    @if($teacher)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                                        {{ $response->recommended_teacher && $response->recommended_teacher->id === $teacherId ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                        {{ $teacher->name }}: <strong class="ml-1">{{ $score }} poin</strong>
                                                    </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                    <p class="mt-2">Belum ada siswa yang mengisi survey.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination & Per Page -->
            <div class="mt-4 pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <span>
                        Menampilkan {{ $studentResults->firstItem() ?? 0 }}–{{ $studentResults->lastItem() ?? 0 }} dari {{ $studentResults->total() }} data
                    </span>
                    <label class="inline-flex items-center gap-1.5">
                        <span>Per halaman:</span>
                        <select wire:model.live="perPage" class="px-2.5 py-1 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </label>
                </div>
                @if($studentResults && $studentResults->hasPages())
                    <div>
                        {{ $studentResults->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Tab Content: Penetapan Guru Wali -->
    @if($activeTab === 'assignments')
        <!-- Action Bar -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Penetapan Otomatis Guru Wali</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Membagi siswa berdasarkan <strong>skor pilihan tertinggi</strong> dengan mematuhi <strong>kapasitas maksimal</strong> tiap guru. Siswa yang guru pilihannya penuh akan ditempatkan merata ke guru dengan beban paling sedikit.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                    <select wire:model="assignmentPriority"
                            title="Mode Prioritas Penetapan"
                            class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="x_xi_first">Prioritas X &amp; XI (lalu XII)</option>
                        <option value="grade_order">Urutan Tingkat (X → XI → XII)</option>
                        <option value="score">Skor Tertinggi (Semua Kelas)</option>
                    </select>
                    <button
                        wire:click="autoAssign"
                        wire:loading.attr="disabled"
                        wire:confirm="Jalankan penetapan otomatis? Data penetapan sebelumnya (termasuk perubahan manual) pada periode ini akan diperbarui."
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition disabled:opacity-50">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span wire:loading.remove wire:target="autoAssign">Jalankan Penetapan Otomatis</span>
                        <span wire:loading wire:target="autoAssign">Memproses...</span>
                    </button>

                    @if($assignmentSummary['assigned'] > 0)
                        <a href="{{ route('homeroom-survey.admin.monitoring.assignments.export', $period->id) }}"
                           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Export Excel Penetapan
                        </a>

                        <button
                            wire:click="resetAssignments"
                            wire:confirm="Yakin ingin mereset semua data penetapan guru wali pada periode ini?"
                            class="inline-flex items-center px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-medium rounded-lg transition">
                            Reset
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-xs font-medium text-gray-500 uppercase">Total Ditetapkan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $assignmentSummary['assigned'] }} <span class="text-sm font-normal text-gray-500">/ {{ $assignmentSummary['total_responses'] }}</span></p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-xs font-medium text-gray-500 uppercase">Berdasarkan Skor</p>
                <p class="text-2xl font-bold text-green-600 mt-1">{{ $assignmentSummary['by_score'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-xs font-medium text-gray-500 uppercase">Merata (Kuota Penuh)</p>
                <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $assignmentSummary['by_fallback'] }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <p class="text-xs font-medium text-gray-500 uppercase">Manual / Belum</p>
                <p class="text-2xl font-bold text-blue-600 mt-1">{{ $assignmentSummary['by_manual'] }} <span class="text-sm font-normal text-gray-500">/ {{ $assignmentSummary['unassigned'] }}</span></p>
            </div>
        </div>

        <!-- Teacher Quota Grid -->
        @if($candidateQuotas->isNotEmpty())
            <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 mb-6">
                <h3 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">Ringkasan Kuota per Guru</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($candidateQuotas as $quota)
                        @php
                            $cap = $quota['max_capacity'];
                            $pct = $cap ? min(100, round(($quota['used'] / $cap) * 100)) : 0;
                            $isFull = $cap && $quota['used'] >= $cap;
                        @endphp
                        <div class="border border-gray-200 rounded-lg p-3">
                            <div class="flex items-center justify-between text-sm mb-1.5">
                                <span class="font-medium text-gray-800 truncate pr-2">{{ $quota['teacher_name'] }}</span>
                                <span class="font-semibold flex-shrink-0 {{ $isFull ? 'text-green-600' : 'text-gray-700' }}">
                                    {{ $quota['used'] }}{{ $cap ? ' / ' . $cap : '' }}
                                </span>
                            </div>
                            @if($cap)
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full {{ $isFull ? 'bg-green-500' : 'bg-blue-500' }}" style="width: {{ $pct }}%"></div>
                                </div>
                            @else
                                <p class="text-xs text-gray-400">Tanpa batas kuota</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Assignments Table -->
        <div class="bg-white rounded-lg shadow-sm p-4 sm:p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <input type="text"
                       wire:model.live.debounce.300ms="searchAssignment"
                       placeholder="Cari nama atau NIS siswa..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">

                <select wire:model.live="filterAssignmentTeacher"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Guru Wali</option>
                    @foreach($candidateOptions as $cand)
                        <option value="{{ $cand->teacher_id }}">{{ $cand->teacher?->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filterAssignmentMethod"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Metode</option>
                    <option value="auto_score">Otomatis (Skor)</option>
                    <option value="auto_fallback">Otomatis (Merata)</option>
                    <option value="manual">Manual</option>
                </select>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guru Wali (Ubah Manual)</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Skor</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Metode</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($assignments as $index => $assignment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                    {{ $assignments->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $assignment->student?->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">NIS: {{ $assignment->student?->nis ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                    {{ $assignment->student?->schoolClass?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <select
                                        wire:change="updateAssignmentTeacher({{ $assignment->id }}, $event.target.value)"
                                        class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                        @foreach($candidateOptions as $cand)
                                            <option value="{{ $cand->teacher_id }}" @selected($cand->teacher_id === $assignment->teacher_id)>
                                                {{ $cand->teacher?->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center text-sm font-semibold text-gray-900">
                                    {{ $assignment->score }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center">
                                    @if($assignment->assignment_method === 'auto_score')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Skor
                                        </span>
                                    @elseif($assignment->assignment_method === 'auto_fallback')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Merata
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            Manual
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <p class="font-medium text-gray-700">Belum ada hasil penetapan guru wali.</p>
                                    <p class="text-sm mt-1">Klik tombol <strong>Jalankan Penetapan Otomatis</strong> di atas untuk membagi siswa ke guru wali secara adil.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <span>
                        Menampilkan {{ $assignments->firstItem() ?? 0 }}–{{ $assignments->lastItem() ?? 0 }} dari {{ $assignments->total() }} data
                    </span>
                    <label class="inline-flex items-center gap-1.5">
                        <span>Per halaman:</span>
                        <select wire:model.live="perPage" class="px-2.5 py-1 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500">
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Semua</option>
                        </select>
                    </label>
                </div>
                @if($assignments && $assignments->hasPages())
                    <div>
                        {{ $assignments->links() }}
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Back Button -->
    <div class="mt-6">
        <a href="{{ route('homeroom-survey.admin.periods.index') }}" 
           wire:navigate
           class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Kelola Periode
        </a>
    </div>

</div>
