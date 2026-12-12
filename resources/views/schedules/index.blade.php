@extends(Auth::check() && Auth::user()->role === 'user' ? 'layouts.member' : 'layouts.app')

@section('title', 'Jadwal & Reminder — FemCare')

@section('content')
@php
    $openFormOnLoad = $errors->any() || request('action') === 'tambah';
    $defaultDate = old('schedule_date', now()->toDateString());
    $defaultTime = old('schedule_time', '09:00');
    $defaultType = old('reminder_type', 'consultation');
    $defaultFrequency = old('frequency', 'once');
@endphp

<div class="space-y-6 max-w-6xl mx-auto pb-10" id="scheduleApp">

    {{-- Flash Notifications --}}
    @if(session('success'))
        <div class="flex items-center gap-2.5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="flex items-center gap-2.5 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-xs font-semibold text-sky-800">
            <i data-lucide="info" class="w-4 h-4 text-sky-600 shrink-0"></i>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-700 space-y-1">
            <p class="font-bold flex items-center gap-1.5">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                Mohon periksa isian jadwal berikut:
            </p>
            <ul class="list-disc list-inside pl-1 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ========================================== -->
    <!-- VIEW MODE 1: LIST / KALENDER & JADWAL     -->
    <!-- ========================================== -->
    <div id="viewModeList" class="{{ $openFormOnLoad ? 'hidden' : '' }} space-y-6">
        <!-- Top Back Navigation -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-slate-800 hover:text-[#de5187] font-bold text-lg sm:text-xl transition">
                    <i data-lucide="chevron-left" class="w-6 h-6 text-[#de5187]"></i>
                    <span>Jadwal &amp; Pengingat KB</span>
                </a>
                <p class="text-xs text-slate-500 mt-0.5 pl-8">
                    Kelola jadwal kontrol, suntik ulang, minum pil harian, atau konsultasi dokter &amp; bidan.
                </p>
            </div>

            @if($dueSoonCount > 0)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#fcedf2] px-3.5 py-1.5 text-xs font-bold text-[#b84365]">
                    <i data-lucide="bell-ring" class="w-3.5 h-3.5"></i>
                    {{ $dueSoonCount }} jadwal dalam 7 hari ke depan
                </span>
            @endif
        </div>

        <!-- Tab Switcher -->
        <div class="flex items-center gap-2">
            <button type="button" id="tabBtnJadwal" onclick="switchScheduleTab('jadwal')" class="px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer bg-[#de5187] text-white shadow-xs">
                Kalender &amp; Jadwal
            </button>
            <button type="button" id="tabBtnReminder" onclick="switchScheduleTab('reminder')" class="px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer bg-white text-slate-600 hover:bg-pink-50 border border-slate-200">
                Daftar Pengingat ({{ $upcomingSchedules->count() }})
            </button>
        </div>

        <!-- TAB 1: KALENDER & JADWAL HARI INI -->
        <div id="tabPanelJadwal" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Left: Interactive Calendar Card (7 cols) -->
                <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-pink-100 shadow-sm space-y-5">
                    <!-- Month Navigator -->
                    <div class="flex items-center justify-between pb-2">
                        <h2 id="calendarMonthTitle" class="text-base sm:text-lg font-extrabold text-slate-900">
                            {{ now()->locale('id')->isoFormat('MMMM YYYY') }}
                        </h2>
                        <div class="flex items-center gap-1.5 text-slate-400">
                            <button type="button" onclick="changeCalendarMonth(-1)" aria-label="Bulan sebelumnya" class="p-1.5 rounded-lg hover:bg-rose-50 hover:text-[#de5187] transition cursor-pointer">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                            </button>
                            <button type="button" onclick="jumpToToday()" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-slate-500 hover:bg-rose-50 hover:text-[#de5187] transition cursor-pointer">
                                Hari ini
                            </button>
                            <button type="button" onclick="changeCalendarMonth(1)" aria-label="Bulan berikutnya" class="p-1.5 rounded-lg hover:bg-rose-50 hover:text-[#de5187] transition cursor-pointer">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Calendar Weekdays -->
                    <div class="grid grid-cols-7 text-center text-xs font-semibold text-slate-400">
                        <span>Sen</span>
                        <span>Sel</span>
                        <span>Rab</span>
                        <span>Kam</span>
                        <span>Jum</span>
                        <span>Sab</span>
                        <span>Min</span>
                    </div>

                    <!-- Dynamic Calendar Days Grid -->
                    <div id="calendarDaysGrid" class="grid grid-cols-7 gap-y-2 text-center text-xs font-medium text-slate-700"></div>

                    <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#de5187]"></span>
                            Tanggal memiliki jadwal
                        </span>
                        <span>Klik tanggal untuk melihat atau menambah jadwal</span>
                    </div>

                    <!-- Add Schedule Button below calendar -->
                    <div class="pt-1">
                        <button type="button" onclick="openScheduleForm()" class="w-full py-3 px-4 rounded-full bg-[#de5187] hover:bg-[#c93f74] text-white font-bold text-xs sm:text-sm text-center transition shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Jadwal</span>
                        </button>
                    </div>
                </div>

                <!-- Right: Jadwal pada Tanggal Terpilih (5 cols) -->
                <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-pink-100 shadow-sm space-y-5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 id="selectedDateHeading" class="text-base sm:text-lg font-extrabold text-slate-900">Jadwal Hari Ini</h2>
                            <p id="selectedDateSubheading" class="text-xs text-slate-400 mt-0.5">{{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</p>
                        </div>
                    </div>

                    <div id="selectedDateEventsList" class="space-y-3">
                        @forelse($todaySchedules as $sched)
                            <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-pink-50 text-[#de5187] flex items-center justify-center shrink-0 mt-0.5">
                                        <i data-lucide="calendar" class="w-4 h-4"></i>
                                    </div>
                                    <div class="space-y-0.5">
                                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">{{ $sched->title }}</h3>
                                        <p class="text-xs text-slate-500">{{ $sched->schedule_time ? substr((string) $sched->schedule_time, 0, 5) : '09:00' }} WIB</p>
                                        @if($sched->kbMethod)
                                            <p class="text-[11px] font-semibold text-[#de5187]">{{ $sched->kbMethod->name }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-6 text-center space-y-2">
                                <p class="text-xs font-bold text-slate-700">Belum ada jadwal di tanggal ini</p>
                                <p class="text-[11px] text-slate-400">Klik tombol di bawah untuk membuat jadwal baru pada tanggal yang dipilih.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Add Schedule Button -->
                    <div class="pt-1">
                        <button type="button" onclick="openScheduleForm(selectedDateStr)" class="w-full py-3 px-4 rounded-full bg-[#de5187] hover:bg-[#c93f74] text-white font-bold text-xs sm:text-sm text-center transition shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                            <span>Tambah Jadwal</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reminder Aktif Section Card (Always visible on Tab 1 & Tab 2) -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-1">
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Reminder Aktif</h3>
                    <p class="text-xs text-slate-400">Jadwal mendatang yang perlu kamu perhatikan</p>
                </div>
                <button type="button" onclick="openScheduleForm()" class="inline-flex items-center gap-1.5 rounded-full bg-[#fcedf2] px-3.5 py-1.5 text-xs font-bold text-[#b84365] hover:bg-rose-100 transition cursor-pointer">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                    Tambah Pengingat
                </button>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($upcomingSchedules as $schedule)
                    @php
                        $typeIcon = match($schedule->reminder_type) {
                            'pill' => 'pill',
                            'injection' => 'syringe',
                            'consultation' => 'stethoscope',
                            default => 'calendar',
                        };
                        $freqLabel = match($schedule->frequency) {
                            'daily' => 'Setiap hari',
                            'weekly' => 'Setiap minggu',
                            'monthly' => 'Setiap bulan',
                            'quarterly' => 'Setiap 3 bulan',
                            'yearly' => 'Setiap tahun',
                            default => 'Sekali saja',
                        };
                    @endphp
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[#fafbfc] px-2 rounded-xl transition">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-rose-50 text-[#de5187] flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="{{ $typeIcon }}" class="w-4 h-4"></i>
                            </div>
                            <div class="space-y-0.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs sm:text-sm font-bold text-slate-800">{{ $schedule->title }}</span>
                                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">{{ $freqLabel }}</span>
                                    @if($schedule->kbMethod)
                                        <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-[#b84365]">{{ $schedule->kbMethod->name }}</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500">
                                    {{ $schedule->schedule_date->locale('id')->isoFormat('dddd, D MMM Y') }}
                                    • {{ $schedule->schedule_time ? substr((string) $schedule->schedule_time, 0, 5) : '09:00' }} WIB
                                </p>
                                @if($schedule->notes)
                                    <p class="text-[11px] text-slate-400">{{ $schedule->notes }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0 pl-12 sm:pl-0">
                            <form action="{{ route('schedules.toggle', $schedule->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-[11px] font-bold text-emerald-700 hover:bg-emerald-100 transition cursor-pointer">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                    Selesai
                                </button>
                            </form>

                            <form action="{{ route('schedules.snooze', $schedule->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="days" value="3">
                                <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                                    <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                    Tunda 3 Hari
                                </button>
                            </form>

                            <form action="{{ route('schedules.destroy', $schedule->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal pengingat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition cursor-pointer" title="Hapus Jadwal">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center space-y-2">
                        <p class="text-xs font-bold text-slate-700">Belum ada pengingat aktif</p>
                        <p class="text-[11px] text-slate-400">Tambahkan jadwal kontrol, suntik KB, atau minum pil supaya tidak terlewat.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Completed Schedules (if any) -->
        @if($completedSchedules->isNotEmpty())
            <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Riwayat Pengingat Selesai</h3>
                <div class="divide-y divide-slate-100">
                    @foreach($completedSchedules as $done)
                        <div class="py-3 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <p class="font-semibold text-slate-500 line-through">{{ $done->title }}</p>
                                <p class="text-[11px] text-slate-400">{{ $done->schedule_date->locale('id')->isoFormat('D MMM Y') }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <form action="{{ route('schedules.toggle', $done->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-lg border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                        Aktifkan Lagi
                                    </button>
                                </form>
                                <form action="{{ route('schedules.destroy', $done->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg p-1 text-slate-400 hover:text-rose-600 cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- ========================================== -->
    <!-- VIEW MODE 2: TAMBAH JADWAL & REMINDER     -->
    <!-- ========================================== -->
    <div id="viewModeForm" class="{{ $openFormOnLoad ? '' : 'hidden' }} space-y-6">
        <!-- Header & Subtitle -->
        <div class="space-y-1">
            <button type="button" onclick="closeScheduleForm()" class="inline-flex items-center gap-2 text-slate-800 hover:text-[#de5187] font-bold text-lg sm:text-xl transition cursor-pointer">
                <i data-lucide="chevron-left" class="w-6 h-6 text-[#de5187]"></i>
                <span>Tambah Jadwal &amp; Pengingat</span>
            </button>
            <p class="text-xs sm:text-sm text-slate-500 pl-8">
                Atur pengingat sesuai jadwal dari dokter, bidan, atau kebutuhanmu sendiri.
            </p>
        </div>

        <!-- 2 Columns Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left: Form Detail Jadwal (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-5">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Detail jadwal</h2>

                <form action="{{ route('schedules.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="reminder_type" id="inputReminderType" value="{{ $defaultType }}">

                    <!-- Jenis Jadwal Segmented Buttons -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-slate-700">Jenis jadwal</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                            @foreach([
                                ['key' => 'consultation', 'label' => 'Konsultasi'],
                                ['key' => 'control', 'label' => 'Kontrol KB'],
                                ['key' => 'injection', 'label' => 'Suntik KB'],
                                ['key' => 'pill', 'label' => 'Minum Pil'],
                            ] as $typeOpt)
                                <button
                                    type="button"
                                    data-reminder-type="{{ $typeOpt['key'] }}"
                                    data-type-label="{{ $typeOpt['label'] }}"
                                    onclick="selectReminderType(this)"
                                    class="type-btn py-2.5 px-3 rounded-full font-bold text-xs transition cursor-pointer {{ $defaultType === $typeOpt['key'] ? 'bg-[#de5187] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-pink-50' }}"
                                >
                                    {{ $typeOpt['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Nama Jadwal -->
                    <div class="space-y-1.5">
                        <label for="inputTitle" class="text-xs font-semibold text-slate-700">Nama jadwal <span class="text-rose-500">*</span></label>
                        <input
                            type="text"
                            name="title"
                            id="inputTitle"
                            required
                            value="{{ old('title', '') }}"
                            placeholder="Contoh: Suntik KB 3 Bulan / Kontrol IUD / Konsultasi Bidan"
                            oninput="updateSchedulePreview()"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#de5187] focus:ring-1 focus:ring-[#de5187]"
                        >
                    </div>

                    <!-- Metode KB Terkait (Opsional) -->
                    <div class="space-y-1.5">
                        <label for="inputMethodId" class="text-xs font-semibold text-slate-700">Metode KB terkait (opsional)</label>
                        <select name="kb_method_id" id="inputMethodId" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#de5187] bg-white">
                            <option value="">-- Pilih metode KB (opsional) --</option>
                            @foreach($methods as $method)
                                <option value="{{ $method->id }}" @selected(old('kb_method_id') == $method->id)>{{ $method->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal & Waktu (2 cols) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="inputDate" class="text-xs font-semibold text-slate-700">Tanggal <span class="text-rose-500">*</span></label>
                            <input
                                type="date"
                                name="schedule_date"
                                id="inputDate"
                                required
                                min="{{ now()->toDateString() }}"
                                value="{{ $defaultDate }}"
                                oninput="updateSchedulePreview()"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#de5187]"
                            >
                        </div>
                        <div class="space-y-1.5">
                            <label for="inputTime" class="text-xs font-semibold text-slate-700">Jam Pengingat</label>
                            <input
                                type="time"
                                name="schedule_time"
                                id="inputTime"
                                value="{{ $defaultTime }}"
                                oninput="updateSchedulePreview()"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#de5187]"
                            >
                        </div>
                    </div>

                    <!-- Ulangi -->
                    <div class="space-y-1">
                        <label for="inputFrequency" class="text-xs font-semibold text-slate-700">Ulangi</label>
                        <select name="frequency" id="inputFrequency" onchange="updateSchedulePreview()" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#de5187] bg-white">
                            <option value="once" @selected($defaultFrequency === 'once')>Tidak berulang (Sekali saja)</option>
                            <option value="daily" @selected($defaultFrequency === 'daily')>Setiap hari</option>
                            <option value="weekly" @selected($defaultFrequency === 'weekly')>Setiap minggu</option>
                            <option value="monthly" @selected($defaultFrequency === 'monthly')>Setiap bulan</option>
                            <option value="quarterly" @selected($defaultFrequency === 'quarterly')>Setiap 3 bulan (12 minggu)</option>
                        </select>
                        <p class="text-[11px] text-slate-400">Sesuaikan pengulangan misalnya setiap hari untuk pil atau setiap 3 bulan untuk suntik KB.</p>
                    </div>

                    <!-- Catatan (opsional) -->
                    <div class="space-y-1.5">
                        <label for="inputNotes" class="text-xs font-semibold text-slate-700">Catatan (opsional)</label>
                        <textarea
                            name="notes"
                            id="inputNotes"
                            rows="3"
                            placeholder="Misal: Bawa kartu kontrol KB ke Puskesmas / Klinik Bidan Ratna"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs sm:text-sm focus:outline-none focus:border-[#de5187] resize-none"
                        >{{ old('notes') }}</textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-3 pt-4">
                        <button type="button" onclick="closeScheduleForm()" class="flex-1 py-3 px-4 rounded-full border border-slate-300 hover:border-slate-400 text-slate-700 font-bold text-xs sm:text-sm text-center transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-3 px-4 rounded-full bg-[#de5187] hover:bg-[#c93f74] text-white font-bold text-xs sm:text-sm text-center transition shadow-xs cursor-pointer">
                            Simpan Jadwal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Pratinjau & Informasi Reminder (5 cols) -->
            <div class="lg:col-span-5 space-y-5">
                <!-- Pratinjau Reminder Card -->
                <div class="bg-[#fafbfc] rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-4">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Pratinjau jadwal</h3>

                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="space-y-0.5">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Jenis</span>
                            <p id="previewType" class="font-bold text-slate-800">Konsultasi</p>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Nama Jadwal</span>
                            <p id="previewTitle" class="font-bold text-slate-800">-</p>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Tanggal &amp; Jam</span>
                            <p id="previewDateTime" class="font-bold text-slate-800">{{ $defaultDate }} • {{ $defaultTime }} WIB</p>
                        </div>

                        <div class="space-y-0.5">
                            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wide">Pengulangan</span>
                            <p id="previewFrequency" class="font-bold text-slate-800">Tidak berulang (Sekali saja)</p>
                        </div>

                        <p class="text-[11px] text-slate-400 pt-1 leading-relaxed">
                            Tekan tombol <strong>Simpan Jadwal</strong> agar pengingat tercatat di kalender dan daftar aktifmu.
                        </p>
                    </div>

                    <!-- Pink Alert Box -->
                    <div class="p-3.5 rounded-2xl bg-[#fdedf3] border border-[#f9ccd9] text-xs text-slate-700 flex items-start gap-2.5 leading-relaxed">
                        <i data-lucide="info" class="w-4 h-4 text-[#de5187] shrink-0 mt-0.5"></i>
                        <p>
                            Pastikan tanggal dan jam sudah benar agar kamu tidak terlambat minum pil atau suntik ulang KB.
                        </p>
                    </div>
                </div>

                <!-- Tentang Reminder KB Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-pink-100 shadow-sm space-y-3">
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900">Tentang pengingat KB</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Jika membuat pengingat minum pil atau suntik ulang, gunakan tanggal kembali yang tertera di kartu KB dari dokter atau bidan agar perlindungan tetap optimal.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const calendarEvents = @json($calendarEvents);
    const todayStr = "{{ now()->toDateString() }}";
    let currentCalYear = {{ (int) now()->format('Y') }};
    let currentCalMonth = {{ (int) now()->format('n') }} - 1; // 0-indexed (0 = Jan)
    let selectedDateStr = todayStr;

    const monthNamesId = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const dayNamesId = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    function openScheduleForm(prefillDate) {
        const listEl = document.getElementById('viewModeList');
        const formEl = document.getElementById('viewModeForm');
        if (listEl) listEl.classList.add('hidden');
        if (formEl) formEl.classList.remove('hidden');

        const dateInput = document.getElementById('inputDate');
        if (dateInput && prefillDate && prefillDate >= todayStr) {
            dateInput.value = prefillDate;
        }
        updateSchedulePreview();
        window.scrollTo({ top: 0, behavior: 'smooth' });
        if (window.lucide) lucide.createIcons();
    }

    function closeScheduleForm() {
        const listEl = document.getElementById('viewModeList');
        const formEl = document.getElementById('viewModeForm');
        if (formEl) formEl.classList.add('hidden');
        if (listEl) listEl.classList.remove('hidden');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        if (window.lucide) lucide.createIcons();
    }

    function switchScheduleTab(tab) {
        const btnJadwal = document.getElementById('tabBtnJadwal');
        const btnReminder = document.getElementById('tabBtnReminder');
        const panelJadwal = document.getElementById('tabPanelJadwal');

        if (tab === 'jadwal') {
            panelJadwal?.classList.remove('hidden');
            btnJadwal.className = 'px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer bg-[#de5187] text-white shadow-xs';
            btnReminder.className = 'px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer bg-white text-slate-600 hover:bg-pink-50 border border-slate-200';
        } else {
            panelJadwal?.classList.add('hidden');
            btnReminder.className = 'px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer bg-[#de5187] text-white shadow-xs';
            btnJadwal.className = 'px-5 py-2 rounded-full font-bold text-xs transition cursor-pointer bg-white text-slate-600 hover:bg-pink-50 border border-slate-200';
        }
    }

    function selectReminderType(btn) {
        document.getElementById('inputReminderType').value = btn.dataset.reminderType;
        document.getElementById('previewType').textContent = btn.dataset.typeLabel;

        document.querySelectorAll('.type-btn').forEach((el) => {
            if (el === btn) {
                el.className = 'type-btn py-2.5 px-3 rounded-full font-bold text-xs transition cursor-pointer bg-[#de5187] text-white shadow-xs';
            } else {
                el.className = 'type-btn py-2.5 px-3 rounded-full font-bold text-xs transition cursor-pointer bg-white text-slate-600 border border-slate-200 hover:bg-pink-50';
            }
        });

        const titleInput = document.getElementById('inputTitle');
        if (titleInput && titleInput.value.trim() === '') {
            titleInput.placeholder = `Contoh: ${btn.dataset.typeLabel} KB`;
        }
    }

    function updateSchedulePreview() {
        const title = document.getElementById('inputTitle')?.value.trim() || '-';
        const dateVal = document.getElementById('inputDate')?.value || '-';
        const timeVal = document.getElementById('inputTime')?.value || '09:00';
        const freqEl = document.getElementById('inputFrequency');
        const freqText = freqEl ? freqEl.options[freqEl.selectedIndex].text : '-';

        const pTitle = document.getElementById('previewTitle');
        const pDateTime = document.getElementById('previewDateTime');
        const pFreq = document.getElementById('previewFrequency');

        if (pTitle) pTitle.textContent = title;
        if (pDateTime) pDateTime.textContent = `${dateVal} • ${timeVal} WIB`;
        if (pFreq) pFreq.textContent = freqText;
    }

    function pad2(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function changeCalendarMonth(delta) {
        currentCalMonth += delta;
        if (currentCalMonth < 0) {
            currentCalMonth = 11;
            currentCalYear--;
        } else if (currentCalMonth > 11) {
            currentCalMonth = 0;
            currentCalYear++;
        }
        renderCalendar();
    }

    function jumpToToday() {
        const now = new Date();
        currentCalYear = now.getFullYear();
        currentCalMonth = now.getMonth();
        selectCalendarDate(todayStr);
    }

    function selectCalendarDate(dateStr) {
        selectedDateStr = dateStr;
        renderCalendar();
        renderSelectedDateEvents();
    }

    function renderSelectedDateEvents() {
        const headingEl = document.getElementById('selectedDateHeading');
        const subEl = document.getElementById('selectedDateSubheading');
        const listEl = document.getElementById('selectedDateEventsList');
        if (!listEl) return;

        const [y, m, d] = selectedDateStr.split('-').map(Number);
        const dateObj = new Date(y, m - 1, d);
        const dayName = dayNamesId[dateObj.getDay()];
        const monthName = monthNamesId[m - 1];

        if (headingEl) {
            headingEl.textContent = selectedDateStr === todayStr ? 'Jadwal Hari Ini' : `Jadwal ${d} ${monthName}`;
        }
        if (subEl) {
            subEl.textContent = `${dayName}, ${d} ${monthName} ${y}`;
        }

        const matched = calendarEvents.filter((ev) => ev.date === selectedDateStr);
        if (matched.length === 0) {
            listEl.innerHTML = `
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 p-6 text-center space-y-2">
                    <p class="text-xs font-bold text-slate-700">Belum ada jadwal di tanggal ini</p>
                    <p class="text-[11px] text-slate-400">Klik tombol Tambah Jadwal untuk membuat pengingat baru.</p>
                </div>
            `;
            return;
        }

        listEl.innerHTML = matched.map((ev) => `
            <div class="p-4 rounded-2xl border border-slate-100 bg-[#fafbfc] flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-pink-50 text-[#de5187] flex items-center justify-center shrink-0 mt-0.5">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
                <div class="space-y-0.5 min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 truncate">${escapeHtml(ev.title)}</h3>
                    <p class="text-xs text-slate-500">${escapeHtml(ev.time)} WIB</p>
                    ${ev.method_name ? `<p class="text-[11px] font-semibold text-[#de5187]">${escapeHtml(ev.method_name)}</p>` : ''}
                </div>
            </div>
        `).join('');

        if (window.lucide) lucide.createIcons();
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderCalendar() {
        const titleEl = document.getElementById('calendarMonthTitle');
        const gridEl = document.getElementById('calendarDaysGrid');
        if (!titleEl || !gridEl) return;

        titleEl.textContent = `${monthNamesId[currentCalMonth]} ${currentCalYear}`;

        const firstDay = new Date(currentCalYear, currentCalMonth, 1);
        const daysInMonth = new Date(currentCalYear, currentCalMonth + 1, 0).getDate();
        const prevMonthDays = new Date(currentCalYear, currentCalMonth, 0).getDate();

        // Monday = 0 .. Sunday = 6
        const startOffset = (firstDay.getDay() + 6) % 7;
        const cells = [];

        // Previous month trailing days
        for (let i = startOffset - 1; i >= 0; i--) {
            cells.push(`<span class="py-1.5 text-slate-300 select-none">${prevMonthDays - i}</span>`);
        }

        // Current month days
        for (let day = 1; day <= daysInMonth; day++) {
            const dateStr = `${currentCalYear}-${pad2(currentCalMonth + 1)}-${pad2(day)}`;
            const isSelected = dateStr === selectedDateStr;
            const isToday = dateStr === todayStr;
            const hasEvent = calendarEvents.some((ev) => ev.date === dateStr);

            let btnClass = 'relative mx-auto w-8 h-8 rounded-full flex items-center justify-center transition cursor-pointer ';
            if (isSelected) {
                btnClass += 'bg-[#de5187] text-white font-bold shadow-xs';
            } else if (isToday) {
                btnClass += 'bg-rose-50 text-[#de5187] font-bold ring-1 ring-[#de5187]/40';
            } else {
                btnClass += 'text-slate-700 hover:bg-rose-50 hover:text-[#de5187]';
            }

            const dotHtml = hasEvent
                ? `<span class="absolute bottom-0.5 w-1 h-1 rounded-full ${isSelected ? 'bg-white' : 'bg-[#de5187]'}"></span>`
                : '';

            cells.push(`
                <div class="flex items-center justify-center">
                    <button type="button" onclick="selectCalendarDate('${dateStr}')" class="${btnClass}">
                        <span>${day}</span>
                        ${dotHtml}
                    </button>
                </div>
            `);
        }

        // Trailing days of next month to complete 7-col grid
        const totalCells = startOffset + daysInMonth;
        const remainder = totalCells % 7;
        if (remainder !== 0) {
            for (let d = 1; d <= 7 - remainder; d++) {
                cells.push(`<span class="py-1.5 text-slate-300 select-none">${d}</span>`);
            }
        }

        gridEl.innerHTML = cells.join('');
    }

    document.addEventListener('DOMContentLoaded', function () {
        renderCalendar();
        renderSelectedDateEvents();
        updateSchedulePreview();
        if (window.lucide) lucide.createIcons();
    });
</script>
@endsection
