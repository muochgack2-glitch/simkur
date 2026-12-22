<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Peserta Didik Binaan Saya</h1>
            <p class="text-sm text-gray-600 mt-1">Daftar binaan, profil awal, SK Penugasan, dan laporan akhir Guru Wali.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($period)
                <a href="{{ route('guru-wali.profiles.template-word', $period->id) }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-sm font-medium rounded-lg transition">
                    📄 Template Word Profil
                </a>
            @endif
            @if($period && $period->sk_file_path)
                <a href="{{ route('guru-wali.sk.download', $period->id) }}" target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium rounded-lg transition">
                    📄 Unduh SK Penugasan
                </a>
            @endif
            @if($period && $stats['total_students'] > 0)
                <a href="{{ route('guru-wali.report.print', $period->id) }}" target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    🖨️ Cetak Laporan Akhir
                </a>
            @endif
        </div>
    </div>

    <!-- Flash -->
    @if (session()->has('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Period Selector & Quick Nav -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2">
            <label class="text-sm font-medium text-gray-700">Periode:</label>
            <select wire:model.live="periodId" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @forelse($periods as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
                @empty
                    <option value="">Belum ada periode</option>
                @endforelse
            </select>
        </div>
        <div class="flex flex-wrap gap-2 text-sm">
            <a href="{{ route('guru-wali.journals') }}" class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 font-medium">📝 Jurnal Pertemuan</a>
            <a href="{{ route('guru-wali.progress') }}" class="px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 hover:bg-purple-100 font-medium">📊 Perkembangan &amp; Tindak Lanjut</a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Binaan</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_students'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Profil Awal Terisi</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $stats['profiles_done'] }} <span class="text-sm font-normal text-gray-500">/ {{ $stats['total_students'] }}</span></p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Jurnal Pertemuan</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $stats['journals_count'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Kasus Dipantau</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['active_cases'] }}</p>
        </div>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Peserta Didik</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kontak</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Profil Awal</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($assignments as $idx => $assignment)
                        @php
                            $student = $assignment->student;
                            $profile = $profiles->get($assignment->student_id);
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $idx + 1 }}</td>
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900">{{ $student?->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">NIS: {{ $student?->nis ?? '-' }}{{ $student?->nisn ? ' · NISN: ' . $student->nisn : '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $student?->schoolClass?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-600">
                                <div>Siswa: {{ $student?->no_hp ?? '-' }}</div>
                                <div>Ortu: {{ $student?->parent_phone ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($profile)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Sudah Diisi</span>
                                    @if($profile->attachment_path)
                                        <div class="mt-1">
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->attachment_path) }}" target="_blank"
                                               class="text-[11px] text-blue-600 hover:underline">📎 Lihat Scan</a>
                                        </div>
                                    @endif
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Belum Diisi</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button wire:click="openProfileModal({{ $assignment->student_id }})"
                                            class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 transition">
                                        {{ $profile ? 'Edit Profil Awal' : 'Isi Profil Awal' }}
                                    </button>
                                    @if($periodId)
                                        <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $assignment->student_id]) }}"
                                           class="px-2.5 py-1.5 text-xs font-semibold rounded-lg bg-indigo-50 text-indigo-700 hover:bg-indigo-100 transition">
                                            Word
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <p class="font-medium text-gray-700">Belum ada Peserta Didik Binaan untuk Anda pada periode ini.</p>
                                <p class="text-sm mt-1">Silakan hubungi Admin / Waka Kurikulum jika penetapan Guru Wali belum dijalankan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Profile Modal -->
    @if($showProfileModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Profil Awal Peserta Didik Binaan</h3>
                        <p class="text-sm text-gray-600">{{ $editingStudentName }}</p>
                    </div>
                    <button wire:click="closeProfileModal" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="saveProfile" class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi Awal Peserta Didik</label>
                        <textarea wire:model="kondisi_awal" rows="3" placeholder="Gambaran umum akademik, kehadiran, pergaulan, atau hal yang perlu diperhatikan..."
                                  class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Minat, Bakat &amp; Potensi</label>
                        <textarea wire:model="minat_bakat" rows="2" placeholder="Hobi, keunggulan, ekstrakurikuler, atau cita-cita..."
                                  class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harapan &amp; Target Pendampingan</label>
                        <textarea wire:model="harapan" rows="2" placeholder="Harapan siswa maupun target pendampingan ke depan..."
                                  class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Penting Lainnya</label>
                        <textarea wire:model="catatan_penting" rows="2" placeholder="Catatan khusus bila ada..."
                                  class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Scan Formulir (JPG/PNG/PDF, Opsional, maks. 5 MB)</label>
                        @if($existing_profile_attachment)
                            <div class="mb-2 flex items-center justify-between p-2 rounded bg-gray-50 border border-gray-200 text-xs">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_profile_attachment) }}" target="_blank" class="text-blue-600 hover:underline">📎 Lihat Scan Saat Ini</a>
                                <button type="button" wire:click="removeExistingProfileAttachment" class="text-red-600 font-semibold">Hapus</button>
                            </div>
                        @endif
                        <input type="file" wire:model="profile_attachment" accept=".jpg,.jpeg,.png,.pdf" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                        @error('profile_attachment') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="profile_attachment" class="text-xs text-blue-600 mt-1">Mengunggah file scan...</div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2">
                        @if($periodId && $editingStudentId)
                            <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $editingStudentId]) }}"
                               class="px-3.5 py-2 text-sm bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 rounded-lg font-medium">
                                📄 Unduh Word
                            </a>
                        @else
                            <div></div>
                        @endif
                        <div class="flex gap-2">
                            <button type="button" wire:click="closeProfileModal" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium">Batal</button>
                            <button type="submit" class="px-5 py-2 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">Simpan Profil</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
