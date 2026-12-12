<div x-data="{ mobileSidebar: false }" class="min-h-screen flex bg-slate-100 text-slate-800 relative">

    <!-- BACKDROP MOBILE -->
    <div x-show="mobileSidebar" @click="mobileSidebar = false" class="fixed inset-0 bg-slate-950/60 z-40 lg:hidden"></div>

    <!-- DARK ERP SIDEBAR -->
    <aside :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-slate-950 text-slate-300 flex flex-col shrink-0 border-r border-slate-800 transition-transform duration-200">
        <div class="h-16 px-4 flex items-center gap-3 border-b border-slate-800">
            <div class="w-11 h-9 bg-white rounded-lg p-1 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/isp.jpg') }}" alt="ISP" onerror="this.style.display='none';" class="max-h-7 w-auto object-contain">
            </div>
            <div class="leading-tight">
                <div class="font-extrabold text-sm text-white">ISP ERP SYSTEM</div>
                <div class="text-[10px] text-sky-400 font-semibold">Back-Office Management</div>
            </div>
        </div>

        <nav class="flex-1 p-3 space-y-1 text-xs font-medium overflow-y-auto">
            <div class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Utama</div>
            <button @click="mobileSidebar = false" wire:click="$set('activeTab', 'dashboard')" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $activeTab === 'dashboard' ? 'bg-sky-500/15 text-sky-400 font-bold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <i class="fa-solid fa-gauge-high w-4"></i> Dashboard Executive
            </button>

            <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Operasional</div>
            <button @click="mobileSidebar = false" wire:click="$set('activeTab', 'orders')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $activeTab === 'orders' ? 'bg-sky-500/15 text-sky-400 font-bold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <span><i class="fa-solid fa-file-invoice w-4 mr-2"></i>Order & Teknisi</span>
                <span class="bg-sky-500 text-slate-950 font-extrabold px-1.5 py-0.5 rounded-full text-[10px]">{{ $orders->count() }}</span>
            </button>
            <button @click="mobileSidebar = false" wire:click="$set('activeTab', 'surveys')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $activeTab === 'surveys' ? 'bg-sky-500/15 text-sky-400 font-bold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <span><i class="fa-solid fa-magnifying-glass-location w-4 mr-2"></i>Jadwal Survei</span>
                <span class="bg-amber-400 text-slate-950 font-extrabold px-1.5 py-0.5 rounded-full text-[10px]">{{ $surveys->count() }}</span>
            </button>
            <button @click="mobileSidebar = false" wire:click="$set('activeTab', 'inventory')" class="w-full flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ $activeTab === 'inventory' ? 'bg-sky-500/15 text-sky-400 font-bold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <span><i class="fa-solid fa-flask w-4 mr-2"></i>Stok Chemical</span>
                @if($lowStockCount > 0)
                    <span class="bg-rose-500 text-white font-extrabold px-1.5 py-0.5 rounded-full text-[10px]">{{ $lowStockCount }}</span>
                @endif
            </button>

            <div class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Keuangan & Master</div>
            <button @click="mobileSidebar = false" wire:click="$set('activeTab', 'finance')" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $activeTab === 'finance' ? 'bg-sky-500/15 text-sky-400 font-bold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <i class="fa-solid fa-wallet w-4"></i> Keuangan & Invoicing
            </button>
            <button @click="mobileSidebar = false" wire:click="$set('activeTab', 'pricing')" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $activeTab === 'pricing' ? 'bg-sky-500/15 text-sky-400 font-bold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <i class="fa-solid fa-tags w-4"></i> Master Tarif m²
            </button>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-slate-800 space-y-2">
            <a href="/" class="w-full py-2.5 px-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold flex items-center justify-center gap-2 shadow transition">
                <i class="fa-solid fa-store"></i> Buka Portal Order
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-slate-900 hover:bg-rose-600/20 text-slate-400 hover:text-rose-400 text-xs font-bold flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 space-y-6 overflow-y-auto min-w-0">
        <!-- Top Header -->
        <div class="flex flex-wrap items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <button @click="mobileSidebar = !mobileSidebar" class="lg:hidden w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">Back-Office ERP — PT. Intan Selaras Pertiwi</h1>
                    <p class="text-xs text-slate-500">Kelola order masuk, penugasan teknisi, stok chemical, invoice, dan tarif per m².</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button wire:click="openManualOrderModal" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold shadow-xs transition">
                    <i class="fa-solid fa-plus mr-1.5"></i>Input Order B2B
                </button>
                <a href="/" class="px-4 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-xs font-bold text-slate-800 shadow-xs">
                    <i class="fa-solid fa-arrow-left mr-1.5 text-sky-600"></i>Katalog Pelanggan
                </a>
            </div>
        </div>

        @if($flashMessage)
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-2.5 rounded-xl text-xs font-bold flex items-center justify-between">
                <span><i class="fa-solid fa-circle-check mr-2 text-emerald-600"></i>{{ $flashMessage }}</span>
                <button wire:click="$set('flashMessage', null)" class="text-emerald-600 hover:text-emerald-900"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <!-- TAB 1: DASHBOARD EXECUTIVE -->
        @if($activeTab === 'dashboard')
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-bold text-slate-500">Omzet Terbayar (Lunas)</div>
                    <div class="text-2xl font-extrabold text-emerald-600 mt-2">Rp {{ number_format($paidRevenue, 0, ',', '.') }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Piutang: Rp {{ number_format($unpaidRevenue, 0, ',', '.') }}</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-bold text-slate-500">Total Order & Survei</div>
                    <div class="text-2xl font-extrabold text-sky-600 mt-2">{{ $orders->count() + $surveys->count() }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">{{ $orders->count() }} Order &bull; {{ $surveys->count() }} Survei</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="text-xs font-bold text-slate-500">Total Luas Digarap</div>
                    <div class="text-2xl font-extrabold text-indigo-600 mt-2">{{ number_format($totalArea, 0, ',', '.') }} m²</div>
                    <div class="text-[11px] text-slate-400 mt-1">Pest Control & Cleaning</div>
                </div>
                <div wire:click="$set('activeTab', 'inventory')" class="bg-white p-5 rounded-2xl border border-rose-200 shadow-xs cursor-pointer hover:bg-rose-50/40">
                    <div class="text-xs font-bold text-rose-600">Alert Stok Chemical</div>
                    <div class="text-2xl font-extrabold text-rose-600 mt-2">{{ $lowStockCount }} Item</div>
                    <div class="text-[11px] text-slate-500 mt-1">Klik untuk kelola gudang &rarr;</div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex justify-between items-center">
                    <h2 class="font-extrabold text-sm text-slate-900">Order Terbaru Masuk dari Web & B2B</h2>
                    <button wire:click="$set('activeTab', 'orders')" class="text-xs font-bold text-sky-600 hover:underline">Kelola Semua &rarr;</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                            <tr>
                                <th class="px-4 py-3">No. Order</th>
                                <th class="px-4 py-3">Pelanggan</th>
                                <th class="px-4 py-3">Layanan</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Quotation</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($orders->take(5) as $ord)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-mono font-bold text-sky-700">{{ $ord->order_number }}</td>
                                    <td class="px-4 py-3 font-bold text-slate-900">{{ $ord->customer_name }}</td>
                                    <td class="px-4 py-3">{{ $ord->items->map(fn($i) => ($i->service->name ?? 'Layanan') . " ({$i->qty} {$i->unit})")->join(', ') }}</td>
                                    <td class="px-4 py-3 font-extrabold text-slate-900">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3"><span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">{{ $ord->status }}</span></td>
                                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                        <a href="{{ $this->getWhatsappUrl($ord) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold" title="Kirim Quotation via WhatsApp">
                                            <i class="fa-brands fa-whatsapp mr-1"></i>WA
                                        </a>
                                        <a href="{{ route('quotation.pdf', $ord->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-700 text-white font-bold">
                                            <i class="fa-solid fa-file-pdf mr-1 text-rose-400"></i>PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-400">Belum ada order masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 2: ORDER & ASSIGN TEKNISI -->
        @if($activeTab === 'orders')
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 font-extrabold text-sm text-slate-900">Manajemen Order & Penugasan Tim Teknisi</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                            <tr>
                                <th class="px-4 py-3">No. Order</th>
                                <th class="px-4 py-3">Pelanggan & WA</th>
                                <th class="px-4 py-3">Layanan</th>
                                <th class="px-4 py-3">Total</th>
                                <th class="px-4 py-3">Tim Teknisi</th>
                                <th class="px-4 py-3">Status Lapangan</th>
                                <th class="px-4 py-3 text-right">Quotation</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($orders as $ord)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-mono font-bold text-sky-700">{{ $ord->order_number }}</td>
                                    <td class="px-4 py-3">
                                        <div class="font-bold text-slate-900">{{ $ord->customer_name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $ord->customer_phone }}</div>
                                    </td>
                                    <td class="px-4 py-3">{{ $ord->items->map(fn($i) => ($i->service->name ?? 'Layanan') . " ({$i->qty} {$i->unit})")->join(', ') }}</td>
                                    <td class="px-4 py-3 font-extrabold text-slate-900">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <select wire:change="assignTeam({{ $ord->id }}, $event.target.value)" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-semibold">
                                            <option value="">-- Pilih Tim --</option>
                                            @foreach($teams as $t)
                                                <option value="{{ $t->id }}" {{ $ord->technician_team_id == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-3">
                                        <select wire:change="updateOrderStatus({{ $ord->id }}, $event.target.value)" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-bold">
                                            @foreach(['Baru Masuk', 'Jadwal Survei', 'On Progress', 'Selesai', 'Batal'] as $st)
                                                <option value="{{ $st }}" {{ $ord->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                                        <a href="{{ $this->getWhatsappUrl($ord) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold" title="Kirim Quotation via WhatsApp">
                                            <i class="fa-brands fa-whatsapp mr-1"></i>WA
                                        </a>
                                        <a href="{{ route('quotation.pdf', $ord->id) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-slate-900 hover:bg-slate-700 text-white font-bold">
                                            <i class="fa-solid fa-file-pdf mr-1 text-rose-400"></i>PDF
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Belum ada order.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 3: JADWAL SURVEI GRATIS -->
        @if($activeTab === 'surveys')
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 font-extrabold text-sm text-slate-900">Daftar Permintaan Survei & Inspeksi Gratis</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                            <tr>
                                <th class="px-4 py-3">No. Survei</th>
                                <th class="px-4 py-3">Pemohon</th>
                                <th class="px-4 py-3">Kebutuhan & Alamat</th>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($surveys as $srv)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-mono font-bold text-amber-700">{{ $srv->survey_number }}</td>
                                    <td class="px-4 py-3"><div class="font-bold">{{ $srv->customer_name }}</div><div class="text-[11px] text-slate-400">{{ $srv->customer_phone }}</div></td>
                                    <td class="px-4 py-3"><div class="font-semibold">{{ $srv->service_need }}</div><div class="text-[11px] text-slate-500">{{ $srv->address }}</div></td>
                                    <td class="px-4 py-3 font-bold">{{ $srv->visit_date }}</td>
                                    <td class="px-4 py-3">
                                        <select wire:change="updateSurveyStatus({{ $srv->id }}, $event.target.value)" class="border border-slate-200 rounded-lg px-2 py-1 text-xs font-bold">
                                            @foreach(['Menunggu', 'Dijadwalkan', 'Selesai'] as $st)
                                                <option value="{{ $st }}" {{ $srv->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada permintaan survei gratis.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 4: STOK CHEMICAL -->
        @if($activeTab === 'inventory')
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 font-extrabold text-sm text-slate-900">Stok Chemical & Peralatan Lapangan</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                            <tr>
                                <th class="px-4 py-3">Kode</th>
                                <th class="px-4 py-3">Nama Chemical / Alat</th>
                                <th class="px-4 py-3">Stok</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($inventories as $inv)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-mono font-bold">{{ $inv->code }}</td>
                                    <td class="px-4 py-3 font-bold text-slate-900">{{ $inv->name }}</td>
                                    <td class="px-4 py-3 font-extrabold {{ $inv->stock <= $inv->min_stock ? 'text-rose-600' : 'text-slate-900' }}">{{ $inv->stock }} {{ $inv->unit }}</td>
                                    <td class="px-4 py-3">
                                        @if($inv->stock <= $inv->min_stock)
                                            <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 font-bold">Stok Kritis</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold">Aman</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right space-x-1">
                                        <button wire:click="adjustStock({{ $inv->id }}, -1)" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 font-bold">- Pakai</button>
                                        <button wire:click="adjustStock({{ $inv->id }}, 5)" class="px-2.5 py-1 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold">+ Restock</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 5: KEUANGAN & INVOICING -->
        @if($activeTab === 'finance')
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 font-extrabold text-sm text-slate-900">Keuangan & Verifikasi Pembayaran</div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                            <tr>
                                <th class="px-4 py-3">No. Order</th>
                                <th class="px-4 py-3">Pelanggan</th>
                                <th class="px-4 py-3">Nominal</th>
                                <th class="px-4 py-3">Status Bayar</th>
                                <th class="px-4 py-3 text-right">Aksi Kasir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($orders as $ord)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-mono font-bold text-sky-700">{{ $ord->order_number }}</td>
                                    <td class="px-4 py-3 font-bold">{{ $ord->customer_name }}</td>
                                    <td class="px-4 py-3 font-extrabold">Rp {{ number_format($ord->total_amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2.5 py-0.5 rounded-full font-bold {{ $ord->payment_status === 'Lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $ord->payment_status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        @if($ord->payment_status !== 'Lunas')
                                            <button wire:click="markAsPaid({{ $ord->id }})" class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Tandai Lunas</button>
                                        @else
                                            <span class="text-slate-400 font-semibold">Terverifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- TAB 6: MASTER TARIF M2 -->
        @if($activeTab === 'pricing')
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <h2 class="font-extrabold text-sm text-slate-900 mb-1">Master Tarif Layanan (Per m² / Personil)</h2>
                <p class="text-xs text-slate-500 mb-4">Ubah angka lalu tekan Enter / klik di luar kotak — harga di Portal Order langsung ikut berubah.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($services as $s)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-xs text-slate-900">{{ $s->name }}</div>
                                <div class="text-[11px] text-slate-500">Min: {{ $s->min_qty }} {{ $s->unit }}</div>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs text-slate-500">Rp</span>
                                <input type="number" value="{{ $s->rate }}" wire:change="updateServiceRate({{ $s->id }}, $event.target.value)"
                                    class="w-28 border border-slate-300 bg-white rounded-lg px-2.5 py-1.5 text-xs font-extrabold text-sky-700 text-right">
                                <span class="text-[11px] text-slate-500">/{{ $s->unit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    <!-- MODAL INPUT ORDER B2B MANUAL -->
    @if($showManualOrderModal)
        <div class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-2xl">
                <div class="bg-slate-900 text-white px-5 py-4 flex items-center justify-between">
                    <h3 class="font-extrabold text-sm"><i class="fa-solid fa-building text-sky-400 mr-2"></i>Input Order B2B / Offline Manual</h3>
                    <button wire:click="$set('showManualOrderModal', false)" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <form wire:submit="saveManualOrder" class="p-5 space-y-3 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Nama Klien / Perusahaan</label>
                        <input type="text" wire:model="manualCustomerName" placeholder="Contoh: PT. Maju Bersama Tangerang" class="w-full border border-slate-300 rounded-xl px-3 py-2">
                        @error('manualCustomerName') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">No. WhatsApp</label>
                            <input type="text" wire:model="manualCustomerPhone" placeholder="0812xxxx" class="w-full border border-slate-300 rounded-xl px-3 py-2">
                            @error('manualCustomerPhone') <span class="text-rose-600 text-[10px]">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tanggal Kerja</label>
                            <input type="date" wire:model="manualScheduledDate" class="w-full border border-slate-300 rounded-xl px-3 py-2">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Pilih Layanan</label>
                        <select wire:model="manualServiceId" class="w-full border border-slate-300 rounded-xl px-3 py-2 font-semibold">
                            @foreach($services as $s)
                                <option value="{{ $s->id }}">{{ $s->name }} (Rp {{ number_format($s->rate, 0, ',', '.') }}/{{ $s->unit }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Luas (m²) / Personil</label>
                            <input type="number" wire:model="manualQty" min="1" class="w-full border border-slate-300 rounded-xl px-3 py-2 font-bold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tipe Properti</label>
                            <select wire:model="manualPropertyType" class="w-full border border-slate-300 rounded-xl px-3 py-2">
                                <option>Ruko / Kantor</option>
                                <option>Gudang / Pabrik</option>
                                <option>Rumah Tinggal</option>
                                <option>Restoran / Komersial</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-extrabold py-2.5 rounded-xl mt-2 shadow transition">
                        Simpan Order B2B ke Database
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
