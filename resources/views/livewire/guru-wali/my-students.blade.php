<div class="gwu-page">
    @include('guru-wali._ui-styles')

    <!-- Hero Banner -->
    <div class="gwu-hero">
        <div>
            <div class="gwu-hero-kicker">Program Guru Wali · SIMKUR</div>
            <h1>Peserta Didik Binaan Saya</h1>
            <p>Daftar binaan, profil awal, SK Penugasan, dan cetak laporan akhir semester.</p>
        </div>
        <div class="gwu-hero-actions">
            @if($period)
                <a href="{{ route('guru-wali.profiles.template-word', $period->id) }}" class="gwu-btn gwu-btn-glass">
                    📄 Template Word Profil
                </a>
            @endif
            @if($period && $period->sk_file_path)
                <a href="{{ route('guru-wali.sk.download', $period->id) }}" target="_blank" class="gwu-btn gwu-btn-glass">
                    📑 Unduh SK
                </a>
            @endif
            @if($period && $stats['total_students'] > 0)
                <a href="{{ route('guru-wali.report.print', $period->id) }}" target="_blank" class="gwu-btn gwu-btn-white">
                    🖨️ Laporan Akhir
                </a>
            @endif
        </div>
    </div>

    <!-- Sub-nav Pills -->
    <nav class="gwu-subnav">
        <a href="{{ route('guru-wali.administration') }}">📂 Pusat Administrasi</a>
        <a href="{{ route('guru-wali.students') }}" class="is-active">👥 Binaan Saya</a>
        <a href="{{ route('guru-wali.journals') }}">📝 Jurnal Pertemuan</a>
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

    <!-- Period Selector -->
    <div class="gwu-toolbar">
        <label style="font-size:13px;font-weight:700;color:#475569;">Periode:</label>
        <select wire:model.live="periodId" class="gwu-control" style="max-width:340px;">
            @forelse($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @empty
                <option value="">Belum ada periode</option>
            @endforelse
        </select>
    </div>

    <!-- Summary Stats -->
    <div class="gwu-stats">
        <div class="gwu-stat">
            <div class="gwu-stat-label">Total Binaan</div>
            <div class="gwu-stat-val">{{ $stats['total_students'] }}</div>
        </div>
        <div class="gwu-stat gwu-stat-green">
            <div class="gwu-stat-label">Profil Awal</div>
            <div class="gwu-stat-val">{{ $stats['profiles_done'] }} <span class="gwu-stat-sub">/ {{ $stats['total_students'] }}</span></div>
        </div>
        <div class="gwu-stat gwu-stat-blue">
            <div class="gwu-stat-label">Jurnal Pertemuan</div>
            <div class="gwu-stat-val">{{ $stats['journals_count'] }}</div>
        </div>
        <div class="gwu-stat gwu-stat-amber">
            <div class="gwu-stat-label">Kasus Dipantau</div>
            <div class="gwu-stat-val">{{ $stats['active_cases'] }}</div>
        </div>
    </div>

    @if($assignments->isEmpty())
        <div class="gwu-empty">
            <div class="gwu-empty-icon">👥</div>
            <p class="gwu-empty-title">Belum ada Peserta Didik Binaan pada periode ini</p>
            <p class="gwu-empty-sub">Silakan hubungi Admin / Waka Kurikulum jika penetapan Guru Wali belum dijalankan.</p>
        </div>
    @else
        <!-- Mobile Cards -->
        <div class="gwu-cards">
            @foreach($assignments as $assignment)
                @php
                    $student = $assignment->student;
                    $profile = $profiles->get($assignment->student_id);
                @endphp
                <div class="gwu-mcard">
                    <div class="gwu-mcard-top">
                        <div>
                            <div class="gwu-mcard-title">{{ $student?->name ?? '-' }}</div>
                            <div class="gwu-mcard-sub">
                                {{ $student?->schoolClass?->name ?? '-' }} · NIS: {{ $student?->nis ?? '-' }}
                            </div>
                        </div>
                        @if($profile)
                            <span class="gwu-badge gwu-badge-green">✓ Profil Terisi</span>
                        @else
                            <span class="gwu-badge gwu-badge-yellow">Belum Diisi</span>
                        @endif
                    </div>
                    <div class="gwu-mcard-meta">
                        <span>📱 Siswa: {{ $student?->no_hp ?? '-' }}</span>
                        <span>👪 Ortu: {{ $student?->parent_phone ?? '-' }}</span>
                    </div>
                    <div class="gwu-mcard-actions">
                        <button wire:click="openProfileModal({{ $assignment->student_id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">
                            {{ $profile ? '✏️ Edit Profil' : '+ Isi Profil' }}
                        </button>
                        @if($periodId)
                            <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $assignment->student_id]) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                                📄 Word
                            </a>
                        @endif
                        @if($profile && $profile->attachment_path)
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">
                                📎 Scan
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="gwu-panel gwu-table-wrap">
            <table class="gwu-table">
                <thead>
                    <tr>
                        <th style="width:48px;">No</th>
                        <th>Nama Peserta Didik</th>
                        <th>Kelas</th>
                        <th>Kontak</th>
                        <th class="c">Profil Awal</th>
                        <th class="c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignments as $idx => $assignment)
                        @php
                            $student = $assignment->student;
                            $profile = $profiles->get($assignment->student_id);
                        @endphp
                        <tr>
                            <td style="color:#64748b;">{{ $idx + 1 }}</td>
                            <td>
                                <div style="font-weight:700;color:#0f172a;">{{ $student?->name ?? '-' }}</div>
                                <div style="font-size:12px;color:#64748b;">NIS: {{ $student?->nis ?? '-' }}{{ $student?->nisn ? ' · NISN: ' . $student->nisn : '' }}</div>
                            </td>
                            <td>{{ $student?->schoolClass?->name ?? '-' }}</td>
                            <td style="font-size:12.5px;color:#475569;">
                                <div>Siswa: {{ $student?->no_hp ?? '-' }}</div>
                                <div>Ortu: {{ $student?->parent_phone ?? '-' }}</div>
                            </td>
                            <td class="c">
                                @if($profile)
                                    <span class="gwu-badge gwu-badge-green">✓ Sudah Diisi</span>
                                    @if($profile->attachment_path)
                                        <div style="margin-top:4px;">
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->attachment_path) }}" target="_blank" style="font-size:11.5px;color:#059669;font-weight:600;text-decoration:none;">
                                                📎 Lihat Scan
                                            </a>
                                        </div>
                                    @endif
                                @else
                                    <span class="gwu-badge gwu-badge-yellow">Belum Diisi</span>
                                @endif
                            </td>
                            <td class="c" style="white-space:nowrap;">
                                <div style="display:inline-flex;gap:6px;">
                                    <button wire:click="openProfileModal({{ $assignment->student_id }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">
                                        {{ $profile ? 'Edit Profil' : 'Isi Profil' }}
                                    </button>
                                    @if($periodId)
                                        <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $assignment->student_id]) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                                            Word
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Profile Modal -->
    @if($showProfileModal)
        <div class="gwu-backdrop">
            <div class="gwu-modal">
                <div class="gwu-modal-head">
                    <div>
                        <h3>Profil Awal Peserta Didik Binaan</h3>
                        <p>{{ $editingStudentName }}</p>
                    </div>
                    <button type="button" wire:click="closeProfileModal" class="gwu-close" aria-label="Tutup">&times;</button>
                </div>

                <form wire:submit.prevent="saveProfile" style="display:flex;flex-direction:column;flex:1;min-height:0;">
                    <div class="gwu-modal-body">
                        <div class="gwu-field">
                            <label>Kondisi Awal Peserta Didik</label>
                            <textarea wire:model="kondisi_awal" rows="3" placeholder="Gambaran umum akademik, kehadiran, pergaulan, atau hal yang perlu diperhatikan..."></textarea>
                        </div>
                        <div class="gwu-field">
                            <label>Minat, Bakat &amp; Potensi</label>
                            <textarea wire:model="minat_bakat" rows="2" placeholder="Hobi, keunggulan, ekstrakurikuler, atau cita-cita..."></textarea>
                        </div>
                        <div class="gwu-field">
                            <label>Harapan &amp; Target Pendampingan</label>
                            <textarea wire:model="harapan" rows="2" placeholder="Harapan siswa maupun target pendampingan ke depan..."></textarea>
                        </div>
                        <div class="gwu-field">
                            <label>Catatan Penting Lainnya</label>
                            <textarea wire:model="catatan_penting" rows="2" placeholder="Catatan khusus bila ada..."></textarea>
                        </div>

                        <div class="gwu-upload-box">
                            <label style="display:block;font-size:13px;font-weight:700;color:#1e3a8a;margin-bottom:6px;">
                                📎 Upload Scan Formulir (JPG / PNG / PDF, Opsional, maks. 5 MB)
                            </label>
                            @if($existing_profile_attachment)
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:8px;padding:7px 10px;border-radius:8px;background:#fff;border:1px solid #bfdbfe;font-size:12.5px;">
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_profile_attachment) }}" target="_blank" style="color:#1d4ed8;font-weight:600;text-decoration:none;">
                                        Lihat Scan Saat Ini
                                    </a>
                                    <button type="button" wire:click="removeExistingProfileAttachment" class="gwu-btn gwu-btn-sm gwu-btn-soft-red">Hapus</button>
                                </div>
                            @endif
                            <input type="file" wire:model="profile_attachment" accept=".jpg,.jpeg,.png,.pdf">
                            @error('profile_attachment') <p class="gwu-err">{{ $message }}</p> @enderror
                            <div wire:loading wire:target="profile_attachment" class="gwu-hint" style="color:#1d4ed8;">Mengunggah file scan...</div>
                        </div>
                    </div>

                    <div class="gwu-modal-foot">
                        <div>
                            @if($periodId && $editingStudentId)
                                <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $editingStudentId]) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">
                                    📄 Unduh Word
                                </a>
                            @endif
                        </div>
                        <div style="display:flex;gap:8px;">
                            <button type="button" wire:click="closeProfileModal" class="gwu-btn gwu-btn-ghost">Batal</button>
                            <button type="submit" wire:loading.attr="disabled" class="gwu-btn gwu-btn-primary">Simpan Profil</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
