<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Jurnal Pertemuan Guru Wali</h1>
            <p class="text-sm text-gray-600 mt-1">Catat pertemuan perdana, rutin bulanan, maupun pendampingan khusus. Setiap jurnal dapat dicetak dalam format A4.</p>
        </div>
        @if($periodId)
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('guru-wali.journals.template-word', $periodId) }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-sm font-medium rounded-lg transition">
                    📄 Template Word
                </a>
                @if($myStudents->isNotEmpty())
                    <button wire:click="openCreateModal"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                        + Tambah Jurnal Pertemuan
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- Flash -->
    @if (session()->has('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
        <select wire:model.live="periodId" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            @foreach($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @endforeach
        </select>

        <input type="month" wire:model.live="filterMonth" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">

        <select wire:model.live="filterType" class="px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Jenis Pertemuan</option>
            <option value="perdana">Pertemuan Perdana</option>
            <option value="rutin">Pertemuan Rutin</option>
            <option value="khusus">Pendampingan Khusus</option>
        </select>

        <div class="flex items-center gap-2 justify-end">
            <a href="{{ route('guru-wali.students') }}" class="px-3 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium">
                👥 Binaan Saya
            </a>
        </div>
    </div>

    <!-- Journals List -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis / Mode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tema &amp; Ringkasan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kehadiran</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($journals as $journal)
                        @php
                            $hadir = $journal->attendances->where('status', 'hadir')->count();
                            $total = $journal->attendances->count();
                        @endphp
                        <tr class="hover:bg-gray-50 align-top">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                <div class="font-medium">{{ $journal->meeting_date->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $journal->month_period }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $journal->meeting_type === 'perdana' ? 'bg-blue-100 text-blue-800' : ($journal->meeting_type === 'khusus' ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800') }}">
                                    {{ $journal->meeting_type_label }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">{{ $journal->meeting_mode_label }}</div>
                            </td>
                            <td class="px-4 py-3 max-w-md">
                                <div class="text-sm font-semibold text-gray-900">{{ $journal->topic }}</div>
                                <p class="text-xs text-gray-600 mt-0.5 line-clamp-2">{{ $journal->summary }}</p>
                                @if($journal->attachment_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($journal->attachment_path) }}" target="_blank"
                                       class="inline-flex items-center mt-1 text-xs text-blue-600 hover:underline">
                                        📎 Lampiran
                                    </a>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap text-sm">
                                <span class="font-semibold text-gray-900">{{ $hadir }}</span>
                                <span class="text-gray-500">/ {{ $total }} hadir</span>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap text-xs font-medium">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('guru-wali.journals.print', $journal->id) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded bg-emerald-50 text-emerald-700 hover:bg-emerald-100">
                                        🖨️ A4
                                    </a>
                                    <a href="{{ route('guru-wali.journals.word', $journal->id) }}"
                                       class="px-2.5 py-1.5 rounded bg-indigo-50 text-indigo-700 hover:bg-indigo-100">
                                        Word
                                    </a>
                                    <button wire:click="openEditModal({{ $journal->id }})"
                                            class="px-2.5 py-1.5 rounded bg-blue-50 text-blue-700 hover:bg-blue-100">
                                        Edit
                                    </button>
                                    <button wire:click="delete({{ $journal->id }})"
                                            wire:confirm="Yakin ingin menghapus jurnal pertemuan ini?"
                                            class="px-2.5 py-1.5 rounded bg-red-50 text-red-700 hover:bg-red-100">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                @if($myStudents->isEmpty())
                                    <p class="font-medium text-gray-700">Anda belum memiliki Peserta Didik Binaan pada periode ini.</p>
                                @else
                                    <p class="font-medium text-gray-700">Belum ada jurnal pertemuan.</p>
                                    <p class="text-sm mt-1">Klik tombol <strong>+ Tambah Jurnal Pertemuan</strong> untuk mencatat pertemuan pertama Anda.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create/Edit Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-start justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-3xl my-6 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ $editingJournalId ? 'Edit Jurnal Pertemuan' : 'Tambah Jurnal Pertemuan' }}</h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>

                <form wire:submit.prevent="save" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Pertemuan *</label>
                            <select wire:model="meeting_type" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                <option value="perdana">Pertemuan Perdana</option>
                                <option value="rutin">Pertemuan Rutin</option>
                                <option value="khusus">Pendampingan Khusus</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Mode Pertemuan *</label>
                            <select wire:model.live="meeting_mode" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                <option value="kelompok">Kelompok</option>
                                <option value="individu">Individu</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal *</label>
                            <input type="date" wire:model="meeting_date" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                            @error('meeting_date') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tema / Topik Pertemuan *</label>
                        <input type="text" wire:model="topic" placeholder="Contoh: Pengenalan dan Kesepakatan Pendampingan Semester Genap"
                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg @error('topic') border-red-500 @enderror">
                        @error('topic') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan / Hasil Pertemuan <span class="text-xs text-gray-400 font-normal">(opsional jika upload scan)</span></label>
                        <textarea wire:model="summary" rows="3" placeholder="Uraikan poin penting, diskusi, dan kondisi siswa..."
                                  class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg @error('summary') border-red-500 @enderror"></textarea>
                        @error('summary') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Rencana Tindak Lanjut (Opsional)</label>
                        <textarea wire:model="follow_up" rows="2" placeholder="Langkah lanjut atau koordinasi yang diperlukan..."
                                  class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lampiran Foto / PDF (Opsional, maks. 5 MB)</label>
                        @if($existing_attachment)
                            <div class="mb-2 flex items-center justify-between p-2 rounded bg-gray-50 border border-gray-200 text-xs">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_attachment) }}" target="_blank" class="text-blue-600 hover:underline">📎 Lihat Lampiran Saat Ini</a>
                                <button type="button" wire:click="removeExistingAttachment" class="text-red-600 font-semibold">Hapus</button>
                            </div>
                        @endif
                        <input type="file" wire:model="attachment" accept=".jpg,.jpeg,.png,.pdf" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                        @error('attachment') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="attachment" class="text-xs text-blue-600 mt-1">Mengunggah lampiran...</div>
                    </div>

                    <!-- Attendance Checklist -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Daftar Hadir Peserta Didik Binaan *</label>
                        @error('attendances') <p class="text-xs text-red-600 mb-2">{{ $message }}</p> @enderror
                        <div class="border border-gray-200 rounded-lg overflow-hidden max-h-64 overflow-y-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50 sticky top-0">
                                    <tr>
                                        <th class="px-3 py-2 text-center w-10">Ikut</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama Siswa</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase w-32">Status</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($myStudents as $assignment)
                                        @php $sid = $assignment->student_id; @endphp
                                        <tr>
                                            <td class="px-3 py-2 text-center">
                                                <input type="checkbox" wire:model="attendances.{{ $sid }}.selected" class="w-4 h-4 text-blue-600 rounded">
                                            </td>
                                            <td class="px-3 py-2">
                                                <div class="font-medium text-gray-800 text-xs">{{ $assignment->student?->name }}</div>
                                                <div class="text-[11px] text-gray-500">{{ $assignment->student?->schoolClass?->name ?? '-' }}</div>
                                            </td>
                                            <td class="px-3 py-2">
                                                <select wire:model="attendances.{{ $sid }}.status" class="w-full px-2 py-1 text-xs border border-gray-300 rounded">
                                                    <option value="hadir">Hadir</option>
                                                    <option value="izin">Izin</option>
                                                    <option value="sakit">Sakit</option>
                                                    <option value="alpha">Alpha</option>
                                                </select>
                                            </td>
                                            <td class="px-3 py-2">
                                                <input type="text" wire:model="attendances.{{ $sid }}.note" placeholder="Catatan..."
                                                       class="w-full px-2 py-1 text-xs border border-gray-300 rounded">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="px-5 py-2 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium disabled:opacity-50">
                            Simpan Jurnal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
