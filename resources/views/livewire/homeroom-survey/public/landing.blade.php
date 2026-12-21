<div class="gwl-wrap">
    <style>
        .gwl-wrap {
            max-width: 480px;
            margin: 0 auto;
            padding: 0 16px;
        }
        .gwl-card {
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid #e2e8f0;
            box-shadow:
                0 18px 40px -16px rgba(15, 23, 42, 0.14),
                0 4px 12px -4px rgba(15, 23, 42, 0.06);
            overflow: hidden;
            margin-bottom: 16px;
        }
        .gwl-hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 55%, #0f766e 100%);
            color: #fff;
            padding: 26px 22px 24px;
            text-align: center;
            position: relative;
        }
        .gwl-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.22);
            color: #e0f2fe;
            font-size: 11.5px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .gwl-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #4ade80;
            box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.28);
            display: inline-block;
        }
        .gwl-hero h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }
        .gwl-hero p {
            margin: 8px auto 0;
            font-size: 13.5px;
            line-height: 1.5;
            color: #dbeafe;
            max-width: 360px;
        }
        .gwl-body {
            padding: 20px 18px 22px;
        }
        .gwl-period {
            background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 100%);
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }
        .gwl-period-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .gwl-period-title {
            font-size: 13px;
            font-weight: 700;
            color: #1e3a8a;
            line-height: 1.3;
        }
        .gwl-period-meta {
            font-size: 12px;
            color: #475569;
            margin-top: 2px;
            line-height: 1.35;
        }
        .gwl-alert {
            border-radius: 12px;
            padding: 11px 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 13px;
            line-height: 1.4;
        }
        .gwl-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .gwl-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .gwl-field {
            margin-bottom: 16px;
        }
        .gwl-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .gwl-req { color: #ef4444; }
        .gwl-input, .gwl-select {
            width: 100%;
            box-sizing: border-box;
            font-size: 16px; /* Prevents auto-zoom on iOS */
            line-height: 1.4;
            padding: 12px 14px;
            color: #0f172a;
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
            font-family: inherit;
        }
        .gwl-input:focus, .gwl-select:focus {
            background: #fff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }
        .gwl-select:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            border-color: #e2e8f0;
            cursor: not-allowed;
        }
        .gwl-has-error {
            border-color: #ef4444 !important;
            background: #fff5f5;
        }
        .gwl-error {
            margin: 5px 0 0;
            font-size: 12px;
            font-weight: 500;
            color: #dc2626;
        }
        .gwl-loading-hint {
            margin-top: 6px;
            font-size: 12px;
            color: #2563eb;
            font-weight: 500;
        }
        .gwl-submit {
            width: 100%;
            border: 0;
            cursor: pointer;
            margin-top: 4px;
            padding: 13.5px 18px;
            border-radius: 13px;
            background: linear-gradient(90deg, #2563eb 0%, #1d4ed8 55%, #0f766e 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 8px 18px -6px rgba(29, 78, 216, 0.5);
            transition: transform 0.12s ease, opacity 0.15s ease, box-shadow 0.15s ease;
        }
        .gwl-submit:hover {
            box-shadow: 0 10px 22px -6px rgba(29, 78, 216, 0.6);
            transform: translateY(-1px);
        }
        .gwl-submit:active { transform: translateY(0); }
        .gwl-submit:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }
        .gwl-privacy {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 12px;
            color: #64748b;
            text-align: center;
        }
        .gwl-empty {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 24px 18px;
            text-align: center;
        }
        .gwl-empty h3 {
            margin: 8px 0 6px;
            font-size: 16px;
            font-weight: 700;
            color: #78350f;
        }
        .gwl-empty p {
            margin: 0;
            font-size: 13px;
            color: #92400e;
        }
        .gwl-help {
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 16px 18px;
            box-shadow: 0 2px 10px -4px rgba(15, 23, 42, 0.06);
        }
        .gwl-help-title {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 10px;
        }
        .gwl-help-list {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .gwl-help-list li {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 12.5px;
            line-height: 1.45;
            color: #475569;
        }
        .gwl-step-dot {
            width: 20px;
            height: 20px;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .gwl-info-cta {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 12.5px;
            color: #334155;
        }
        .gwl-info-cta a {
            color: #1d4ed8;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }
        .gwl-info-cta a:hover { text-decoration: underline; }
        @keyframes gwl-spin {
            to { transform: rotate(360deg); }
        }
        .gwl-spin { animation: gwl-spin 0.9s linear infinite; }

        @media (min-width: 640px) {
            .gwl-hero { padding: 30px 28px 26px; }
            .gwl-hero h2 { font-size: 26px; }
            .gwl-body { padding: 24px 26px 26px; }
            .gwl-help { padding: 18px 22px; }
        }
    </style>

    <!-- Main Card -->
    <div class="gwl-card">
        <!-- Hero Banner -->
        <div class="gwl-hero">
            @if($activePeriod)
                <div class="gwl-hero-badge">
                    <span class="gwl-dot"></span>
                    <span>Survey Sedang Dibuka</span>
                </div>
            @else
                <div class="gwl-hero-badge">
                    <span>Survey Tidak Aktif</span>
                </div>
            @endif
            <h2>Selamat Datang</h2>
            <p>Pilih kelas dan nama Anda untuk mulai memilih Guru Wali yang paling nyaman mendampingi Anda di sekolah.</p>
        </div>

        <div class="gwl-body">
            @if($activePeriod)
                <!-- Period Info -->
                <div class="gwl-period">
                    <div class="gwl-period-icon">
                        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="gwl-period-title">{{ $activePeriod->name }}</div>
                        <div class="gwl-period-meta">
                            @if($activePeriod->academicYear)
                                Tahun Ajaran {{ $activePeriod->academicYear->name }}<br>
                            @endif
                            {{ \Carbon\Carbon::parse($activePeriod->start_date)->format('d M Y') }} –
                            {{ \Carbon\Carbon::parse($activePeriod->end_date)->format('d M Y') }}
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                @if (session()->has('success'))
                    <div class="gwl-alert gwl-alert-success">
                        <svg width="18" height="18" style="flex-shrink:0;margin-top:1px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="gwl-alert gwl-alert-error">
                        <svg width="18" height="18" style="flex-shrink:0;margin-top:1px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <!-- Validation Form -->
                <form wire:submit.prevent="submit">
                    <!-- Class Select -->
                    <div class="gwl-field">
                        <label for="class_id" class="gwl-label">
                            1. Pilih Kelas <span class="gwl-req">*</span>
                        </label>
                        <select
                            id="class_id"
                            wire:model.live="class_id"
                            class="gwl-select @error('class_id') gwl-has-error @enderror"
                        >
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <p class="gwl-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Student Select -->
                    <div class="gwl-field">
                        <label for="student_id" class="gwl-label">
                            2. Pilih Nama Anda <span class="gwl-req">*</span>
                        </label>
                        <select
                            id="student_id"
                            wire:model="student_id"
                            class="gwl-select @error('student_id') gwl-has-error @enderror"
                            @disabled(!$class_id)
                        >
                            <option value="">{{ $class_id ? '-- Pilih Nama Siswa --' : '-- Pilih kelas terlebih dahulu --' }}</option>
                            @foreach($students as $student)
                                @php $alreadySubmitted = in_array($student->id, $submittedIds); @endphp
                                <option value="{{ $student->id }}" @disabled($alreadySubmitted)>
                                    {{ $student->name }}{{ $alreadySubmitted ? ' (Sudah mengisi)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="gwl-error">{{ $message }}</p>
                        @enderror
                        <div wire:loading wire:target="class_id" class="gwl-loading-hint">
                            Memuat daftar siswa...
                        </div>
                    </div>

                    <!-- Access PIN Input (shown only if period has PIN) -->
                    @if(filled($activePeriod->access_pin))
                        <div class="gwl-field">
                            <label for="access_pin" class="gwl-label">
                                3. PIN Akses <span class="gwl-req">*</span>
                            </label>
                            <input
                                type="text"
                                id="access_pin"
                                wire:model="access_pin"
                                autocomplete="off"
                                inputmode="text"
                                class="gwl-input @error('access_pin') gwl-has-error @enderror"
                                placeholder="Masukkan PIN dari guru / admin"
                            >
                            @error('access_pin')
                                <p class="gwl-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="gwl-submit"
                        wire:loading.attr="disabled"
                    >
                        <span wire:loading.remove wire:target="submit">Lanjutkan ke Survey</span>
                        <span wire:loading wire:target="submit">Memvalidasi...</span>
                        <svg wire:loading.remove wire:target="submit" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                        <svg wire:loading wire:target="submit" class="gwl-spin" width="18" height="18" fill="none" viewBox="0 0 24 24">
                            <circle style="opacity:0.3;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path style="opacity:0.9;" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>

                    <div class="gwl-privacy">
                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                        <span>Pilihan Anda bersifat rahasia dan tidak ditampilkan ke siswa lain.</span>
                    </div>
                </form>

            @else
                <!-- No Active Period -->
                <div class="gwl-empty">
                    <svg width="42" height="42" style="margin:0 auto;color:#d97706;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3>Tidak Ada Survey Aktif</h3>
                    <p>Saat ini tidak ada periode survey yang sedang berjalan. Silakan hubungi admin sekolah untuk informasi lebih lanjut.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Compact Help Card -->
    <div class="gwl-help">
        <h3 class="gwl-help-title">
            <svg width="16" height="16" style="color:#2563eb;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Petunjuk Singkat
        </h3>
        <ul class="gwl-help-list">
            <li>
                <span class="gwl-step-dot">1</span>
                <span>Pilih <strong>kelas</strong> Anda, lalu pilih <strong>nama lengkap</strong> sesuai daftar.</span>
            </li>
            @if($activePeriod && filled($activePeriod->access_pin))
                <li>
                    <span class="gwl-step-dot">2</span>
                    <span>Masukkan <strong>PIN akses</strong> yang diberikan oleh guru atau admin.</span>
                </li>
            @endif
            <li>
                <span class="gwl-step-dot">{{ ($activePeriod && filled($activePeriod->access_pin)) ? '3' : '2' }}</span>
                <span>Setiap siswa hanya dapat mengisi <strong>1 kali</strong> per periode. Jika nama belum muncul, hubungi admin sekolah.</span>
            </li>
        </ul>
        <div class="gwl-info-cta">
            <span>Belum tahu apa peran Guru Wali?</span>
            <a href="{{ route('public.guru-wali.info') }}">Baca selengkapnya &rarr;</a>
        </div>
    </div>

</div>
