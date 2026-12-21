<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
            <a href="{{ route('homeroom-survey.admin.periods.index') }}" wire:navigate class="hover:text-gray-900">Kelola Periode</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span>Kelola Kandidat Guru</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Kelola Guru Kandidat Wali</h1>
        <p class="text-gray-600 mt-1">Pilih guru yang akan menjadi kandidat wali kelas untuk periode <strong>{{ $period->name }}</strong></p>
    </div>

    <!-- Period Info Card -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <div class="text-sm text-gray-600">Periode</div>
                <div class="text-lg font-semibold text-gray-900">{{ $period->name }}</div>
                <div class="text-sm text-gray-600 mt-1">
                    {{ $period->academicYear->name }} • 
                    {{ $period->start_date->format('d M Y') }} - {{ $period->end_date->format('d M Y') }}
                    @if($period->is_active)
                        <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                            ● Aktif
                        </span>
                    @endif
                </div>
            </div>
            <div class="text-right">
                <div class="text-sm text-gray-600">Kandidat Terpilih</div>
                <div class="text-3xl font-bold text-blue-600">{{ $selectedCount }}</div>
                <div class="text-xs text-gray-500">dari {{ $totalTeachers }} guru</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex flex-col md:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <input type="text" 
                       wire:model.live.debounce.300ms="search" 
                       placeholder="Cari nama guru..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <!-- Filter Role -->
            <div class="w-full md:w-48">
                <select wire:model.live="filterRole" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Role</option>
                    <option value="guru">Guru</option>
                    <option value="kepala_sekolah">Kepala Sekolah</option>
                    <option value="waka_kurikulum">Waka Kurikulum</option>
                </select>
            </div>

            <!-- Bulk Actions -->
            <div class="flex gap-2">
                <button wire:click="selectAll" 
                        class="px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-700 font-medium rounded-lg transition text-sm">
                    Pilih Semua
                </button>
                <button wire:click="deselectAll" 
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition text-sm">
                    Hapus Semua
                </button>
            </div>
        </div>
    </div>

    <!-- Teachers List -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="w-16 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" 
                                   wire:model.live="selectAllMode"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Guru</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Kapasitas Maksimal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($teachers as $teacher)
                        <tr class="hover:bg-gray-50 {{ in_array($teacher->id, $selectedTeachers) ? 'bg-blue-50' : '' }}">
                            <!-- Checkbox -->
                            <td class="px-6 py-4 text-center">
                                <input type="checkbox" 
                                       wire:click="toggleTeacher({{ $teacher->id }})"
                                       {{ in_array($teacher->id, $selectedTeachers) ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            </td>

                            <!-- Name -->
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $teacher->name }}</div>
                                @if($teacher->nip_nuptk)
                                    <div class="text-xs text-gray-500">NIP: {{ $teacher->nip_nuptk }}</div>
                                @endif
                            </td>

                            <!-- Role Badge -->
                            <td class="px-6 py-4">
                                @php
                                    $roleBadge = match($teacher->role) {
                                        'guru' => ['text' => 'Guru', 'color' => 'bg-blue-100 text-blue-800'],
                                        'kepala_sekolah' => ['text' => 'Kepala Sekolah', 'color' => 'bg-purple-100 text-purple-800'],
                                        'waka_kurikulum' => ['text' => 'Waka Kurikulum', 'color' => 'bg-green-100 text-green-800'],
                                        default => ['text' => $teacher->role, 'color' => 'bg-gray-100 text-gray-800'],
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $roleBadge['color'] }}">
                                    {{ $roleBadge['text'] }}
                                </span>
                            </td>

                            <!-- Capacity Input -->
                            <td class="px-6 py-4 text-center">
                                @if(in_array($teacher->id, $selectedTeachers))
                                    <input type="number" 
                                           wire:model="capacities.{{ $teacher->id }}"
                                           min="1"
                                           placeholder="Optional"
                                           class="w-24 px-3 py-1 text-center border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm">
                                @else
                                    <span class="text-gray-400 text-sm">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <p class="mt-2">Tidak ada guru yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-sm text-blue-800">
                <p class="font-medium mb-1">Catatan:</p>
                <ul class="list-disc list-inside space-y-1 ml-1">
                    <li>Centang guru yang ingin dijadikan kandidat wali kelas</li>
                    <li>Kapasitas maksimal bersifat opsional (kosongkan jika tidak ada batasan)</li>
                    <li>Hanya guru yang dicentang akan muncul di dropdown angket siswa</li>
                    <li>Anda bisa mengubah pilihan kandidat kapan saja sebelum periode berakhir</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center gap-3">
        <button wire:click="save" 
                wire:loading.attr="disabled"
                wire:confirm="Simpan {{ count($selectedTeachers) }} guru kandidat untuk periode {{ $period->name }}?"
                class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
            <span wire:loading.remove wire:target="save">Simpan Kandidat ({{ $selectedCount }})</span>
            <span wire:loading wire:target="save">Menyimpan...</span>
        </button>

        <a href="{{ route('homeroom-survey.admin.periods.index') }}" 
           wire:navigate
           class="px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
            Batal
        </a>

        <div wire:loading wire:target="toggleTeacher,selectAll,deselectAll" class="text-sm text-gray-600 ml-2">
            Memperbarui...
        </div>
    </div>
</div>
