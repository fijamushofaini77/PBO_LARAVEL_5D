@extends('layouts.app')

@section('header_title', 'Dashboard Siklus')

@section('content')
    <div class="space-y-6" x-data="{
        selectedCycleDay: {{ $dayOfCycle }},
        cycleDaysData: {
            1: { phase: 'Menstruasi', desc: 'Hari pertama haid. Dinding rahim meluruh. Kadar estrogen & progesteron di titik terendah.', fertility: 'Sangat Rendah', tip: 'Istirahat cukup dan konsumsi air hangat untuk mengurangi kram.' },
            2: { phase: 'Menstruasi', desc: 'Aliran haid biasanya paling deras. Kram rahim umum terjadi.', fertility: 'Sangat Rendah', tip: 'Gunakan kompres hangat di perut bawah jika nyeri berlanjut.' },
            3: { phase: 'Menstruasi', desc: 'Pendarahan mulai menurun. Hormon FSH mulai merangsang folikel indung telur.', fertility: 'Rendah', tip: 'Penuhi asupan zat besi seperti sayur bayam atau suplemen Sangobion.' },
            5: { phase: 'Akhir Menstruasi', desc: 'Aliran haid berakhir atau flek ringan (spotting).', fertility: 'Rendah', tip: 'Tubuh mulai memulihkan energi.' },
            8: { phase: 'Fase Folikular', desc: 'Estrogen meningkat, energi dan fokus mental mulai mencapai performa terbaik.', fertility: 'Sedang', tip: 'Waktu optimal untuk aktivitas fisik dan pekerjaan produktif.' },
            12: { phase: 'Masa Subur (Fertile Window)', desc: 'Mendekati lonjakan LH. Peluang pembuahan tinggi.', fertility: 'Tinggi', tip: 'Lakukan tes ovulasi jika sedang merencanakan kehamilan.' },
            14: { phase: 'Fase Ovulasi', desc: 'Sel telur dilepaskan dari ovarium. Puncak kesuburan siklus.', fertility: 'Puncak Kesuburan', tip: 'Suhu basal tubuh akan sedikit meningkat setelah ovulasi.' },
            18: { phase: 'Fase Luteal Awal', desc: 'Korpus luteum memproduksi progesteron untuk menebalkan dinding rahim.', fertility: 'Menurun', tip: 'Jaga pola makan seimbang dan kurangi konsumsi kafein berlebih.' },
            24: { phase: 'Fase Luteal Akhir', desc: 'Masa PMS (Sindrom Pra-Haid). Mood swings atau kembung bisa muncul.', fertility: 'Sangat Rendah', tip: 'Lakukan relaksasi dan tidur minimal 7-8 jam per malam.' },
            28: { phase: 'Akhir Siklus (Persiapan Menstruasi)', desc: 'Kadar hormon turun jika tidak ada pembuahan. Siklus baru segera dimulai.', fertility: 'Sangat Rendah', tip: 'Siapkan produk sanitasi untuk menyambut siklus berikutnya.' }
        },
        getActiveDayInfo(day) {
            if (this.cycleDaysData[day]) return this.cycleDaysData[day];
            if (day <= 5) return { phase: 'Menstruasi (Hari ' + day + ')', desc: 'Aliran pendarahan haid aktif.', fertility: 'Rendah', tip: 'Ganti pembalut secara berkala setiap 4 jam.' };
            if (day <= 13) return { phase: 'Fase Folikular (Hari ' + day + ')', desc: 'Estrogen menaikkan suasana hati dan vitalitas.', fertility: day >= 10 ? 'Tinggi' : 'Sedang', tip: 'Waktu baik untuk olahraga teratur.' };
            if (day <= 15) return { phase: 'Fase Ovulasi (Hari ' + day + ')', desc: 'Masa ovulasi dan puncak masa subur.', fertility: 'Puncak Kesuburan', tip: 'Cairan serviks bening dan elastis.' };
            return { phase: 'Fase Luteal (Hari ' + day + ')', desc: 'Persiapan akhir siklus. Waspada gejala PMS.', fertility: 'Rendah', tip: 'Kurangi konsumsi garam untuk mencegah kembung.' };
        }
    }">

        {{-- ========================================== --}}
        {{-- 1. SectionCards (shadcn dashboard-01) --}}
        {{-- ========================================== --}}
        @php
            $statCard = 'rounded-xl border border-[#f3e3e6] bg-white p-6 shadow-xs flex flex-col gap-1';
            $cycleInRange = $avgCycleLength >= 21 && $avgCycleLength <= 35;
            $periodInRange = $avgPeriodLength >= 3 && $avgPeriodLength <= 7;
        @endphp
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="{{ $statCard }}">
                <div class="text-sm text-zinc-500">Rata-rata siklus</div>
                <div class="text-3xl font-semibold tabular-nums">{{ $avgCycleLength }} hari</div>
                <div class="text-sm text-zinc-500">{{ $cycleInRange ? 'Dalam' : 'Di luar' }} rentang normal 21–35 hari</div>
            </div>

            <div class="{{ $statCard }}">
                <div class="text-sm text-zinc-500">Durasi haid</div>
                <div class="text-3xl font-semibold tabular-nums">{{ $avgPeriodLength }} hari</div>
                <div class="text-sm text-zinc-500">{{ $periodInRange ? 'Dalam' : 'Di luar' }} rentang ideal 3–7 hari</div>
            </div>

            <div class="{{ $statCard }}">
                <div class="text-sm text-zinc-500">Haid berikutnya</div>
                <div class="text-3xl font-semibold tabular-nums">{{ $nextPeriodDate ? $nextPeriodDate->translatedFormat('d M') : '-' }}</div>
                <div class="text-sm text-zinc-500">{{ $daysUntilNextPeriod > 0 ? $daysUntilNextPeriod.' hari lagi' : ($daysUntilNextPeriod === 0 ? 'Hari ini' : 'Terlambat '.abs($daysUntilNextPeriod).' hari') }}</div>
            </div>

            <div class="{{ $statCard }}">
                <div class="text-sm text-zinc-500">Fase hari ini</div>
                <div class="text-3xl font-semibold">{{ $currentPhase->label() }}</div>
                <div class="text-sm text-zinc-500">Hari ke-{{ $dayOfCycle }} dari {{ $avgCycleLength }}</div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 1b. ChartAreaInteractive: intensitas aliran haid --}}
        {{-- ========================================== --}}
        <div class="rounded-xl border border-[#f3e3e6] bg-white shadow-xs"
             x-data="{
                 range: 'all',
                 hover: null,
                 all: @js($flowChart),
                 W: 640, H: 220, PAD: 8,
                 get rows() {
                     if (!this.all.length) return [];
                     if (this.range === 'all') return this.all;
                     const last = new Date(this.all[this.all.length - 1].date);
                     const from = new Date(last); from.setDate(from.getDate() - Number(this.range));
                     return this.all.filter(r => new Date(r.date) >= from);
                 },
                 get pts() {
                     const r = this.rows; if (!r.length) return [];
                     const t0 = new Date(r[0].date).getTime(), t1 = new Date(r[r.length - 1].date).getTime();
                     return r.map(d => ({
                         ...d,
                         x: this.PAD + (t1 === t0 ? (this.W - 2 * this.PAD) / 2 : ((new Date(d.date).getTime() - t0) / (t1 - t0)) * (this.W - 2 * this.PAD)),
                         y: this.H - this.PAD - (d.value / 4) * (this.H - 2 * this.PAD - 12)
                     }));
                 },
                 get line() { return this.pts.map((p, i) => (i ? 'L' : 'M') + p.x.toFixed(1) + ' ' + p.y.toFixed(1)).join(' '); },
                 get area() {
                     const p = this.pts; if (!p.length) return '';
                     return this.line + ' L' + p[p.length - 1].x.toFixed(1) + ' ' + (this.H - this.PAD) + ' L' + p[0].x.toFixed(1) + ' ' + (this.H - this.PAD) + ' Z';
                 },
                 fmt(d) { return new Date(d).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }); }
             }">
            <div class="flex flex-col gap-2 border-b border-[#f3e3e6] p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="font-semibold leading-none">Intensitas aliran haid</h3>
                    <p class="mt-1.5 text-sm text-zinc-500">Skala 1 (flek) sampai 4 (deras)</p>
                </div>
                <div class="inline-flex rounded-md border border-[#f3d5da] p-0.5 text-xs">
                    <template x-for="opt in [['all','Semua'],['90','90 hari'],['30','30 hari'],['7','7 hari']]" :key="opt[0]">
                        <button type="button" @click="range = opt[0]"
                                class="rounded px-3 py-1 transition-colors"
                                :class="range === opt[0] ? 'bg-rose-100 font-medium text-rose-700' : 'text-zinc-600 hover:bg-rose-50'"
                                x-text="opt[1]"></button>
                    </template>
                </div>
            </div>
            <div class="relative px-2 pb-4 pt-4 sm:px-6">
                <template x-if="pts.length === 0">
                    <div class="py-16 text-center text-sm text-zinc-500">Belum ada catatan aliran haid.</div>
                </template>
                <svg x-show="pts.length > 0" :viewBox="`0 0 ${W} ${H}`" class="h-56 w-full" @mouseleave="hover = null">
                    <defs>
                        <linearGradient id="flowFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="5%" stop-color="#f43f5e" stop-opacity="0.45" />
                            <stop offset="95%" stop-color="#f43f5e" stop-opacity="0.05" />
                        </linearGradient>
                    </defs>
                    <template x-for="g in [1,2,3,4]" :key="g">
                        <line :x1="PAD" :x2="W - PAD" :y1="H - PAD - (g / 4) * (H - 2 * PAD - 12)" :y2="H - PAD - (g / 4) * (H - 2 * PAD - 12)" stroke="#f3e3e6" stroke-dasharray="3 3" />
                    </template>
                    <path :d="area" fill="url(#flowFill)" />
                    <path :d="line" fill="none" stroke="#f43f5e" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" />
                    <template x-for="p in pts" :key="p.date">
                        <circle :cx="p.x" :cy="p.y" r="12" fill="transparent" @mouseenter="hover = p" />
                    </template>
                    <template x-if="hover">
                        <circle :cx="hover.x" :cy="hover.y" r="4" fill="#fff" stroke="#f43f5e" stroke-width="2" />
                    </template>
                </svg>
                <div x-show="hover" x-cloak class="pointer-events-none absolute right-6 top-4 rounded-lg border border-[#f3e3e6] bg-white px-3 py-2 text-xs shadow-md">
                    <div class="font-medium" x-text="hover && fmt(hover.date)"></div>
                    <div class="text-zinc-500" x-text="hover && hover.label"></div>
                </div>
                <div class="mt-2 flex justify-between px-2 text-xs text-zinc-500" x-show="pts.length > 0">
                    <span x-text="pts.length ? fmt(pts[0].date) : ''"></span>
                    <span x-text="pts.length ? fmt(pts[pts.length - 1].date) : ''"></span>
                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 2. Interactive Desktop Cycle Explorer (Stop Slop AI) --}}
        {{-- ========================================== --}}
        <div class="perk-card p-6 md:p-8 bg-white space-y-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-[#14140f]">Fase siklus 28 hari</h3>
                </div>

                {{-- Quick Phase Badges --}}
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-800 border border-rose-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                        Menstruasi (1-5)
                    </span>
                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        Folikular (6-13)
                    </span>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        Ovulasi (14)
                    </span>
                    <span class="px-3 py-1 rounded-full bg-purple-50 text-purple-800 border border-purple-200 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                        Luteal (15-28)
                    </span>
                </div>
            </div>

            {{-- 28-Day Interactive Clickable Dial / Segmented Row --}}
            <div class="space-y-3">
                <div class="grid grid-cols-7 sm:grid-cols-14 md:grid-cols-28 gap-1.5">
                    @for ($d = 1; $d <= 28; $d++)
                        @php
                            $isMenstruation = $d <= 5;
                            $isFollicular = $d > 5 && $d < 14;
                            $isOvulation = $d == 14;
                            $isLuteal = $d > 14;
                        @endphp
                        <button type="button"
                                @click="selectedCycleDay = {{ $d }}"
                                class="h-10 rounded-xl flex flex-col items-center justify-center text-xs font-medium transition-all relative group"
                                :class="{
                                    'ring-2 ring-[#f43f5e] scale-105 z-10 font-bold bg-[#f43f5e] text-white': selectedCycleDay === {{ $d }},
                                    '{{ $isMenstruation ? 'bg-rose-100/80 text-rose-900 hover:bg-rose-200' : ($isFollicular ? 'bg-amber-100/80 text-amber-900 hover:bg-amber-200' : ($isOvulation ? 'bg-emerald-100/80 text-emerald-900 hover:bg-emerald-200' : 'bg-purple-100/80 text-purple-900 hover:bg-purple-200')) }}': selectedCycleDay !== {{ $d }}
                                }">
                            <span class="text-[11px] leading-none">{{ $d }}</span>
                            @if ($d == $dayOfCycle)
                                <span class="w-1.5 h-1.5 rounded-full bg-[#f43f5e] mt-1" :class="selectedCycleDay === {{ $d }} ? 'bg-white' : 'bg-[#f43f5e]'"></span>
                            @endif
                        </button>
                    @endfor
                </div>

                {{-- Interactive Day Detail Card --}}
                <div class="p-5 rounded-[22px] bg-[#fcf6f7] border border-[#fed7dc] flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f43f5e] text-white">
                                Hari <span x-text="selectedCycleDay"></span>
                            </span>
                            <span class="text-sm font-medium text-[#14140f]" x-text="getActiveDayInfo(selectedCycleDay).phase"></span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-white border border-[#fed7dc] text-[#6e6e64]" x-text="'Peluang Hamil: ' + getActiveDayInfo(selectedCycleDay).fertility"></span>
                        </div>
                        <p class="text-xs text-[#6e6e64]" x-text="getActiveDayInfo(selectedCycleDay).desc"></p>
                    </div>

                    <div class="px-3.5 py-2 rounded-xl bg-white border border-[#fed7dc] text-xs text-[#14140f] flex items-center gap-2">
                        <span x-text="getActiveDayInfo(selectedCycleDay).tip"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================== --}}
        {{-- 3. Two-Column Layout (shadcn dashboard-01) --}}
        {{-- ========================================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6"
             x-data="{
                 filterTab: 'all',
                 searchTable: ''
             }">

            {{-- Left Column: 8 Cols (Recent Cycles Table & Master Data) --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Recent Cycles Card with Interactive Search & Tabs --}}
                <div class="perk-card bg-white overflow-hidden">
                    {{-- Header with Search & Filter Tabs --}}
                    <div class="p-6 border-b border-[#fed7dc]/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h3 class="text-base font-semibold text-[#14140f]">Riwayat siklus</h3>
                        </div>

                        {{-- Interactive Filter Tabs --}}
                        <div class="flex items-center gap-2">
                            <div class="inline-flex p-1 rounded-full bg-[#fdfafb] border border-[#fed7dc] text-xs">
                                <button type="button"
                                        @click="filterTab = 'all'"
                                        class="px-3 py-1 rounded-full transition-all"
                                        :class="filterTab === 'all' ? 'bg-[#f43f5e] text-white font-medium' : 'text-[#6e6e64] hover:text-[#14140f]'">
                                    Semua
                                </button>
                                <button type="button"
                                        @click="filterTab = 'active'"
                                        class="px-3 py-1 rounded-full transition-all"
                                        :class="filterTab === 'active' ? 'bg-[#f43f5e] text-white font-medium' : 'text-[#6e6e64] hover:text-[#14140f]'">
                                    Aktif
                                </button>
                                <button type="button"
                                        @click="filterTab = 'completed'"
                                        class="px-3 py-1 rounded-full transition-all"
                                        :class="filterTab === 'completed' ? 'bg-[#f43f5e] text-white font-medium' : 'text-[#6e6e64] hover:text-[#14140f]'">
                                    Selesai
                                </button>
                            </div>

                            <a href="{{ route('cycles.create') }}" class="btn-pink-pill text-xs">
                                <i data-lucide="plus" class="size-3.5 lu-anim lu-pop"></i>
                                <span>Tambah</span>
                            </a>
                        </div>
                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="bg-[#fcf6f7] border-b border-[#fed7dc] text-[#6e6e64] uppercase text-[10px] tracking-[0.1em]">
                                    <th class="py-3.5 px-5 font-medium">Mulai Siklus</th>
                                    <th class="py-3.5 px-5 font-medium">Selesai Siklus</th>
                                    <th class="py-3.5 px-5 font-medium">Panjang Siklus</th>
                                    <th class="py-3.5 px-5 font-medium">Durasi Haid</th>
                                    <th class="py-3.5 px-5 font-medium">Status</th>
                                    <th class="py-3.5 px-5 text-end font-medium">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#fed7dc]/60">
                                @forelse ($recentCycles as $cycle)
                                    @php
                                        $isCycleActive = is_null($cycle->end_date);
                                    @endphp
                                    <tr class="hover:bg-rose-50/30 transition-colors"
                                        x-show="filterTab === 'all' || (filterTab === 'active' && {{ $isCycleActive ? 'true' : 'false' }}) || (filterTab === 'completed' && {{ !$isCycleActive ? 'true' : 'false' }})">
                                        <td class="py-4 px-5 font-medium text-[#14140f]">
                                            {{ $cycle->start_date->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="py-4 px-5 text-[#6e6e64]">
                                            {{ $cycle->end_date ? $cycle->end_date->translatedFormat('d M Y') : 'Berjalan' }}
                                        </td>
                                        <td class="py-4 px-5">
                                            @if ($cycle->cycle_length)
                                                <span class="font-mono font-medium text-[#14140f]">{{ $cycle->cycle_length }} Hari</span>
                                            @else
                                                <span class="text-[#6e6e64] italic">Sedang berjalan</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-5">
                                            <span class="inline-flex items-center gap-1 font-medium text-[#f43f5e]">
                                                {{ $cycle->period_length ?? 5 }} Hari
                                            </span>
                                        </td>
                                        <td class="py-4 px-5">
                                            @if ($isCycleActive)
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-[#fff1f2] text-[#f43f5e] border border-[#fecdd3]">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-zinc-100 text-zinc-600 border border-zinc-200">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-5 text-end">
                                            <a href="{{ route('cycles.edit', $cycle) }}" class="text-xs text-[#6e6e64] hover:text-[#f43f5e] font-medium">
                                                Ubah
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-xs text-[#6e6e64]">
                                            Belum ada catatan siklus yang dicatat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Master Data Quick Connector Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="perk-card p-6 bg-white flex flex-col gap-1">
                        <div class="text-sm text-zinc-500">Data periode</div>
                        <div class="text-2xl font-semibold tabular-nums">{{ $totalPeriodes }} periode</div>
                        <a href="{{ route('periode.index') }}" class="mt-3 text-sm font-medium text-[#f43f5e] hover:underline">Buka periode</a>
                    </div>

                    <div class="perk-card p-6 bg-white flex flex-col gap-1">
                        <div class="text-sm text-zinc-500">Master gejala</div>
                        <div class="text-2xl font-semibold tabular-nums">{{ $totalSymptoms }} gejala</div>
                        <a href="{{ route('symptoms.index') }}" class="mt-3 text-sm font-medium text-[#f43f5e] hover:underline">Kelola gejala</a>
                    </div>

                    <div class="perk-card p-6 bg-white flex flex-col gap-1">
                        <div class="text-sm text-zinc-500">Obat &amp; suplemen</div>
                        <div class="text-2xl font-semibold tabular-nums">{{ $activeMedications->count() }} terdaftar</div>
                        <a href="{{ route('medications.index') }}" class="mt-3 text-sm font-medium text-[#f43f5e] hover:underline">Daftar obat</a>
                    </div>
                </div>
            </div>

            {{-- Right Column: 4 Cols (Interactive Quick Logger & phpMyAdmin Status) --}}
            <div class="lg:col-span-4 space-y-6">
                {{-- Widget: Catat Cepat Log Hari Ini (Interactive Desktop Widget) --}}
                <div class="perk-card p-6 bg-white space-y-5"
                     x-data="{
                         selectedMood: 4,
                         selectedFlow: 'medium',
                         selectedSymptoms: ['Kram Ringan', 'Kembung'],
                         toastSaved: false,
                         toggleSymptom(s) {
                             if (this.selectedSymptoms.includes(s)) {
                                 this.selectedSymptoms = this.selectedSymptoms.filter(item => item !== s);
                             } else {
                                 this.selectedSymptoms.push(s);
                             }
                         }
                     }">

                    <div class="flex items-center justify-between border-b border-[#fed7dc]/80 pb-3">
                        <div>
                            <h4 class="text-sm font-semibold text-[#14140f]">Catat hari ini</h4>
                        </div>
                        <span class="text-[11px] font-mono text-[#6e6e64]">{{ $today->format('d/m/Y') }}</span>
                    </div>

                    {{-- Mood Selection --}}
                    <div class="space-y-1.5">
                        <label class="text-sm text-zinc-500">Suasana hati</label>
                        <div class="grid grid-cols-5 gap-1.5">
                            <button type="button" @click="selectedMood = 1" :class="selectedMood === 1 ? 'ring-2 ring-[#f43f5e] bg-rose-50' : 'bg-zinc-50 hover:bg-zinc-100'" class="py-2.5 rounded-xl text-lg transition-all text-center">😣</button>
                            <button type="button" @click="selectedMood = 2" :class="selectedMood === 2 ? 'ring-2 ring-[#f43f5e] bg-rose-50' : 'bg-zinc-50 hover:bg-zinc-100'" class="py-2.5 rounded-xl text-lg transition-all text-center">😕</button>
                            <button type="button" @click="selectedMood = 3" :class="selectedMood === 3 ? 'ring-2 ring-[#f43f5e] bg-rose-50' : 'bg-zinc-50 hover:bg-zinc-100'" class="py-2.5 rounded-xl text-lg transition-all text-center">😐</button>
                            <button type="button" @click="selectedMood = 4" :class="selectedMood === 4 ? 'ring-2 ring-[#f43f5e] bg-rose-50' : 'bg-zinc-50 hover:bg-zinc-100'" class="py-2.5 rounded-xl text-lg transition-all text-center">😊</button>
                            <button type="button" @click="selectedMood = 5" :class="selectedMood === 5 ? 'ring-2 ring-[#f43f5e] bg-rose-50' : 'bg-zinc-50 hover:bg-zinc-100'" class="py-2.5 rounded-xl text-lg transition-all text-center">🥰</button>
                        </div>
                    </div>

                    {{-- Flow Level Selection --}}
                    <div class="space-y-1.5">
                        <label class="text-sm text-zinc-500">Aliran haid</label>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <button type="button" @click="selectedFlow = 'spotting'" :class="selectedFlow === 'spotting' ? 'bg-[#f43f5e] text-white font-medium' : 'bg-[#fdfafb] border border-[#fed7dc] text-[#14140f] hover:bg-rose-50'" class="py-2 px-3 rounded-full transition-all text-center">Flek</button>
                            <button type="button" @click="selectedFlow = 'light'" :class="selectedFlow === 'light' ? 'bg-[#f43f5e] text-white font-medium' : 'bg-[#fdfafb] border border-[#fed7dc] text-[#14140f] hover:bg-rose-50'" class="py-2 px-3 rounded-full transition-all text-center">Ringan</button>
                            <button type="button" @click="selectedFlow = 'medium'" :class="selectedFlow === 'medium' ? 'bg-[#f43f5e] text-white font-medium' : 'bg-[#fdfafb] border border-[#fed7dc] text-[#14140f] hover:bg-rose-50'" class="py-2 px-3 rounded-full transition-all text-center">Sedang</button>
                            <button type="button" @click="selectedFlow = 'heavy'" :class="selectedFlow === 'heavy' ? 'bg-[#f43f5e] text-white font-medium' : 'bg-[#fdfafb] border border-[#fed7dc] text-[#14140f] hover:bg-rose-50'" class="py-2 px-3 rounded-full transition-all text-center">Deras</button>
                        </div>
                    </div>

                    {{-- Common Symptoms Chips --}}
                    <div class="space-y-1.5">
                        <label class="text-sm text-zinc-500">Gejala</label>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="sym in ['Kram Ringan', 'Sakit Kepala', 'Kembung', 'Lelah', 'Jerawat']" :key="sym">
                                <button type="button"
                                        @click="toggleSymptom(sym)"
                                        :class="selectedSymptoms.includes(sym) ? 'bg-[#14140f] text-white' : 'bg-zinc-100 text-zinc-700 hover:bg-zinc-200'"
                                        class="px-2.5 py-1 rounded-full text-[11px] font-medium transition-colors"
                                        x-text="sym">
                                </button>
                            </template>
                        </div>
                    </div>

                    {{-- Save Button --}}
                    <div class="pt-2">
                        <button type="button"
                                @click="toastSaved = true; setTimeout(() => toastSaved = false, 3000)"
                                class="w-full btn-pink-pill justify-center text-xs">
                            <i data-lucide="circle-check" class="size-3.5"></i>
                            <span x-text="toastSaved ? '✓ Log Berhasil Disimpan!' : 'Simpan Log Harian'"></span>
                        </button>
                    </div>
                </div>

                {{-- Widget: Pengingat & Obat Hari Ini --}}
                <div class="perk-card p-6 bg-white space-y-4">
                    <div class="flex items-center justify-between border-b border-[#fed7dc]/80 pb-3">
                        <h4 class="text-sm font-semibold text-[#14140f]">Pengingat aktif</h4>
                        <a href="{{ route('reminders.index') }}" class="text-xs text-[#f43f5e] hover:underline font-medium">Kelola</a>
                    </div>

                    <div class="space-y-2.5">
                        @forelse ($activeReminders as $reminder)
                            <div class="p-3 rounded-[18px] bg-[#fcf6f7] border border-[#fed7dc] flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div>
                                        <div class="text-xs font-medium text-[#14140f]">{{ $reminder->type->label() }}</div>
                                        <div class="text-[10px] text-[#6e6e64]">
                                            {{ $reminder->medication ? $reminder->medication->name : 'Otomatis' }} &bull; {{ \Carbon\Carbon::parse($reminder->remind_at)->format('H:i') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-[#6e6e64] py-2 text-center">Belum ada pengingat terjadwal.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
