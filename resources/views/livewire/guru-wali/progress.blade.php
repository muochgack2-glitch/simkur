<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Perkembangan &amp; Tindak Lanjut</h1>
            <p class="text-sm text-gray-600 mt-1">Pemantauan 5 aspek perkembangan siswa binaan serta catatan konsultasi &amp; tindak lanjut.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <select wire:model.live="periodId" class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                @foreach($periods as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
                @endforeach
            </select>
            @if($periodId)
                @if($activeTab === 'development')
                    <a href="{{ route('guru-wali.development.template-word', $periodId) }}"
                       class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-sm font-medium rounded-lg">
                        📄 Template Word 5 Aspek
                    </a>
                @else
                    <a href="{{ route('guru-wali.consultations.template-word', $periodId) }}"
                       class="px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 text-sm font-medium rounded-lg">
                        📄 Template Word Konsultasi
                    </a>
                @endif
            @endif
            @if($myStudents->isNotEmpty())
                @if($activeTab === 'development')
                    <button wire:click="openDevCreate" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg">
                        + Catat Perkembangan
                    </button>
                @else
                    <button wire:click="openConsultCreate" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg">
                        + Catat Konsultasi
                    </button>
                @endif
            @endif
        </div>
    </div>

    <!-- Flash -->
    @if (session()->has('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabs -->
    <div class="bg-white rounded-lg shadow-sm mb-6 border-b border-gray-200 flex overflow-x-auto">
        <button wire:click="setTab('development')"
                class="px-6 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap {{ $activeTab === 'development' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            📈 Pemantauan 5 Aspek ({{ $devRecords->count() }})
        </button>
        <button wire:click="setTab('consultations')"
                class="px-6 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap {{ $activeTab === 'consultations' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
            🤝 Konsultasi &amp; Tindak Lanjut ({{ $consultations->count() }})
        </button>
    </div>

    @if($activeTab === 'development')
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Akademik</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Disiplin</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Sosial</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Pribadi</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Peng. Diri</th>
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Rata-rata</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($devRecords as $rec)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-700">{{ $rec->record_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $rec->student?->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $rec->student?->schoolClass?->name ?? '-' }}</div>
                                </td>
                                @foreach(['aspek_akademik', 'aspek_kedisiplinan', 'aspek_sosial', 'aspek_pribadi', 'aspek_pengembangan'] as $col)
                                    <td class="px-3 py-3 text-center">
                                        <span class="inline-flex px-2 py-0.5 rounded text-xs font-semibold {{ \App\Models\GwDevelopmentRecord::scoreColorClass($rec->$col) }}">
                                            {{ $rec->$col }}
                                        </span>
                                    </td>
                                @endforeach
                                <td class="px-3 py-3 text-center font-bold text-gray-900">{{ $rec->average_score }}</td>
                                <td class="px-4 py-3 text-center whitespace-nowrap text-xs font-medium">
                                    @if($rec->attachment_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($rec->attachment_path) }}" target="_blank" class="text-emerald-600 hover:underline mr-2">📎 Scan</a>
                                    @endif
                                    <a href="{{ route('guru-wali.development.word', $rec->id) }}" class="text-indigo-600 hover:underline mr-2">Word</a>
                                    <button wire:click="openDevEdit({{ $rec->id }})" class="text-blue-600 hover:underline mr-2">Edit</button>
                                    <button wire:click="deleteDev({{ $rec->id }})" wire:confirm="Hapus catatan ini?" class="text-red-600 hover:underline">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-10 text-center text-gray-500">Belum ada data pemantauan perkembangan siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <p class="mt-3 text-xs text-gray-500">Skala: <strong>1</strong> = Perlu Perhatian · <strong>2</strong> = Cukup · <strong>3</strong> = Baik · <strong>4</strong> = Sangat Baik</p>
    @else
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Siswa</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ringkasan &amp; Tindak Lanjut</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($consultations as $c)
                            <tr class="hover:bg-gray-50 align-top">
                                <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-700">{{ $c->consultation_date->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">{{ $c->student?->name ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $c->student?->schoolClass?->name ?? '-' }}</div>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-xs font-medium text-gray-700">{{ $c->category_label }}</td>
                                <td class="px-4 py-3 max-w-md">
                                    <div class="text-xs text-gray-800">{{ $c->issue_summary }}</div>
                                    @if($c->action_taken)
                                        <div class="text-xs text-gray-500 mt-1"><strong>Tindak lanjut:</strong> {{ $c->action_taken }}</div>
                                    @endif
                                    @if($c->coordination_with)
                                        <div class="text-[11px] text-blue-700 mt-0.5">Koordinasi: {{ $c->coordination_with }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $c->status_color_class }}">{{ $c->status_label }}</span>
                                </td>
                                <td class="px-4 py-3 text-center whitespace-nowrap text-xs font-medium">
                                    @if($c->attachment_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($c->attachment_path) }}" target="_blank" class="text-emerald-600 hover:underline mr-2">📎 Scan</a>
                                    @endif
                                    <a href="{{ route('guru-wali.consultations.word', $c->id) }}" class="text-indigo-600 hover:underline mr-2">Word</a>
                                    <button wire:click="openConsultEdit({{ $c->id }})" class="text-blue-600 hover:underline mr-2">Edit</button>
                                    <button wire:click="deleteConsult({{ $c->id }})" wire:confirm="Hapus catatan ini?" class="text-red-600 hover:underline">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-500">Belum ada catatan konsultasi &amp; tindak lanjut.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Development Modal -->
    @if($showDevModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-start justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl my-6 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ $editingDevId ? 'Edit Pemantauan Perkembangan' : 'Catat Pemantauan 5 Aspek' }}</h3>
                    <button wire:click="$set('showDevModal', false)" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                <form wire:submit.prevent="saveDev" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Peserta Didik Binaan *</label>
                            <select wire:model="dev_student_id" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($myStudents as $a)
                                    <option value="{{ $a->student_id }}">{{ $a->student?->name }} ({{ $a->student?->schoolClass?->name ?? '-' }})</option>
                                @endforeach
                            </select>
                            @error('dev_student_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pemantauan *</label>
                            <input type="date" wire:model="dev_record_date" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                        </div>
                    </div>

                    @foreach([
                        ['aspek_akademik', 'catatan_akademik', '1. Akademik'],
                        ['aspek_kedisiplinan', 'catatan_kedisiplinan', '2. Kedisiplinan'],
                        ['aspek_sosial', 'catatan_sosial', '3. Sosial & Pergaulan'],
                        ['aspek_pribadi', 'catatan_pribadi', '4. Pribadi'],
                        ['aspek_pengembangan', 'catatan_pengembangan', '5. Pengembangan Diri'],
                    ] as [$scoreField, $noteField, $label])
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 items-center bg-gray-50 p-3 rounded-lg">
                            <div class="text-sm font-medium text-gray-800">{{ $label }}</div>
                            <select wire:model="{{ $scoreField }}" class="px-2 py-1.5 text-sm border border-gray-300 rounded-lg bg-white">
                                <option value="1">1 - Perlu Perhatian</option>
                                <option value="2">2 - Cukup</option>
                                <option value="3">3 - Baik</option>
                                <option value="4">4 - Sangat Baik</option>
                            </select>
                            <input type="text" wire:model="{{ $noteField }}" placeholder="Catatan singkat..." class="px-2 py-1.5 text-sm border border-gray-300 rounded-lg bg-white">
                        </div>
                    @endforeach

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Umum (Opsional)</label>
                        <textarea wire:model="overall_note" rows="2" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Scan Formulir (JPG/PNG/PDF, Opsional, maks. 5 MB)</label>
                        @if($existing_dev_attachment)
                            <div class="mb-2 flex items-center justify-between p-2 rounded bg-gray-50 border border-gray-200 text-xs">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_dev_attachment) }}" target="_blank" class="text-blue-600 hover:underline">📎 Lihat Scan Saat Ini</a>
                                <button type="button" wire:click="removeExistingDevAttachment" class="text-red-600 font-semibold">Hapus</button>
                            </div>
                        @endif
                        <input type="file" wire:model="dev_attachment" accept=".jpg,.jpeg,.png,.pdf" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                        @error('dev_attachment') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="dev_attachment" class="text-xs text-blue-600 mt-1">Mengunggah file scan...</div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" wire:click="$set('showDevModal', false)" class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg font-medium">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm bg-blue-600 text-white rounded-lg font-medium">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Consultation Modal -->
    @if($showConsultModal)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-start justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl my-6 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-800">{{ $editingConsultId ? 'Edit Konsultasi' : 'Catat Konsultasi & Tindak Lanjut' }}</h3>
                    <button wire:click="$set('showConsultModal', false)" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
                </div>
                <form wire:submit.prevent="saveConsult" class="p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Peserta Didik Binaan *</label>
                            <select wire:model="consult_student_id" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($myStudents as $a)
                                    <option value="{{ $a->student_id }}">{{ $a->student?->name }} ({{ $a->student?->schoolClass?->name ?? '-' }})</option>
                                @endforeach
                            </select>
                            @error('consult_student_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal *</label>
                            <input type="date" wire:model="consultation_date" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                            <select wire:model="category" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                <option value="akademik">Akademik</option>
                                <option value="kedisiplinan">Kedisiplinan</option>
                                <option value="sosial">Sosial &amp; Pergaulan</option>
                                <option value="pribadi">Pribadi</option>
                                <option value="pengembangan_diri">Pengembangan Diri</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Tindak Lanjut *</label>
                            <select wire:model="status" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                                <option value="dipantau">Dipantau</option>
                                <option value="rujukan_bk">Rujukan BK</option>
                                <option value="koordinasi_ortu">Koordinasi Ortu</option>
                                <option value="selesai">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan Konsultasi / Permasalahan <span class="text-xs text-gray-400 font-normal">(opsional jika upload scan)</span></label>
                        <textarea wire:model="issue_summary" rows="3" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"></textarea>
                        @error('issue_summary') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tindakan / Tindak Lanjut</label>
                        <textarea wire:model="action_taken" rows="2" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Koordinasi Dengan (Opsional)</label>
                        <input type="text" wire:model="coordination_with" placeholder="Contoh: Guru BK, Wali Kelas, Orang Tua..."
                               class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Scan Formulir (JPG/PNG/PDF, Opsional, maks. 5 MB)</label>
                        @if($existing_consult_attachment)
                            <div class="mb-2 flex items-center justify-between p-2 rounded bg-gray-50 border border-gray-200 text-xs">
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_consult_attachment) }}" target="_blank" class="text-blue-600 hover:underline">📎 Lihat Scan Saat Ini</a>
                                <button type="button" wire:click="removeExistingConsultAttachment" class="text-red-600 font-semibold">Hapus</button>
                            </div>
                        @endif
                        <input type="file" wire:model="consult_attachment" accept=".jpg,.jpeg,.png,.pdf" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
                        @error('consult_attachment') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        <div wire:loading wire:target="consult_attachment" class="text-xs text-blue-600 mt-1">Mengunggah file scan...</div>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" wire:click="$set('showConsultModal', false)" class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg font-medium">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm bg-purple-600 text-white rounded-lg font-medium">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>
