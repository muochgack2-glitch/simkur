<div class="gwu-page">
    @include('guru-wali._ui-styles')

    <!-- Hero Banner -->
    <div class="gwu-hero">
        <div>
            <div class="gwu-hero-kicker">Program Guru Wali · SIMKUR</div>
            <h1>Jurnal Pertemuan Guru Wali</h1>
            <p>Catat pertemuan perdana, rutin bulanan, maupun khusus. Tersedia cetak A4, template Word, dan upload scan.</p>
        </div>
        @if($periodId)
            <div class="gwu-hero-actions">
                <a href="{{ route('guru-wali.journals.template-word', $periodId) }}" class="gwu-btn gwu-btn-glass">
                    📄 Template Word
                </a>
                @if($myStudents->isNotEmpty())
                    <button wire:click="openCreateModal" class="gwu-btn gwu-btn-white">
                        + Tambah Jurnal
                    </button>
                @endif
            </div>
        @endif
    </div>

    <!-- Sub-nav Pills -->
    <nav class="gwu-subnav">
        <a href="{{ route('guru-wali.administration') }}">📂 Pusat Administrasi</a>
        <a href="{{ route('guru-wali.students') }}">👥 Binaan Saya</a>
        <a href="{{ route('guru-wali.journals') }}" class="is-active">📝 Jurnal Pertemuan</a>
        <a href="{{ route('guru-wali.progress') }}">📊 Perkembangan &amp; Tindak Lanjut</a>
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
    @if (session()->has('error'))
        <div class="gwu-alert gwu-alert-error">
            <span>⚠️</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Filters -->
    <div class="gwu-toolbar">
        <select wire:model.live="periodId" class="gwu-control">
            @foreach($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @endforeach
        </select>

        <input type="month" wire:model.live="filterMonth" class="gwu-control">

        <select wire:model.live="filterType" class="gwu-control">
            <option value="">Semua Jenis Pertemuan</option>
            <option value="perdana">Pertemuan Perdana</option>
            <option value="rutin">Pertemuan Rutin</option>
            <option value="khusus">Pendampingan Khusus</option>
        </select>
    </div>

    @if($journals->isEmpty())
        <div class="gwu-empty">
            <div class="gwu-empty-icon">📝</div>
            @if($myStudents->isEmpty())
                <p class="gwu-empty-title">Belum ada Peserta Didik Binaan pada periode ini</p>
                <p class="gwu-empty-sub">Setelah penetapan dilakukan, Anda dapat mulai mencatat jurnal pertemuan di sini.</p>
            @else
                <p class="gwu-empty-title">Belum ada jurnal pertemuan</p>
                <p class="gwu-empty-sub">Klik tombol <strong>+ Tambah Jurnal</strong> untuk mencatat pertemuan pertama Anda.</p>
            @endif
        </div>
    @else
        <!-- Mobile Cards -->
        <div class="gwu-cards">
            @foreach($journals as $journal)
                @php
                    $hadir = $journal->attendances->where('status', 'hadir')->count();
                    $total = $journal->attendances->count();
                    $badgeCls = $journal->meeting_type === 'perdana'
                        ? 'gwu-badge-blue'
                        : ($journal->meeting_type === 'khusus' ? 'gwu-badge-orange' : 'gwu-badge-green');
                @endphp
                <div class="gwu-mcard">
                    <div class="gwu-mcard-top">
                        <div style="min-width:0;">
                            <div class="gwu-mcard-title gwu-text-wrap">{{ $journal->topic }}</div>
                            <div class="gwu-mcard-sub">{{ $journal->meeting_date->format('d M Y') }} · {{ $journal->meeting_mode_label }}</div>
                        </div>
                        <span class="gwu-badge {{ $badgeCls }}">{{ $journal->meeting_type_label }}</span>
                    </div>
                    <div class="gwu-mcard-body gwu-text-wrap">{{ \Illuminate\Support\Str::limit($journal->summary, 140) }}</div>
                    <div class="gwu-mcard-meta">
                        <span>👥 Kehadiran: <strong>{{ $hadir }}/{{ $total }}</strong> hadir</span>
                        @if($journal->attachment_path)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($journal->attachment_path) }}" target="_blank" style="color:#059669;font-weight:700;text-decoration:none;">
                                📎 Lampiran
                            </a>
                        @endif
                    </div>
                    <div class="gwu-mcard-actions">
                        <a href="{{ route('guru-wali.journals.print', $journal->id) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">🖨️ A4</a>
                        <a href="{{ route('guru-wali.journals.word', $journal->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                        <button wire:click="openEditModal({{ $journal->id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Edit</button>
                        <button wire:click="delete({{ $journal->id }})" wire:confirm="Yakin ingin menghapus jurnal pertemuan ini?" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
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
                        <th>Jenis / Mode</th>
                        <th>Tema &amp; Ringkasan</th>
                        <th class="c">Kehadiran</th>
                        <th class="c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($journals as $journal)
                        @php
                            $hadir = $journal->attendances->where('status', 'hadir')->count();
                            $total = $journal->attendances->count();
                            $badgeCls = $journal->meeting_type === 'perdana'
                                ? 'gwu-badge-blue'
                                : ($journal->meeting_type === 'khusus' ? 'gwu-badge-orange' : 'gwu-badge-green');
                        @endphp
                        <tr>
                            <td class="top" style="white-space:nowrap;">
                                <div style="font-weight:700;color:#0f172a;">{{ $journal->meeting_date->format('d M Y') }}</div>
                                <div style="font-size:12px;color:#64748b;">{{ $journal->month_period }}</div>
                            </td>
                            <td class="top" style="white-space:nowrap;">
                                <span class="gwu-badge {{ $badgeCls }}">{{ $journal->meeting_type_label }}</span>
                                <div style="font-size:12px;color:#64748b;margin-top:4px;">{{ $journal->meeting_mode_label }}</div>
                            </td>
                            <td class="top" style="max-width:400px;">
                                <div style="font-weight:700;color:#0f172a;">{{ $journal->topic }}</div>
                                <div style="font-size:12.5px;color:#475569;margin-top:3px;" class="gwu-text-wrap">{{ \Illuminate\Support\Str::limit($journal->summary, 160) }}</div>
                                @if($journal->attachment_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($journal->attachment_path) }}" target="_blank" style="display:inline-flex;align-items:center;margin-top:5px;font-size:12px;color:#059669;font-weight:600;text-decoration:none;">
                                        📎 Lihat Lampiran / Scan
                                    </a>
                                @endif
                            </td>
                            <td class="c top" style="white-space:nowrap;">
                                <span style="font-weight:800;color:#0f172a;">{{ $hadir }}</span>
                                <span style="color:#64748b;font-size:12.5px;"> / {{ $total }} hadir</span>
                            </td>
                            <td class="c top" style="white-space:nowrap;">
                                <div style="display:inline-flex;gap:5px;">
                                    <a href="{{ route('guru-wali.journals.print', $journal->id) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">🖨️ A4</a>
                                    <a href="{{ route('guru-wali.journals.word', $journal->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                                    <button wire:click="openEditModal({{ $journal->id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Edit</button>
                                    <button wire:click="delete({{ $journal->id }})" wire:confirm="Yakin ingin menghapus jurnal pertemuan ini?" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Create / Edit Modal -->
    @if($showModal)
        <div class="gwu-backdrop">
            <div class="gwu-modal">
                <div class="gwu-modal-head">
                    <div>
                        <h3>{{ $editingJournalId ? 'Edit Jurnal Pertemuan' : 'Tambah Jurnal Pertemuan' }}</h3>
                        <p>Isi langsung atau cukup unggah file scan formulir Word yang sudah ditandatangani.</p>
                    </div>
                    <button type="button" wire:click="closeModal" class="gwu-close" aria-label="Tutup">&times;</button>
                </div>

                <form wire:submit.prevent="save" style="display:flex;flex-direction:column;flex:1;min-height:0;">
                    <div class="gwu-modal-body">
                        <div class="gwu-form-grid-3">
                            <div class="gwu-field">
                                <label>Jenis Pertemuan *</label>
                                <select wire:model="meeting_type">
                                    <option value="perdana">Pertemuan Perdana</option>
                                    <option value="rutin">Pertemuan Rutin</option>
                                    <option value="khusus">Pendampingan Khusus</option>
                                </select>
                            </div>
                            <div class="gwu-field">
                                <label>Mode Pertemuan *</label>
                                <select wire:model.live="meeting_mode">
                                    <option value="kelompok">Kelompok</option>
                                    <option value="individu">Individu</option>
                                </select>
                            </div>
                            <div class="gwu-field">
                                <label>Tanggal *</label>
                                <input type="date" wire:model="meeting_date">
                                @error('meeting_date') <p class="gwu-err">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="gwu-field">
                            <label>Tema / Topik Pertemuan *</label>
                            <input type="text" wire:model="topic" placeholder="Contoh: Kedisiplinan Kehadiran dan Tanggung Jawab Belajar">
                            @error('topic') <p class="gwu-err">{{ $message }}</p> @enderror
                        </div>

                        <div class="gwu-field">
                            <label>Ringkasan / Hasil Pertemuan <span style="font-weight:400;color:#64748b;font-size:12px;">(opsional jika upload scan)</span></label>
                            <textarea wire:model="summary" rows="3" placeholder="Uraikan poin penting, diskusi, dan kondisi siswa..."></textarea>
                            @error('summary') <p class="gwu-err">{{ $message }}</p> @enderror
                        </div>

                        <div class="gwu-field">
                            <label>Rencana Tindak Lanjut <span style="font-weight:400;color:#64748b;font-size:12px;">(opsional)</span></label>
                            <textarea wire:model="follow_up" rows="2" placeholder="Langkah lanjut atau koordinasi yang diperlukan..."></textarea>
                        </div>

                        <div class="gwu-upload-box">
                            <label style="display:block;font-size:13px;font-weight:700;color:#1e3a8a;margin-bottom:6px;">
                                📎 Upload Foto / Scan Formulir (JPG / PNG / PDF, Opsional, maks. 5 MB)
                            </label>
                            @if($existing_attachment)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;padding:7px 10px;border-radius:8px;background:#fff;border:1px solid #bfdbfe;font-size:12.5px;">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_attachment) }}" target="_blank" style="color:#1d4ed8;font-weight:600;text-decoration:none;">Lihat Lampiran Saat Ini</a>
                                    <button type="button" wire:click="removeExistingAttachment" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                </div>
                            @endif
                            <input type="file" wire:model="attachment" accept=".jpg,.jpeg,.png,.pdf">
                            @error('attachment') <p class="gwu-err">{{ $message }}</p> @enderror
                            <div wire:loading wire:target="attachment" class="gwu-hint" style="color:#1d4ed8;">Mengunggah lampiran...</div>
                        </div>

                        <!-- Attendance Checklist -->
                        <div>
                            <label style="display:block;font-size:13px;font-weight:700;color:#1e293b;margin-bottom:6px;">Daftar Hadir Peserta Didik Binaan *</label>
                            @error('attendances') <p class="gwu-err" style="margin-bottom:6px;">{{ $message }}</p> @enderror
                            <div style="border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;max-height:260px;overflow-y:auto;">
                                <table class="gwu-table" style="font-size:12.5px;">
                                    <thead style="position:sticky;top:0;z-index:2;">
                                        <tr>
                                            <th class="c" style="width:46px;">Ikut</th>
                                            <th>Nama Siswa</th>
                                            <th style="width:110px;">Status</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($myStudents as $assignment)
                                            @php $sid = $assignment->student_id; @endphp
                                            <tr>
                                                <td class="c">
                                                    <input type="checkbox" wire:model="attendances.{{ $sid }}.selected" style="width:17px;height:17px;accent-color:#2563eb;">
                                                </td>
                                                <td>
                                                    <div style="font-weight:600;color:#0f172a;">{{ $assignment->student?->name }}</div>
                                                    <div style="font-size:11px;color:#64748b;">{{ $assignment->student?->schoolClass?->name ?? '-' }}</div>
                                                </td>
                                                <td>
                                                    <select wire:model="attendances.{{ $sid }}.status" class="gwu-control" style="padding:5px 8px;font-size:13px;width:100%;">
                                                        <option value="hadir">Hadir</option>
                                                        <option value="izin">Izin</option>
                                                        <option value="sakit">Sakit</option>
                                                        <option value="alpha">Alpha</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" wire:model="attendances.{{ $sid }}.note" placeholder="Catatan..." class="gwu-control" style="padding:5px 8px;font-size:13px;width:100%;">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="gwu-modal-foot">
                        <div></div>
                        <div style="display:flex;gap:8px;">
                            <button type="button" wire:click="closeModal" class="gwu-btn gwu-btn-ghost">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" class="gwu-btn gwu-btn-primary">Simpan Jurnal</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
