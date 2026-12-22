<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Monitoring &amp; Evaluasi (Monev) Guru Wali</h1>
            <p class="text-sm text-gray-600 mt-1">Pantau keterlaksanaan pertemuan bulanan, kelengkapan profil awal, kehadiran, dan tindak lanjut.</p>
        </div>
        @if($periodId)
            <a href="{{ route('guru-wali.monev.export', $periodId) }}"
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
                📥 Export Excel Monev
            </a>
        @endif
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6 flex flex-col sm:flex-row gap-3">
        <select wire:model.live="periodId" class="px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white">
            @foreach($periods as $p)
                <option value="{{ $p->id }}">{{ $p->name }}{{ $p->is_active ? ' (Aktif)' : '' }}</option>
            @endforeach
        </select>

        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-600">Bulan Evaluasi:</label>
            <input type="month" wire:model.live="monthPeriod" class="px-3 py-2 text-sm border border-gray-300 rounded-lg">
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Guru Wali</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $summary['total_teachers'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Binaan</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $summary['total_students'] }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Sudah Pertemuan Bulan Ini</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $summary['month_done'] }} <span class="text-sm font-normal text-gray-500">/ {{ $summary['total_teachers'] }}</span></p>
        </div>
        <div class="bg-white rounded-lg shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500 uppercase">Kasus Sedang Dipantau</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $summary['active_cases'] }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Guru Wali</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Binaan</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Profil Awal</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Perdana</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Bulan Ini</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Jurnal</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kehadiran</th>
                        <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kasus Aktif</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($rows as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $row['teacher_name'] }}</td>
                            <td class="px-3 py-3 text-center">{{ $row['student_count'] }}</td>
                            <td class="px-3 py-3 text-center">{{ $row['profiles_done'] }} / {{ $row['student_count'] }}</td>
                            <td class="px-3 py-3 text-center">
                                @if($row['has_perdana'])
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Sudah</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Belum</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center">
                                @if($row['month_journals'] > 0)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">{{ $row['month_journals'] }}x</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Belum</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-center font-semibold">{{ $row['total_journals'] }}</td>
                            <td class="px-3 py-3 text-center">{{ $row['attendance_rate'] }}%</td>
                            <td class="px-3 py-3 text-center">
                                <span class="font-semibold {{ $row['active_cases'] > 0 ? 'text-amber-600' : 'text-gray-500' }}">{{ $row['active_cases'] }}</span>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap text-xs font-medium">
                                <button wire:click="openTeacherDetail({{ $row['teacher_id'] }})" class="px-2.5 py-1.5 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 mr-1">
                                    Detail
                                </button>
                                <a href="{{ route('guru-wali.report.print', ['periodId' => $periodId, 'teacherId' => $row['teacher_id']]) }}" target="_blank"
                                   class="px-2.5 py-1.5 rounded bg-emerald-50 text-emerald-700 hover:bg-emerald-100">
                                    Laporan
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                Belum ada data penetapan guru wali pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Full Detail Modal -->
    @if($showDetailModal && $detailTeacher)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-black/50 flex items-start justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-5xl my-6 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Detail Pendampingan: {{ $detailTeacher->name }}</h3>
                        <p class="text-xs text-gray-500">Akses baca lengkap untuk Waka Kurikulum / Admin / Kepala Sekolah</p>
                    </div>
                    <button wire:click="closeTeacherDetail" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>

                <div class="border-b border-gray-200 px-6 flex gap-4 overflow-x-auto text-sm">
                    @foreach([
                        ['journals', 'Jurnal (' . $detailJournals->count() . ')'],
                        ['profiles', 'Profil Awal (' . $detailProfiles->count() . ')'],
                        ['development', '5 Aspek (' . $detailDev->count() . ')'],
                        ['consultations', 'Konsultasi (' . $detailConsults->count() . ')'],
                    ] as [$key, $label])
                        <button wire:click="$set('detailTab', '{{ $key }}')"
                                class="py-3 border-b-2 font-medium whitespace-nowrap {{ $detailTab === $key ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="p-6 max-h-[65vh] overflow-y-auto space-y-4">
                    @if($detailTab === 'journals')
                        @forelse($detailJournals as $j)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $j->topic }}</div>
                                        <div class="text-xs text-gray-500">{{ $j->meeting_date->format('d M Y') }} · {{ $j->meeting_type_label }} ({{ $j->meeting_mode_label }})</div>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('guru-wali.journals.print', $j->id) }}" target="_blank"
                                           class="px-3 py-1 rounded bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100">
                                            🖨️ A4
                                        </a>
                                        <a href="{{ route('guru-wali.journals.word', $j->id) }}"
                                           class="px-3 py-1 rounded bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">
                                            📄 Word
                                        </a>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $j->summary }}</p>
                                @if($j->follow_up)
                                    <p class="text-xs text-blue-800 mt-2 bg-blue-50 p-2 rounded"><strong>Tindak lanjut:</strong> {{ $j->follow_up }}</p>
                                @endif
                                @if($j->attachment_path)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($j->attachment_path) }}" target="_blank" class="inline-block mt-2 text-xs text-blue-600 hover:underline">📎 Lihat Lampiran</a>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-6">Belum ada jurnal pertemuan.</p>
                        @endforelse
                    @elseif($detailTab === 'profiles')
                        @forelse($detailProfiles as $pf)
                            <div class="border border-gray-200 rounded-lg p-4 text-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div class="font-bold text-gray-900">{{ $pf->student?->name }} <span class="text-xs font-normal text-gray-500">({{ $pf->student?->schoolClass?->name ?? '-' }})</span></div>
                                    <div class="flex items-center gap-2 text-xs">
                                        @if($pf->attachment_path)
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($pf->attachment_path) }}" target="_blank" class="text-emerald-600 hover:underline font-medium">📎 Lihat Scan</a>
                                        @endif
                                        <a href="{{ route('guru-wali.profiles.word', ['periodId' => $periodId, 'studentId' => $pf->student_id]) }}" class="text-indigo-600 hover:underline font-medium">📄 Word</a>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs text-gray-700">
                                    <div><strong>Kondisi Awal:</strong> {{ $pf->kondisi_awal ?? '-' }}</div>
                                    <div><strong>Minat &amp; Bakat:</strong> {{ $pf->minat_bakat ?? '-' }}</div>
                                    <div><strong>Harapan:</strong> {{ $pf->harapan ?? '-' }}</div>
                                    <div><strong>Catatan Penting:</strong> {{ $pf->catatan_penting ?? '-' }}</div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-6">Belum ada profil awal diisi.</p>
                        @endforelse
                    @elseif($detailTab === 'development')
                        @forelse($detailDev as $d)
                            <div class="border border-gray-200 rounded-lg p-3 text-xs flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="font-bold text-gray-900">{{ $d->student?->name }}</span>
                                    <span class="text-gray-500 ml-1">({{ $d->record_date->format('d M Y') }})</span>
                                </div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-gray-100">Aka: <strong>{{ $d->aspek_akademik }}</strong></span>
                                    <span class="px-2 py-0.5 rounded bg-gray-100">Dis: <strong>{{ $d->aspek_kedisiplinan }}</strong></span>
                                    <span class="px-2 py-0.5 rounded bg-gray-100">Sos: <strong>{{ $d->aspek_sosial }}</strong></span>
                                    <span class="px-2 py-0.5 rounded bg-gray-100">Pri: <strong>{{ $d->aspek_pribadi }}</strong></span>
                                    <span class="px-2 py-0.5 rounded bg-gray-100">PD: <strong>{{ $d->aspek_pengembangan }}</strong></span>
                                    <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800">Rata: <strong>{{ $d->average_score }}</strong></span>
                                    @if($d->attachment_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($d->attachment_path) }}" target="_blank" class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 hover:underline">📎 Scan</a>
                                    @endif
                                    <a href="{{ route('guru-wali.development.word', $d->id) }}" class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 hover:underline">Word</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-6">Belum ada pemantauan 5 aspek.</p>
                        @endforelse
                    @else
                        @forelse($detailConsults as $c)
                            <div class="border border-gray-200 rounded-lg p-4 text-sm">
                                <div class="flex items-center justify-between mb-1">
                                    <div>
                                        <span class="font-bold text-gray-900">{{ $c->student?->name }}</span>
                                        <span class="text-xs text-gray-500 ml-1">· {{ $c->consultation_date->format('d M Y') }} · {{ $c->category_label }}</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $c->status_color_class }}">{{ $c->status_label }}</span>
                                </div>
                                <p class="text-xs text-gray-700">{{ $c->issue_summary }}</p>
                                @if($c->action_taken)
                                    <p class="text-xs text-gray-600 mt-1"><strong>Tindak lanjut:</strong> {{ $c->action_taken }}</p>
                                @endif
                                @if($c->coordination_with)
                                    <p class="text-xs text-blue-700 mt-0.5">Koordinasi: {{ $c->coordination_with }}</p>
                                @endif
                                <div class="mt-2 flex items-center gap-3 text-xs">
                                    @if($c->attachment_path)
                                        <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($c->attachment_path) }}" target="_blank" class="text-emerald-600 hover:underline font-medium">📎 Lihat Scan</a>
                                    @endif
                                    <a href="{{ route('guru-wali.consultations.word', $c->id) }}" class="text-indigo-600 hover:underline font-medium">📄 Word</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-6">Belum ada catatan konsultasi.</p>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>
    @endif

</div>
