<div class="gwu-page">
    @include('guru-wali._ui-styles')

    <!-- Hero Banner -->
    <div class="gwu-hero">
        <div>
            <div class="gwu-hero-kicker">Program Guru Wali · SIMKUR</div>
            <h1>Perkembangan &amp; Tindak Lanjut</h1>
            <p>Pemantauan berkala 5 aspek siswa binaan serta catatan konsultasi &amp; penanganan kasus khusus.</p>
        </div>
        <div class="gwu-hero-actions">
            @if($periodId)
                @if($activeTab === 'development')
                    <a href="{{ route('guru-wali.development.template-word', $periodId) }}" class="gwu-btn gwu-btn-glass">
                        📄 Template 5 Aspek
                    </a>
                @else
                    <a href="{{ route('guru-wali.consultations.template-word', $periodId) }}" class="gwu-btn gwu-btn-glass">
                        📄 Template Konsultasi
                    </a>
                @endif
            @endif
            @if($myStudents->isNotEmpty())
                @if($activeTab === 'development')
                    <button wire:click="openDevCreate" class="gwu-btn gwu-btn-white">+ Catat Perkembangan</button>
                @else
                    <button wire:click="openConsultCreate" class="gwu-btn gwu-btn-white">+ Catat Konsultasi</button>
                @endif
            @endif
        </div>
    </div>

    <!-- Sub-nav Pills -->
    <nav class="gwu-subnav">
        <a href="{{ route('guru-wali.administration') }}">📂 Pusat Administrasi</a>
        <a href="{{ route('guru-wali.students') }}">👥 Binaan Saya</a>
        <a href="{{ route('guru-wali.journals') }}">📝 Jurnal Pertemuan</a>
        <a href="{{ route('guru-wali.progress') }}" class="is-active">📊 Perkembangan &amp; Tindak Lanjut</a>
        @if(auth()->user()->isAdmin() || auth()->user()->isWakaKurikulum() || auth()->user()->isKepalaSekolah())
            <a href="{{ route('guru-wali.monev') }}">🗂️ Monev</a>
        @endif
    </nav>

    <!-- Flash -->
    @if (session()->has('success'))
        <div class="gwu-alert gwu-alert-success">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Period Selector -->
    <div class="gwu-toolbar">
        <label style="font-size:13px;font-weight:700;color:#475569;">Periode:</label>
        <select wire:model.live="periodId" class="gwu-control" style="max-width:340px;">
            @foreach($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @endforeach
        </select>
    </div>

    <!-- Tabs -->
    <div class="gwu-tabs">
        <button wire:click="setTab('development')" class="gwu-tab {{ $activeTab === 'development' ? 'is-active-blue' : '' }}">
            📈 Pemantauan 5 Aspek ({{ $devRecords->count() }})
        </button>
        <button wire:click="setTab('consultations')" class="gwu-tab {{ $activeTab === 'consultations' ? 'is-active-purple' : '' }}">
            🤝 Konsultasi &amp; Tindak Lanjut ({{ $consultations->count() }})
        </button>
    </div>

    @if($activeTab === 'development')
        @if($devRecords->isEmpty())
            <div class="gwu-empty">
                <div class="gwu-empty-icon">📈</div>
                <p class="gwu-empty-title">Belum ada data pemantauan 5 aspek</p>
                <p class="gwu-empty-sub">Catat perkembangan siswa secara berkala atau unduh template Word untuk diisi manual lalu unggah scan-nya.</p>
            </div>
        @else
            <!-- Mobile Cards -->
            <div class="gwu-cards">
                @foreach($devRecords as $rec)
                    <div class="gwu-mcard">
                        <div class="gwu-mcard-top">
                            <div>
                                <div class="gwu-mcard-title">{{ $rec->student?->name ?? '-' }}</div>
                                <div class="gwu-mcard-sub">{{ $rec->student?->schoolClass?->name ?? '-' }} · {{ $rec->record_date->format('d M Y') }}</div>
                            </div>
                            <span class="gwu-badge gwu-badge-blue">Rata {{ $rec->average_score }}</span>
                        </div>
                        <div class="gwu-mcard-meta" style="gap:6px;">
                            <span class="gwu-score gwu-score-{{ $rec->aspek_akademik }}">Aka: {{ $rec->aspek_akademik }}</span>
                            <span class="gwu-score gwu-score-{{ $rec->aspek_kedisiplinan }}">Dis: {{ $rec->aspek_kedisiplinan }}</span>
                            <span class="gwu-score gwu-score-{{ $rec->aspek_sosial }}">Sos: {{ $rec->aspek_sosial }}</span>
                            <span class="gwu-score gwu-score-{{ $rec->aspek_pribadi }}">Pri: {{ $rec->aspek_pribadi }}</span>
                            <span class="gwu-score gwu-score-{{ $rec->aspek_pengembangan }}">PD: {{ $rec->aspek_pengembangan }}</span>
                        </div>
                        <div class="gwu-mcard-actions">
                            @if($rec->attachment_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($rec->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Scan</a>
                            @endif
                            <a href="{{ route('guru-wali.development.word', $rec->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                            <button wire:click="openDevEdit({{ $rec->id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Edit</button>
                            <button wire:click="deleteDev({{ $rec->id }})" wire:confirm="Hapus catatan ini?" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Table -->
            <div class="gwu-panel gwu-table-wrap">
                <table class="gwu-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th class="c">Akademik</th>
                            <th class="c">Disiplin</th>
                            <th class="c">Sosial</th>
                            <th class="c">Pribadi</th>
                            <th class="c">Peng. Diri</th>
                            <th class="c">Rata-rata</th>
                            <th class="c">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($devRecords as $rec)
                            <tr>
                                <td style="white-space:nowrap;font-size:12.5px;color:#475569;">{{ $rec->record_date->format('d M Y') }}</td>
                                <td>
                                    <div style="font-weight:700;color:#0f172a;">{{ $rec->student?->name ?? '-' }}</div>
                                    <div style="font-size:12px;color:#64748b;">{{ $rec->student?->schoolClass?->name ?? '-' }}</div>
                                </td>
                                @foreach(['aspek_akademik', 'aspek_kedisiplinan', 'aspek_sosial', 'aspek_pribadi', 'aspek_pengembangan'] as $col)
                                    <td class="c"><span class="gwu-score gwu-score-{{ $rec->$col }}">{{ $rec->$col }}</span></td>
                                @endforeach
                                <td class="c" style="font-weight:800;color:#0f172a;">{{ $rec->average_score }}</td>
                                <td class="c" style="white-space:nowrap;">
                                    <div style="display:inline-flex;gap:5px;">
                                        @if($rec->attachment_path)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($rec->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Scan</a>
                                        @endif
                                        <a href="{{ route('guru-wali.development.word', $rec->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                                        <button wire:click="openDevEdit({{ $rec->id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Edit</button>
                                        <button wire:click="deleteDev({{ $rec->id }})" wire:confirm="Hapus catatan ini?" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
        <p class="gwu-legend">Skala: <strong>1</strong> = Perlu Perhatian · <strong>2</strong> = Cukup · <strong>3</strong> = Baik · <strong>4</strong> = Sangat Baik</p>
    @else
        @if($consultations->isEmpty())
            <div class="gwu-empty">
                <div class="gwu-empty-icon">🤝</div>
                <p class="gwu-empty-title">Belum ada catatan konsultasi &amp; tindak lanjut</p>
                <p class="gwu-empty-sub">Diisi saat siswa memerlukan pendampingan khusus, koordinasi orang tua, atau rujukan BK.</p>
            </div>
        @else
            <!-- Mobile Cards -->
            <div class="gwu-cards">
                @foreach($consultations as $c)
                    @php
                        $statusBadge = match ($c->status) {
                            'rujukan_bk' => 'gwu-badge-purple',
                            'koordinasi_ortu' => 'gwu-badge-orange',
                            'selesai' => 'gwu-badge-green',
                            default => 'gwu-badge-yellow',
                        };
                    @endphp
                    <div class="gwu-mcard">
                        <div class="gwu-mcard-top">
                            <div>
                                <div class="gwu-mcard-title">{{ $c->student?->name ?? '-' }}</div>
                                <div class="gwu-mcard-sub">{{ $c->consultation_date->format('d M Y') }} · {{ $c->category_label }}</div>
                            </div>
                            <span class="gwu-badge {{ $statusBadge }}">{{ $c->status_label }}</span>
                        </div>
                        <div class="gwu-mcard-body gwu-text-wrap">
                            {{ $c->issue_summary }}
                            @if($c->action_taken)
                                <div style="margin-top:6px;font-size:12.5px;color:#475569;"><strong>Tindak lanjut:</strong> {{ $c->action_taken }}</div>
                            @endif
                            @if($c->coordination_with)
                                <div style="margin-top:4px;font-size:12px;color:#1d4ed8;font-weight:600;">Koordinasi: {{ $c->coordination_with }}</div>
                            @endif
                        </div>
                        <div class="gwu-mcard-actions">
                            @if($c->attachment_path)
                                <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($c->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Scan</a>
                            @endif
                            <a href="{{ route('guru-wali.consultations.word', $c->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                            <button wire:click="openConsultEdit({{ $c->id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Edit</button>
                            <button wire:click="deleteConsult({{ $c->id }})" wire:confirm="Hapus catatan ini?" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Desktop Table -->
            <div class="gwu-panel gwu-table-wrap">
                <table class="gwu-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Siswa</th>
                            <th>Kategori</th>
                            <th>Ringkasan &amp; Tindak Lanjut</th>
                            <th class="c">Status</th>
                            <th class="c">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($consultations as $c)
                            @php
                                $statusBadge = match ($c->status) {
                                    'rujukan_bk' => 'gwu-badge-purple',
                                    'koordinasi_ortu' => 'gwu-badge-orange',
                                    'selesai' => 'gwu-badge-green',
                                    default => 'gwu-badge-yellow',
                                };
                            @endphp
                            <tr>
                                <td class="top" style="white-space:nowrap;font-size:12.5px;color:#475569;">{{ $c->consultation_date->format('d M Y') }}</td>
                                <td class="top">
                                    <div style="font-weight:700;color:#0f172a;">{{ $c->student?->name ?? '-' }}</div>
                                    <div style="font-size:12px;color:#64748b;">{{ $c->student?->schoolClass?->name ?? '-' }}</div>
                                </td>
                                <td class="top" style="white-space:nowrap;font-size:12.5px;font-weight:600;color:#334155;">{{ $c->category_label }}</td>
                                <td class="top" style="max-width:380px;">
                                    <div style="font-size:12.5px;color:#1e293b;" class="gwu-text-wrap">{{ $c->issue_summary }}</div>
                                    @if($c->action_taken)
                                        <div style="font-size:12px;color:#475569;margin-top:4px;"><strong>Tindak lanjut:</strong> {{ $c->action_taken }}</div>
                                    @endif
                                    @if($c->coordination_with)
                                        <div style="font-size:11.5px;color:#1d4ed8;font-weight:600;margin-top:3px;">Koordinasi: {{ $c->coordination_with }}</div>
                                    @endif
                                </td>
                                <td class="c top" style="white-space:nowrap;">
                                    <span class="gwu-badge {{ $statusBadge }}">{{ $c->status_label }}</span>
                                </td>
                                <td class="c top" style="white-space:nowrap;">
                                    <div style="display:inline-flex;gap:5px;">
                                        @if($c->attachment_path)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($c->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Scan</a>
                                        @endif
                                        <a href="{{ route('guru-wali.consultations.word', $c->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                                        <button wire:click="openConsultEdit({{ $c->id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Edit</button>
                                        <button wire:click="deleteConsult({{ $c->id }})" wire:confirm="Hapus catatan ini?" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endif

    <!-- Development Modal -->
    @if($showDevModal)
        <div class="gwu-backdrop">
            <div class="gwu-modal">
                <div class="gwu-modal-head">
                    <div>
                        <h3>{{ $editingDevId ? 'Edit Pemantauan Perkembangan' : 'Catat Pemantauan 5 Aspek' }}</h3>
                        <p>Skala: 1 = Perlu Perhatian · 2 = Cukup · 3 = Baik · 4 = Sangat Baik</p>
                    </div>
                    <button type="button" wire:click="$set('showDevModal', false)" class="gwu-close" aria-label="Tutup">&times;</button>
                </div>

                <form wire:submit.prevent="saveDev" style="display:flex;flex-direction:column;flex:1;min-height:0;">
                    <div class="gwu-modal-body">
                        <div class="gwu-form-grid-2">
                            <div class="gwu-field">
                                <label>Peserta Didik Binaan *</label>
                                <select wire:model="dev_student_id">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($myStudents as $a)
                                        <option value="{{ $a->student_id }}">{{ $a->student?->name }} ({{ $a->student?->schoolClass?->name ?? '-' }})</option>
                                    @endforeach
                                </select>
                                @error('dev_student_id') <p class="gwu-err">{{ $message }}</p> @enderror
                            </div>
                            <div class="gwu-field">
                                <label>Tanggal Pemantauan *</label>
                                <input type="date" wire:model="dev_record_date">
                            </div>
                        </div>

                        <div style="display:flex;flex-direction:column;gap:8px;">
                            @foreach([
                                ['aspek_akademik', 'catatan_akademik', '1. Akademik'],
                                ['aspek_kedisiplinan', 'catatan_kedisiplinan', '2. Kedisiplinan'],
                                ['aspek_sosial', 'catatan_sosial', '3. Sosial & Pergaulan'],
                                ['aspek_pribadi', 'catatan_pribadi', '4. Pribadi'],
                                ['aspek_pengembangan', 'catatan_pengembangan', '5. Pengembangan Diri'],
                            ] as [$scoreField, $noteField, $label])
                                <div class="gwu-aspek-row">
                                    <div class="gwu-aspek-row-title">{{ $label }}</div>
                                    <select wire:model="{{ $scoreField }}" class="gwu-control" style="padding:7px 10px;font-size:14px;">
                                        <option value="1">1 - Perlu Perhatian</option>
                                        <option value="2">2 - Cukup</option>
                                        <option value="3">3 - Baik</option>
                                        <option value="4">4 - Sangat Baik</option>
                                    </select>
                                    <input type="text" wire:model="{{ $noteField }}" placeholder="Catatan singkat..." class="gwu-control" style="padding:7px 10px;font-size:14px;">
                                </div>
                            @endforeach
                        </div>

                        <div class="gwu-field">
                            <label>Catatan Umum <span style="font-weight:400;color:#64748b;font-size:12px;">(opsional)</span></label>
                            <textarea wire:model="overall_note" rows="2"></textarea>
                        </div>

                        <div class="gwu-upload-box">
                            <label style="display:block;font-size:13px;font-weight:700;color:#1e3a8a;margin-bottom:6px;">
                                📎 Upload Scan Formulir (JPG / PNG / PDF, Opsional, maks. 5 MB)
                            </label>
                            @if($existing_dev_attachment)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;padding:7px 10px;border-radius:8px;background:#fff;border:1px solid #bfdbfe;font-size:12.5px;">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_dev_attachment) }}" target="_blank" style="color:#1d4ed8;font-weight:600;text-decoration:none;">Lihat Scan Saat Ini</a>
                                    <button type="button" wire:click="removeExistingDevAttachment" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                </div>
                            @endif
                            <input type="file" wire:model="dev_attachment" accept=".jpg,.jpeg,.png,.pdf">
                            @error('dev_attachment') <p class="gwu-err">{{ $message }}</p> @enderror
                            <div wire:loading wire:target="dev_attachment" class="gwu-hint" style="color:#1d4ed8;">Mengunggah file scan...</div>
                        </div>
                    </div>

                    <div class="gwu-modal-foot">
                        <div></div>
                        <div style="display:flex;gap:8px;">
                            <button type="button" wire:click="$set('showDevModal', false)" class="gwu-btn gwu-btn-ghost">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" class="gwu-btn gwu-btn-primary">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Consultation Modal -->
    @if($showConsultModal)
        <div class="gwu-backdrop">
            <div class="gwu-modal">
                <div class="gwu-modal-head">
                    <div>
                        <h3>{{ $editingConsultId ? 'Edit Konsultasi' : 'Catat Konsultasi & Tindak Lanjut' }}</h3>
                        <p>Isi ringkasan kasus atau cukup unggah scan formulir yang sudah diisi.</p>
                    </div>
                    <button type="button" wire:click="$set('showConsultModal', false)" class="gwu-close" aria-label="Tutup">&times;</button>
                </div>

                <form wire:submit.prevent="saveConsult" style="display:flex;flex-direction:column;flex:1;min-height:0;">
                    <div class="gwu-modal-body">
                        <div class="gwu-form-grid-2">
                            <div class="gwu-field">
                                <label>Peserta Didik Binaan *</label>
                                <select wire:model="consult_student_id">
                                    <option value="">-- Pilih Siswa --</option>
                                    @foreach($myStudents as $a)
                                        <option value="{{ $a->student_id }}">{{ $a->student?->name }} ({{ $a->student?->schoolClass?->name ?? '-' }})</option>
                                    @endforeach
                                </select>
                                @error('consult_student_id') <p class="gwu-err">{{ $message }}</p> @enderror
                            </div>
                            <div class="gwu-field">
                                <label>Tanggal *</label>
                                <input type="date" wire:model="consultation_date">
                            </div>
                        </div>

                        <div class="gwu-form-grid-2">
                            <div class="gwu-field">
                                <label>Kategori *</label>
                                <select wire:model="category">
                                    <option value="akademik">Akademik</option>
                                    <option value="kedisiplinan">Kedisiplinan</option>
                                    <option value="sosial">Sosial &amp; Pergaulan</option>
                                    <option value="pribadi">Pribadi</option>
                                    <option value="pengembangan_diri">Pengembangan Diri</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="gwu-field">
                                <label>Status Tindak Lanjut *</label>
                                <select wire:model="status">
                                    <option value="dipantau">Dipantau</option>
                                    <option value="rujukan_bk">Rujukan BK</option>
                                    <option value="koordinasi_ortu">Koordinasi Ortu</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>

                        <div class="gwu-field">
                            <label>Ringkasan Konsultasi / Permasalahan <span style="font-weight:400;color:#64748b;font-size:12px;">(opsional jika upload scan)</span></label>
                            <textarea wire:model="issue_summary" rows="3"></textarea>
                            @error('issue_summary') <p class="gwu-err">{{ $message }}</p> @enderror
                        </div>

                        <div class="gwu-field">
                            <label>Tindakan / Tindak Lanjut</label>
                            <textarea wire:model="action_taken" rows="2"></textarea>
                        </div>

                        <div class="gwu-field">
                            <label>Koordinasi Dengan <span style="font-weight:400;color:#64748b;font-size:12px;">(opsional)</span></label>
                            <input type="text" wire:model="coordination_with" placeholder="Contoh: Guru BK, Wali Kelas, Orang Tua...">
                        </div>

                        <div class="gwu-upload-box">
                            <label style="display:block;font-size:13px;font-weight:700;color:#1e3a8a;margin-bottom:6px;">
                                📎 Upload Scan Formulir (JPG / PNG / PDF, Opsional, maks. 5 MB)
                            </label>
                            @if($existing_consult_attachment)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;padding:7px 10px;border-radius:8px;background:#fff;border:1px solid #bfdbfe;font-size:12.5px;">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_consult_attachment) }}" target="_blank" style="color:#1d4ed8;font-weight:600;text-decoration:none;">Lihat Scan Saat Ini</a>
                                    <button type="button" wire:click="removeExistingConsultAttachment" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                </div>
                            @endif
                            <input type="file" wire:model="consult_attachment" accept=".jpg,.jpeg,.png,.pdf">
                            @error('consult_attachment') <p class="gwu-err">{{ $message }}</p> @enderror
                            <div wire:loading wire:target="consult_attachment" class="gwu-hint" style="color:#1d4ed8;">Mengunggah file scan...</div>
                        </div>
                    </div>

                    <div class="gwu-modal-foot">
                        <div></div>
                        <div style="display:flex;gap:8px;">
                            <button type="button" wire:click="$set('showConsultModal', false)" class="gwu-btn gwu-btn-ghost">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" class="gwu-btn gwu-btn-purple">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
