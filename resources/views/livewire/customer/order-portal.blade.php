<div x-data="{ sidebarOpen: window.innerWidth >= 1024 }" class="min-h-screen flex flex-col bg-[#f5f7fa]">

    <!-- TOP HEADER (SHOPEE STYLE) -->
    <header class="bg-gradient-to-r from-sky-700 via-sky-600 to-blue-600 text-white sticky top-0 z-40 shadow-md">
        <!-- Mini Utility Strip -->
        <div class="bg-sky-900/40 border-b border-white/10 px-4 py-1 text-[11px] hidden sm:block">
            <div class="max-w-[1440px] mx-auto flex items-center justify-between">
                <div class="flex items-center gap-3 text-sky-100">
                    <span><i class="fa-solid fa-building-shield mr-1"></i>Portal Resmi PT. Intan Selaras Pertiwi</span>
                    <span class="opacity-40">|</span>
                    <span class="flex items-center gap-1">
                        <i class="fa-solid fa-location-dot text-amber-300"></i>
                        <select wire:model.live="branch" class="bg-transparent font-bold text-white focus:outline-none cursor-pointer">
                            <option class="text-slate-900" value="Kota Tangerang">Cabang: Kota Tangerang (Pusat)</option>
                            <option class="text-slate-900" value="DKI Jakarta">Cabang: DKI Jakarta</option>
                            <option class="text-slate-900" value="Bekasi & Cikarang">Cabang: Bekasi & Cikarang</option>
                            <option class="text-slate-900" value="Depok & Bogor">Cabang: Depok & Bogor</option>
                        </select>
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="/admin" class="px-2.5 py-0.5 rounded bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-extrabold text-[10px] transition">
                        <i class="fa-solid fa-gauge-high mr-1"></i>Back-Office ERP ({{ $totalOrdersCount }})
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Header Row -->
        <div class="max-w-[1440px] mx-auto px-4 py-3 flex items-center justify-between gap-3 sm:gap-5">
            <!-- Sidebar Toggle + Logo -->
            <div class="flex items-center gap-2.5 shrink-0">
                <button @click="sidebarOpen = !sidebarOpen" class="w-9 h-9 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center text-white transition" title="Buka/Tutup Sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div wire:click="$set('activeTab', 'order')" class="flex items-center gap-2.5 cursor-pointer">
                    <div class="w-12 h-9 bg-white rounded-xl p-1 flex items-center justify-center shadow-xs shrink-0">
                        <img src="{{ asset('images/isp.jpg') }}" alt="ISP" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';" class="max-h-7 w-auto object-contain">
                        <svg style="display:none;" viewBox="0 0 220 150" class="w-10 h-7">
                            <ellipse cx="110" cy="75" rx="100" ry="66" fill="#0284c7"/>
                            <text x="110" y="96" text-anchor="middle" fill="#ffffff" font-family="Arial, sans-serif" font-weight="900" font-style="italic" font-size="64">iSP</text>
                        </svg>
                    </div>
                    <div class="hidden md:block leading-tight">
                        <div class="font-extrabold text-sm tracking-tight">ISP ORDER</div>
                        <div class="text-[10px] text-sky-100 font-medium">Facility & Pest Control</div>
                    </div>
                </div>
            </div>

            <!-- Big Search Bar -->
            <div class="flex-1 max-w-2xl">
                <div class="relative flex items-center bg-white rounded-xl p-1 shadow-xs">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari layanan basmi rayap, fogging, deep cleaning, security..."
                        class="w-full pl-3.5 pr-12 py-1.5 text-xs sm:text-sm text-slate-800 bg-transparent focus:outline-none">
                    <span class="bg-sky-600 text-white px-4 py-1.5 rounded-lg text-xs font-bold shrink-0">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                </div>
            </div>

            <!-- Right Actions -->
            <div class="flex items-center gap-2 shrink-0">
                <button wire:click="$set('showCartModal', true)" class="relative w-10 h-10 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center transition">
                    <i class="fa-solid fa-cart-shopping text-base"></i>
                    <span class="absolute -top-1 -right-1 bg-amber-400 text-slate-950 text-[10px] font-extrabold w-5 h-5 rounded-full flex items-center justify-center shadow">
                        {{ count($cart) }}
                    </span>
                </button>
                <button wire:click="$set('activeTab', 'track')" class="hidden sm:flex items-center gap-1.5 px-3 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold transition">
                    <i class="fa-solid fa-receipt"></i>
                    <span class="hidden lg:inline">Pesanan Saya</span>
                </button>
            </div>
        </div>
    </header>

    <!-- FLASH NOTIFICATION -->
    @if($flashMessage)
        <div class="max-w-[1440px] w-full mx-auto px-4 pt-3">
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-bold flex items-center justify-between">
                <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i>{{ $flashMessage }}</span>
                <button wire:click="$set('flashMessage', null)" class="text-emerald-600 hover:text-emerald-900"><i class="fa-solid fa-xmark"></i></button>
            </div>
        </div>
    @endif

    <!-- BODY LAYOUT: SIDEBAR + MAIN -->
    <div class="flex-1 max-w-[1440px] w-full mx-auto flex items-start relative">

        <!-- BACKDROP MOBILE -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" style="display: none;"
            class="fixed inset-0 bg-slate-950/60 z-40 lg:hidden"></div>

        <!-- LEFT COLLAPSIBLE SIDEBAR -->
        <aside x-show="sidebarOpen" x-transition style="display: none;"
            class="fixed lg:sticky top-0 lg:top-[92px] left-0 z-50 lg:z-auto h-full lg:h-auto lg:min-h-[calc(100vh-92px)] w-64 bg-white border-r border-slate-200/80 p-4 shrink-0 space-y-5 overflow-y-auto shadow-2xl lg:shadow-none">
            <!-- Tombol Tutup Khusus HP -->
            <div class="flex items-center justify-between lg:hidden pb-2 border-b border-slate-100">
                <span class="font-extrabold text-xs text-sky-700">MENU & FILTER ISP</span>
                <button @click="sidebarOpen = false" class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modul Menu -->
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 px-2 mb-2">Menu Modul</div>
                <nav class="space-y-1 text-xs font-semibold">
                    <button wire:click="$set('activeTab', 'order')" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ $activeTab === 'order' ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-store w-4 text-center"></i> Katalog & Hitung m²
                    </button>
                    <button wire:click="$set('activeTab', 'survey')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $activeTab === 'survey' ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-magnifying-glass-location w-4 text-center text-amber-500"></i>Booking Survei</span>
                        <span class="bg-amber-100 text-amber-700 text-[9px] font-extrabold px-1.5 py-0.5 rounded">GRATIS</span>
                    </button>
                    <button wire:click="$set('activeTab', 'track')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $activeTab === 'track' ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span class="flex items-center gap-2.5"><i class="fa-solid fa-truck-fast w-4 text-center text-sky-500"></i>Lacak Status Order</span>
                        <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $totalOrdersCount }}</span>
                    </button>
                    <button wire:click="$set('activeTab', 'info')" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ $activeTab === 'info' ? 'bg-sky-50 text-sky-700 font-extrabold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <i class="fa-solid fa-book-open w-4 text-center text-emerald-500"></i> Panduan Hama & Jasa
                    </button>
                </nav>
            </div>

            <hr class="border-slate-100">

            <!-- Category Filter -->
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 px-2 mb-2 flex items-center justify-between">
                    <span><i class="fa-solid fa-filter mr-1"></i>Kategori Layanan</span>
                    <button wire:click="resetFilters" class="text-sky-600 hover:underline capitalize font-bold">Reset</button>
                </div>
                <div class="space-y-1 text-xs">
                    @foreach(['ALL' => 'Semua Layanan', 'Pest Control' => 'Pest Control', 'Termite Control' => 'Anti Rayap', 'Cleaning Service' => 'Cleaning Service', 'Facility & Manpower' => 'Security & Labour'] as $key => $label)
                        <button wire:click="setCategory('{{ $key }}')" class="w-full text-left px-3 py-2 rounded-lg transition {{ $category === $key ? 'bg-slate-900 text-white font-bold' : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700 font-medium' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Quick Filter -->
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 px-2 mb-2">Filter Cepat</div>
                <div class="space-y-2 px-2 text-xs text-slate-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.live="onlyM2" class="rounded accent-sky-600">
                        <span>Hitung per Meter (m²)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model.live="onlyWarranty" class="rounded accent-sky-600">
                        <span>Bergaransi / Bersertifikat</span>
                    </label>
                </div>
            </div>
        </aside>

        <!-- MAIN WORKSPACE -->
        <main class="flex-1 p-4 sm:p-5 pb-24 min-w-0 space-y-5">

            <!-- TAB 1: KATALOG -->
            @if($activeTab === 'order')
                <div class="space-y-4">
                    <!-- Banner Row -->
                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-3.5">
                        <div class="xl:col-span-8 bg-gradient-to-r from-sky-700 via-blue-600 to-indigo-600 rounded-2xl p-5 text-white flex flex-wrap items-center justify-between gap-4 shadow-sm">
                            <div>
                                <span class="bg-amber-400 text-slate-950 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full uppercase">Order Instan Online</span>
                                <h1 class="text-lg sm:text-xl font-extrabold mt-1.5">Hitung Biaya Layanan Per m² & Cetak Quotation</h1>
                                <p class="text-xs text-sky-100 mt-0.5">Estimasi langsung keluar, transparan, dan otomatis masuk jadwal teknisi ISP.</p>
                            </div>
                            @if($services->first())
                                <button wire:click="openCalcModal({{ $services->first()->id }})" class="bg-white text-sky-800 hover:bg-sky-50 font-extrabold text-xs px-4 py-2.5 rounded-xl shadow transition shrink-0">
                                    <i class="fa-solid fa-calculator mr-1.5"></i>Buka Kalkulator Cepat
                                </button>
                            @endif
                        </div>

                        <div wire:click="$set('activeTab', 'survey')" class="xl:col-span-4 bg-white border border-amber-300 rounded-2xl p-4 flex items-center justify-between gap-3 cursor-pointer hover:bg-amber-50/50 transition shadow-xs">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-lg shrink-0">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </div>
                                <div>
                                    <div class="font-extrabold text-xs sm:text-sm text-slate-900">Ragu Jenis Hama / Luas?</div>
                                    <div class="text-[11px] text-slate-500">Survei & deteksi sarang oleh ahli.</div>
                                </div>
                            </div>
                            <span class="bg-amber-500 text-white text-[11px] font-extrabold px-3 py-2 rounded-xl shrink-0">Inspeksi Gratis</span>
                        </div>
                    </div>

                    <!-- Voucher Strip -->
                    <div class="bg-white rounded-xl border border-sky-200 px-4 py-2.5 flex flex-wrap items-center justify-between gap-3 shadow-xs">
                        <div class="flex items-center gap-3">
                            <span class="bg-sky-100 text-sky-700 font-extrabold text-xs px-2.5 py-1 rounded-lg border border-dashed border-sky-400">
                                <i class="fa-solid fa-ticket mr-1"></i>VOUCHER ISP10
                            </span>
                            <span class="text-xs text-slate-700 font-semibold">Diskon <strong>10%</strong> khusus pemesanan online per m² hari ini!</span>
                        </div>
                        <button wire:click="claimVoucher" class="px-4 py-1.5 rounded-lg text-xs font-extrabold transition {{ $voucherClaimed ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-600 hover:bg-sky-700 text-white' }}">
                            {{ $voucherClaimed ? 'Voucher Diklaim ✓' : 'Klaim Voucher' }}
                        </button>
                    </div>

                    <!-- Sort Bar -->
                    <div class="flex flex-wrap items-center justify-between gap-2 bg-white px-4 py-2.5 rounded-xl border border-slate-200/80 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="text-slate-500 font-semibold">Urutkan:</span>
                            <button wire:click="$set('sortBy', 'popular')" class="px-3 py-1 rounded-lg font-bold {{ $sortBy === 'popular' ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-600' }}">Terlaris</button>
                            <button wire:click="$set('sortBy', 'price_asc')" class="px-3 py-1 rounded-lg font-bold {{ $sortBy === 'price_asc' ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-600' }}">Tarif Terendah</button>
                            <button wire:click="$set('sortBy', 'rating')" class="px-3 py-1 rounded-lg font-bold {{ $sortBy === 'rating' ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-600' }}">Rating Tertinggi</button>
                        </div>
                        <div class="text-slate-500 font-semibold">Menampilkan {{ $services->count() }} layanan</div>
                    </div>

                    <!-- Product Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        @foreach($services as $s)
                            <div wire:click="openCalcModal({{ $s->id }})" class="bg-white rounded-2xl border border-slate-200/90 hover:border-sky-500 hover:-translate-y-0.5 shadow-xs hover:shadow-md transition cursor-pointer overflow-hidden flex flex-col justify-between group">
                                <div>
                                    <div class="h-24 bg-gradient-to-br {{ $s->gradient }} p-3.5 relative flex items-center justify-center text-white">
                                        <i class="fa-solid {{ $s->icon }} text-4xl opacity-90 group-hover:scale-110 transition"></i>
                                        @if($s->badge)
                                            <span class="absolute top-2.5 left-2.5 bg-white/95 text-slate-900 text-[10px] font-extrabold px-2 py-0.5 rounded-md shadow-xs">{{ $s->badge }}</span>
                                        @endif
                                        @if($s->has_warranty)
                                            <span class="absolute bottom-2 right-2 bg-slate-950/60 text-amber-300 text-[9px] font-bold px-2 py-0.5 rounded"><i class="fa-solid fa-check-circle mr-1"></i>Bergaransi</span>
                                        @endif
                                    </div>
                                    <div class="p-3.5">
                                        <div class="text-[10px] font-extrabold text-sky-600 uppercase tracking-wide">{{ $s->category }}</div>
                                        <h3 class="font-extrabold text-xs sm:text-sm text-slate-900 mt-0.5 line-clamp-2 group-hover:text-sky-700">{{ $s->name }}</h3>
                                        <div class="mt-2 flex items-baseline gap-1">
                                            <span class="text-sm sm:text-base font-extrabold text-sky-700">Rp {{ number_format($s->rate, 0, ',', '.') }}</span>
                                            <span class="text-[10px] text-slate-500 font-semibold">/ {{ $s->unit }}</span>
                                        </div>
                                        <div class="mt-2 flex items-center justify-between text-[10px] text-slate-500">
                                            <span class="flex items-center gap-1 font-bold text-slate-700">
                                                <i class="fa-solid fa-star text-amber-400"></i>{{ $s->rating }}
                                                <span class="font-normal text-slate-400">| {{ $s->projects_count }}+ Proyek</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="px-3.5 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[10px]">
                                    <span class="text-slate-500 truncate"><i class="fa-solid fa-location-dot text-sky-500 mr-1"></i>{{ $branch }}</span>
                                    <span class="font-extrabold text-sky-700 group-hover:underline shrink-0">Hitung &rarr;</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- TAB 2: BOOKING SURVEI GRATIS -->
            @if($activeTab === 'survey')
                <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                        <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                            <i class="fa-solid fa-clipboard-check"></i>
                        </div>
                        <div>
                            <h2 class="font-extrabold text-base text-slate-900">Booking Survei & Inspeksi Lokasi (Gratis)</h2>
                            <p class="text-xs text-slate-500">Tim teknisi ISP akan datang mengecek titik hama & mengukur luas aktual lokasi Anda.</p>
                        </div>
                    </div>
                    <form wire:submit="submitSurvey" class="space-y-3 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Pemohon / Perusahaan</label>
                                <input type="text" wire:model="surveyName" placeholder="Contoh: PT. Sejahtera / Bpk. Andi" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                                @error('surveyName') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">No. WhatsApp</label>
                                <input type="text" wire:model="surveyPhone" placeholder="0812-xxxx-xxxx" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                                @error('surveyPhone') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kebutuhan Survei</label>
                                <select wire:model="surveyNeed" class="w-full border border-slate-300 rounded-xl px-3 py-2.5 font-semibold">
                                    <option>Survei Anti Rayap (Termite Inspection)</option>
                                    <option>Survei Pest Control / Tikus / Fogging</option>
                                    <option>Survei Deep Cleaning / Facility Service</option>
                                    <option>Pengadaan Security / Parking / Labour</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tanggal Kunjungan</label>
                                <input type="date" wire:model="surveyDate" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                            <textarea wire:model="surveyAddress" rows="2" placeholder="Masukkan alamat lengkap lokasi survei..." class="w-full border border-slate-300 rounded-xl px-3 py-2"></textarea>
                            @error('surveyAddress') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold py-3 rounded-xl text-sm shadow transition">
                            <i class="fa-solid fa-calendar-check mr-1.5"></i>Jadwalkan Survei Gratis Sekarang
                        </button>
                    </form>
                </div>
            @endif

            <!-- TAB 3: LACAK ORDER -->
            @if($activeTab === 'track')
                <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                    <div>
                        <h2 class="font-extrabold text-base text-slate-900">Pesanan & Jadwal Survei Terbaru</h2>
                        <p class="text-xs text-slate-500">Data tersimpan langsung di database MySQL dan sinkron dengan Back-Office ERP.</p>
                    </div>
                    <div class="space-y-3">
                        @forelse($recentOrders as $ord)
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-wrap justify-between items-center gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-extrabold text-sky-700">{{ $ord->order_number }}</span>
                                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">{{ $ord->status }}</span>
                                    </div>
                                    <div class="font-bold text-sm text-slate-900 mt-1">{{ $ord->customer_name }}</div>
                                    <div class="text-xs text-slate-500">
                                        {{ $ord->items->map(fn($i) => ($i->service->name ?? 'Layanan') . " ({$i->qty} {$i->unit})")->join(', ') }}
                                    </div>
                                </div>
                                <div class="font-extrabold text-sm text-sky-700">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</div>
                            </div>
                        @empty
                            <div class="text-center py-6 text-xs text-slate-400">Belum ada order masuk. Silakan coba hitung m² di katalog!</div>
                        @endforelse

                        @foreach($recentSurveys as $srv)
                            <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/40 flex flex-wrap justify-between items-center gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-extrabold text-amber-700">{{ $srv->survey_number }}</span>
                                        <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-amber-200 text-amber-900">{{ $srv->status }}</span>
                                    </div>
                                    <div class="font-bold text-sm text-slate-900 mt-1">[SURVEI GRATIS] {{ $srv->service_need }}</div>
                                    <div class="text-xs text-slate-500">{{ $srv->customer_name }} &bull; Jadwal: {{ $srv->visit_date }}</div>
                                </div>
                                <span class="text-xs font-extrabold text-emerald-700">Gratis</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- TAB 4: PANDUAN -->
            @if($activeTab === 'info')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-extrabold bg-amber-100 text-amber-700 px-2.5 py-0.5 rounded-full">RAYAP TANAH</span>
                        <h3 class="font-extrabold text-sm text-slate-900">Ciri Bangunan Terserang Rayap</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Muncul jalur tanah di dinding, kusen kayu kopong saat diketuk, atau laron keluar di malam hari.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-extrabold bg-sky-100 text-sky-700 px-2.5 py-0.5 rounded-full">HYGIENE F&B</span>
                        <h3 class="font-extrabold text-sm text-slate-900">Standar Pest Control Restoran</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Kombinasi gel baiting kecoa, ULV cold fogging food-grade, dan rodent station untuk audit kebersihan.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 space-y-2">
                        <span class="text-[10px] font-extrabold bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">FACILITY SERVICE</span>
                        <h3 class="font-extrabold text-sm text-slate-900">Layanan Terpadu PT. ISP</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Tersedia juga tenaga Security bersertifikat, Parking Management, dan Labour Supply untuk korporat.</p>
                    </div>
                </div>
            @endif
        </main>
    </div>

    <!-- MODAL KALKULATOR M2 -->
    @if($showCalcModal && $selectedService)
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-xl w-full overflow-hidden shadow-2xl">
                <div class="bg-sky-700 text-white px-5 py-4 flex items-center justify-between">
                    <div>
                        <span class="bg-amber-400 text-slate-950 text-[10px] font-extrabold px-2 py-0.5 rounded uppercase">Kalkulator Estimasi</span>
                        <h3 class="text-base font-extrabold mt-1">{{ $selectedService->name }}</h3>
                    </div>
                    <button wire:click="$set('showCalcModal', false)" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="p-5 space-y-4 max-h-[85vh] overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tipe Properti</label>
                            <select wire:model.live="propertyMultiplier" class="w-full border border-slate-300 rounded-xl px-3 py-2 font-semibold">
                                <option value="1">Rumah Tinggal (1.0x)</option>
                                <option value="1.1">Ruko / Kantor (1.1x)</option>
                                <option value="1.2">Gudang / Pabrik (1.2x)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tanggal Pengerjaan</label>
                            <input type="date" wire:model="scheduledDate" class="w-full border border-slate-300 rounded-xl px-3 py-2 font-semibold">
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-extrabold text-slate-800 uppercase">{{ $selectedService->unit === 'm²' ? 'Luas Area (m²)' : 'Jumlah Personil' }}</span>
                            <span class="text-xs font-bold text-sky-700 bg-sky-100 px-2.5 py-0.5 rounded-full">Rp {{ number_format($selectedService->rate, 0, ',', '.') }} / {{ $selectedService->unit }}</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2.5">
                            @if($selectedService->unit === 'm²')
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Panjang (m)</label>
                                    <input type="number" wire:model.live="length" min="1" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-bold">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Lebar (m)</label>
                                    <input type="number" wire:model.live="width" min="1" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm font-bold">
                                </div>
                            @endif
                            <div class="{{ $selectedService->unit !== 'm²' ? 'col-span-3' : '' }}">
                                <label class="block text-[11px] font-bold text-sky-700 mb-1">Total ({{ $selectedService->unit }})</label>
                                <input type="number" wire:model.live="qty" min="1" class="w-full border-2 border-sky-600 bg-sky-50 rounded-lg px-3 py-2 text-sm font-extrabold text-sky-950">
                            </div>
                        </div>
                        <div class="text-[11px] text-amber-600 font-bold">Minimum Order: {{ $selectedService->min_qty }} {{ $selectedService->unit }}</div>
                    </div>

                    <div class="flex gap-2">
                        <input type="text" wire:model.live.debounce.300ms="promoCode" wire:keydown.enter="recalculate" placeholder="Kode Voucher (ISP10)" class="flex-1 border border-slate-300 rounded-xl px-3 py-2 text-xs uppercase font-bold">
                        <button wire:click="recalculate" class="px-4 py-2 bg-slate-800 text-white text-xs font-bold rounded-xl">Terapkan</button>
                    </div>

                    <div class="bg-slate-900 text-white p-4 rounded-xl space-y-1.5">
                        <div class="flex justify-between text-xs text-slate-300">
                            <span>Volume ({{ $calcResult['billable_qty'] ?? 0 }} {{ $selectedService->unit }} × Rp {{ number_format($calcResult['effective_rate'] ?? 0, 0, ',', '.') }})</span>
                            <span>Rp {{ number_format($calcResult['subtotal'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @if(($calcResult['discount'] ?? 0) > 0)
                            <div class="flex justify-between text-xs text-emerald-400 font-bold">
                                <span>Voucher {{ $calcResult['voucher_code'] }}</span>
                                <span>- Rp {{ number_format($calcResult['discount'], 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="pt-2 border-t border-slate-700 flex items-center justify-between">
                            <span class="text-xs font-bold">Total Estimasi</span>
                            <span class="text-2xl font-extrabold text-sky-400">Rp {{ number_format($calcResult['total'] ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button wire:click="addToCart" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-extrabold py-3 rounded-xl text-sm shadow transition">
                        <i class="fa-solid fa-cart-plus mr-1.5"></i>Masukkan Keranjang & Lanjut Checkout
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- MODAL KERANJANG & CHECKOUT -->
    @if($showCartModal)
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl">
                <div class="bg-slate-900 text-white px-5 py-4 flex items-center justify-between">
                    <h3 class="font-extrabold text-sm"><i class="fa-solid fa-cart-shopping text-sky-400 mr-2"></i>Keranjang Pemesanan ISP</h3>
                    <button wire:click="$set('showCartModal', false)" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="p-5 space-y-4">
                    <div class="space-y-2.5 max-h-52 overflow-y-auto">
                        @forelse($cart as $idx => $item)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-bold text-slate-900">{{ $item['service_name'] }}</div>
                                    <div class="text-slate-500">{{ $item['qty'] }} {{ $item['unit'] }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-extrabold text-sky-700">Rp {{ number_format($item['total'], 0, ',', '.') }}</div>
                                    <button wire:click="removeCartItem({{ $idx }})" class="text-[10px] text-rose-600 hover:underline">Hapus</button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4 text-xs text-slate-400">Keranjang masih kosong.</div>
                        @endforelse
                    </div>

                    <div class="border-t border-slate-200 pt-3 space-y-2.5 text-xs">
                        <div>
                            <input type="text" wire:model="customerName" placeholder="Nama Pelanggan / Perusahaan" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                            @error('customerName') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <input type="text" wire:model="customerPhone" placeholder="No. WhatsApp Aktif" class="w-full border border-slate-300 rounded-xl px-3 py-2.5">
                            @error('customerPhone') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="bg-sky-50 border border-sky-200 p-3.5 rounded-xl flex justify-between items-center">
                        <span class="text-xs font-bold text-sky-950">Total Penawaran</span>
                        <span class="text-lg font-extrabold text-sky-700">Rp {{ number_format(collect($cart)->sum('total'), 0, ',', '.') }}</span>
                    </div>

                    <button wire:click="checkoutOrder" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold py-3 rounded-xl text-sm shadow transition">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i>Konfirmasi Order & Simpan ke Database
                    </button>
                </div>
            </div>
        </div>
    @endif
    <!-- MOBILE BOTTOM NAVIGATION BAR  -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 px-2 py-2 grid grid-cols-4 gap-1 z-40 shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
        <button wire:click="$set('activeTab', 'order')" class="flex flex-col items-center py-1 rounded-xl text-[10px] transition {{ $activeTab === 'order' ? 'text-sky-600 font-extrabold' : 'text-slate-500 font-semibold' }}">
            <i class="fa-solid fa-store text-base mb-0.5"></i>
            <span>Katalog</span>
        </button>
        <button wire:click="$set('activeTab', 'survey')" class="flex flex-col items-center py-1 rounded-xl text-[10px] transition {{ $activeTab === 'survey' ? 'text-amber-600 font-extrabold' : 'text-slate-500 font-semibold' }}">
            <i class="fa-solid fa-magnifying-glass-location text-base mb-0.5"></i>
            <span>Survei</span>
        </button>
        <button wire:click="$set('activeTab', 'track')" class="flex flex-col items-center py-1 rounded-xl text-[10px] transition {{ $activeTab === 'track' ? 'text-sky-600 font-extrabold' : 'text-slate-500 font-semibold' }}">
            <i class="fa-solid fa-receipt text-base mb-0.5"></i>
            <span>Pesanan</span>
        </button>
        <a href="/admin" class="flex flex-col items-center py-1 rounded-xl text-[10px] text-emerald-600 font-extrabold">
            <i class="fa-solid fa-gauge-high text-base mb-0.5"></i>
            <span>ERP Admin</span>
        </a>
    </nav>
</div>
