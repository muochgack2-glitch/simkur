<div class="gwu-page">
    @include('guru-wali._ui-styles')

    <!-- Hero Banner -->
    <div class="gwu-hero">
        <div>
            <div class="gwu-hero-kicker">Monitoring &amp; Evaluasi · SIMKUR</div>
            <h1>Monev Guru Wali</h1>
            <p>Pantau keterlaksanaan pertemuan bulanan, profil awal, kehadiran, dan tindak lanjut seluruh guru wali.</p>
        </div>
        @if($periodId)
            <div class="gwu-hero-actions">
                <a href="{{ route('guru-wali.monev.export', $periodId) }}" class="gwu-btn gwu-btn-white">
                    📥 Export Excel Monev
                </a>
            </div>
        @endif
    </div>

    <!-- Sub-nav Pills -->
    <nav class="gwu-subnav">
        <a href="{{ route('guru-wali.administration') }}">📂 Pusat Administrasi</a>
        <a href="{{ route('guru-wali.students') }}">👥 Binaan Saya</a>
        <a href="{{ route('guru-wali.journals') }}">📝 Jurnal Pertemuan</a>
        <a href="{{ route('guru-wali.progress') }}">📊 Perkembangan &amp; Tindak Lanjut</a>
        <a href="{{ route('guru-wali.monev') }}" class="is-active">🗂️ Monev</a>
    </nav>

    <!-- Filters -->
    <div class="gwu-toolbar">
        <select wire:model.live="periodId" class="gwu-control" style="max-width:320px;">
            @foreach($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @endforeach
        </select>

        <div style="display:flex;align-items:center;gap:8px;">
            <label style="font-size:13px;font-weight:600;color:#475569;white-space:nowrap;">Bulan Evaluasi:</label>
            <input type="month" wire:model.live="monthPeriod" class="gwu-control">
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="gwu-stats">
        <div class="gwu-stat">
            <div class="gwu-stat-label">Guru Wali</div>
            <div class="gwu-stat-val">{{ $summary['total_teachers'] }}</div>
        </div>
        <div class="gwu-stat gwu-stat-blue">
            <div class="gwu-stat-label">Total Binaan</div>
            <div class="gwu-stat-val">{{ $summary['total_students'] }}</div>
        </div>
        <div class="gwu-stat gwu-stat-green">
            <div class="gwu-stat-label">Pertemuan Bulan Ini</div>
            <div class="gwu-stat-val">{{ $summary['month_done'] }} <span class="gwu-stat-sub">/ {{ $summary['total_teachers'] }}</span></div>
        </div>
        <div class="gwu-stat gwu-stat-amber">
            <div class="gwu-stat-label">Kasus Dipantau</div>
            <div class="gwu-stat-val">{{ $summary['active_cases'] }}</div>
        </div>
    </div>

    @if($rows->isEmpty())
        <div class="gwu-empty">
            <div class="gwu-empty-icon">🗂️</div>
            <p class="gwu-empty-title">Belum ada data penetapan guru wali pada periode ini</p>
            <p class="gwu-empty-sub">Jalankan penetapan guru wali terlebih dahulu dari menu Hasil &amp; Penetapan.</p>
        </div>
    @else
        <!-- Mobile Cards -->
        <div class="gwu-cards">
            @foreach($rows as $row)
                @php
                    $profPct = $row['student_count'] > 0 ? round(($row['profiles_done'] / $row['student_count']) * 100) : 0;
                @endphp
                <div class="gwu-mcard">
                    <div class="gwu-mcard-top">
                        <div>
                            <div class="gwu-mcard-title">{{ $row['teacher_name'] }}</div>
                            <div class="gwu-mcard-sub">{{ $row['student_count'] }} siswa binaan · Kehadiran {{ $row['attendance_rate'] }}%</div>
                        </div>
                        @if($row['month_journals'] > 0)
                            <span class="gwu-badge gwu-badge-green">Bulan ini {{ $row['month_journals'] }}x</span>
                        @else
                            <span class="gwu-badge gwu-badge-yellow">Belum</span>
                        @endif
                    </div>

                    <div style="margin-top:10px;">
                        <div style="display:flex;justify-content:space-between;font-size:12px;color:#475569;">
                            <span>Profil Awal</span>
                            <strong>{{ $row['profiles_done'] }} / {{ $row['student_count'] }}</strong>
                        </div>
                        <div class="gwu-progress">
                            <div class="gwu-progress-bar {{ $profPct >= 100 ? 'is-done' : '' }}" style="width:{{ $profPct }}%;"></div>
                        </div>
                    </div>

                    <div class="gwu-mcard-meta">
                        <span>Perdana: <strong>{{ $row['has_perdana'] ? 'Sudah' : 'Belum' }}</strong></span>
                        <span>Total Jurnal: <strong>{{ $row['total_journals'] }}</strong></span>
                        <span>Kasus Aktif: <strong>{{ $row['active_cases'] }}</strong></span>
                    </div>

                    <div class="gwu-mcard-actions">
                        <button wire:click="openTeacherDetail({{ $row['teacher_id'] }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Detail Lengkap</button>
                        <a href="{{ route('guru-wali.report.print', ['periodId' => $periodId, 'teacherId' => $row['teacher_id']]) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">🖨️ Laporan</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Desktop Table -->
        <div class="gwu-panel gwu-table-wrap">
            <table class="gwu-table">
                <thead>
                    <tr>
                        <th>Nama Guru Wali</th>
                        <th class="c">Binaan</th>
                        <th class="c">Profil Awal</th>
                        <th class="c">Perdana</th>
                        <th class="c">Bulan Ini</th>
                        <th class="c">Total Jurnal</th>
                        <th class="c">Kehadiran</th>
                        <th class="c">Kasus Aktif</th>
                        <th class="c">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rows as $row)
                        @php
                            $profPct = $row['student_count'] > 0 ? round(($row['profiles_done'] / $row['student_count']) * 100) : 0;
                        @endphp
                        <tr>
                            <td style="font-weight:700;color:#0f172a;">{{ $row['teacher_name'] }}</td>
                            <td class="c">{{ $row['student_count'] }}</td>
                            <td class="c" style="min-width:110px;">
                                <div style="font-size:12px;font-weight:600;color:#334155;">{{ $row['profiles_done'] }} / {{ $row['student_count'] }}</div>
                                <div class="gwu-progress">
                                    <div class="gwu-progress-bar {{ $profPct >= 100 ? 'is-done' : '' }}" style="width:{{ $profPct }}%;"></div>
                                </div>
                            </td>
                            <td class="c">
                                @if($row['has_perdana'])
                                    <span class="gwu-badge gwu-badge-green">Sudah</span>
                                @else
                                    <span class="gwu-badge gwu-badge-red">Belum</span>
                                @endif
                            </td>
                            <td class="c">
                                @if($row['month_journals'] > 0)
                                    <span class="gwu-badge gwu-badge-green">{{ $row['month_journals'] }}x</span>
                                @else
                                    <span class="gwu-badge gwu-badge-yellow">Belum</span>
                                @endif
                            </td>
                            <td class="c" style="font-weight:700;">{{ $row['total_journals'] }}</td>
                            <td class="c">{{ $row['attendance_rate'] }}%</td>
                            <td class="c">
                                <span style="font-weight:700;color:{{ $row['active_cases'] > 0 ? '#d97706' : '#64748b' }};">{{ $row['active_cases'] }}</span>
                            </td>
                            <td class="c" style="white-space:nowrap;">
                                <div style="display:inline-flex;gap:6px;">
                                    <button wire:click="openTeacherDetail({{ $row['teacher_id'] }})" class="gwu-btn gwu-btn-sm gwu-btn-soft-blue">Detail</button>
                                    <a href="{{ route('guru-wali.report.print', ['periodId' => $periodId, 'teacherId' => $row['teacher_id']]) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">Laporan</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Full Detail Modal -->
    @if($showDetailModal && $detailTeacher)
        <div class="gwu-backdrop">
            <div class="gwu-modal gwu-modal-lg">
                <div class="gwu-modal-head">
                    <div>
                        <h3>Detail Pendampingan: {{ $detailTeacher->name }}</h3>
                        <p>Akses baca lengkap untuk Waka Kurikulum / Admin / Kepala Sekolah</p>
                    </div>
                    <button type="button" wire:click="closeTeacherDetail" class="gwu-close" aria-label="Tutup">&times;</button>
                </div>

                <div style="padding:10px 20px 0;border-bottom:1px solid #e2e8f0;background:#f8fafc;display:flex;gap:6px;overflow-x:auto;">
                    @foreach([
                        ['journals', 'Jurnal (' . $detailJournals->count() . ')'],
                        ['profiles', 'Profil Awal (' . $detailProfiles->count() . ')'],
                        ['development', '5 Aspek (' . $detailDev->count() . ')'],
                        ['consultations', 'Konsultasi (' . $detailConsults->count() . ')'],
                    ] as [$key, $label])
                        <button wire:click="$set('detailTab', '{{ $key }}')"
                                style="border:0;border-bottom:2px solid {{ $detailTab === $key ? '#2563eb' : 'transparent' }};background:transparent;padding:10px 12px;font-size:13px;font-weight:700;color:{{ $detailTab === $key ? '#1d4ed8' : '#64748b' }};cursor:pointer;white-space:nowrap;">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="gwu-modal-body">
                    @if($detailTab === 'journals')
                        @forelse($detailJournals as $j)
                            <div class="gwu-detail-box">
                                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;margin-bottom:8px;">
                                    <div>
                                        <div style="font-size:14.5px;font-weight:700;color:#0f172a;">{{ $j->topic }}</div>
                                        <div style="font-size:12px;color:#64748b;">{{ $j->meeting_date->format('d M Y') }} · {{ $j->meeting_type_label }} ({{ $j->meeting_mode_label }})</div>
                                    </div>
                                    <div style="display:flex;gap:6px;">
                                        <a href="{{ route('guru-wali.journals.print', $j->id) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">🖨️ A4</a>
                                        <a href="{{ route('guru-wali.journals.word', $j->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">📄 Word</a>
                                    </div>
                                </div>
                                <p style="margin:0;font-size:13.5px;color:#334155;white-space:pre-line;">{{ $j->summary }}</p>
                                @if($j->follow_up)
                                    <div style="margin-top:8px;font-size:12.5px;color:#1e3a8a;background:#eff6ff;padding:8px 10px;border-radius:8px;">
                                        <strong>Tindak lanjut:</strong> {{ $j->follow_up }}
                                    </div>
                                @endif
                                @if($j->attachment_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($j->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green" style="margin-top:8px;">
                                        📎 Lihat Lampiran / Scan
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="gwu-empty"><p class="gwu-empty-title">Belum ada jurnal pertemuan.</p></div>
                        @endforelse
                    @elseif($detailTab === 'profiles')
                        @forelse($detailProfiles as $pf)
                            <div class="gwu-detail-box">
                                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
                                    <div style="font-size:14.5px;font-weight:700;color:#0f172a;">
                                        {{ $pf->student?->name }} <span style="font-size:12px;font-weight:500;color:#64748b;">({{ $pf->student?->schoolClass?->name ?? '-' }})</span>
                                    </div>
                                    <div style="display:flex;gap:6px;">
                                        @if($pf->attachment_path)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pf->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Scan</a>
                                        @endif
                                        <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $pf->student_id]) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">📄 Word</a>
                                    </div>
                                </div>
                                <div class="gwu-form-grid-2" style="font-size:12.5px;color:#334155;">
                                    <div><strong>Kondisi Awal:</strong> {{ $pf->kondisi_awal ?? '-' }}</div>
                                    <div><strong>Minat &amp; Bakat:</strong> {{ $pf->minat_bakat ?? '-' }}</div>
                                    <div><strong>Harapan:</strong> {{ $pf->harapan ?? '-' }}</div>
                                    <div><strong>Catatan Penting:</strong> {{ $pf->catatan_penting ?? '-' }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="gwu-empty"><p class="gwu-empty-title">Belum ada profil awal diisi.</p></div>
                        @endforelse
                    @elseif($detailTab === 'development')
                        @forelse($detailDev as $d)
                            <div class="gwu-detail-box" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                                <div>
                                    <span style="font-weight:700;color:#0f172a;font-size:13.5px;">{{ $d->student?->name }}</span>
                                    <span style="font-size:12px;color:#64748b;margin-left:6px;">{{ $d->record_date->format('d M Y') }}</span>
                                </div>
                                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;">
                                    <span class="gwu-score gwu-score-{{ $d->aspek_akademik }}">Aka: {{ $d->aspek_akademik }}</span>
                                    <span class="gwu-score gwu-score-{{ $d->aspek_kedisiplinan }}">Dis: {{ $d->aspek_kedisiplinan }}</span>
                                    <span class="gwu-score gwu-score-{{ $d->aspek_sosial }}">Sos: {{ $d->aspek_sosial }}</span>
                                    <span class="gwu-score gwu-score-{{ $d->aspek_pribadi }}">Pri: {{ $d->aspek_pribadi }}</span>
                                    <span class="gwu-score gwu-score-{{ $d->aspek_pengembangan }}">PD: {{ $d->aspek_pengembangan }}</span>
                                    <span class="gwu-badge gwu-badge-blue">Rata {{ $d->average_score }}</span>
                                    @if($d->attachment_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($d->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Scan</a>
                                    @endif
                                    <a href="{{ route('guru-wali.development.word', $d->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">Word</a>
                                </div>
                            </div>
                        @empty
                            <div class="gwu-empty"><p class="gwu-empty-title">Belum ada pemantauan 5 aspek.</p></div>
                        @endforelse
                    @else
                        @forelse($detailConsults as $c)
                            @php
                                $statusBadge = match ($c->status) {
                                    'rujukan_bk' => 'gwu-badge-purple',
                                    'koordinasi_ortu' => 'gwu-badge-orange',
                                    'selesai' => 'gwu-badge-green',
                                    default => 'gwu-badge-yellow',
                                };
                            @endphp
                            <div class="gwu-detail-box">
                                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px;">
                                    <div>
                                        <span style="font-weight:700;color:#0f172a;font-size:14px;">{{ $c->student?->name }}</span>
                                        <span style="font-size:12px;color:#64748b;margin-left:6px;">{{ $c->consultation_date->format('d M Y') }} · {{ $c->category_label }}</span>
                                    </div>
                                    <span class="gwu-badge {{ $statusBadge }}">{{ $c->status_label }}</span>
                                </div>
                                <p style="margin:0;font-size:13px;color:#334155;">{{ $c->issue_summary }}</p>
                                @if($c->action_taken)
                                    <p style="margin:5px 0 0;font-size:12.5px;color:#475569;"><strong>Tindak lanjut:</strong> {{ $c->action_taken }}</p>
                                @endif
                                @if($c->coordination_with)
                                    <p style="margin:3px 0 0;font-size:12px;color:#1d4ed8;font-weight:600;">Koordinasi: {{ $c->coordination_with }}</p>
                                @endif
                                <div style="margin-top:8px;display:flex;gap:6px;">
                                    @if($c->attachment_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($c->attachment_path) }}" target="_blank" class="gwu-btn gwu-btn-sm gwu-btn-soft-green">📎 Lihat Scan</a>
                                    @endif
                                    <a href="{{ route('guru-wali.consultations.word', $c->id) }}" class="gwu-btn gwu-btn-sm gwu-btn-soft-indigo">📄 Word</a>
                                </div>
                            </div>
                        @empty
                            <div class="gwu-empty"><p class="gwu-empty-title">Belum ada catatan konsultasi.</p></div>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
