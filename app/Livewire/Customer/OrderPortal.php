<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\Survey;
use App\Services\PricingCalculatorService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class OrderPortal extends Component
{
    // Navigation & Filters
    public string $activeTab = 'order'; // order, survey, track, info
    public string $branch = 'Kota Tangerang';
    public string $search = '';
    public string $category = 'ALL';
    public string $sortBy = 'popular'; // popular, price_asc, rating
    public bool $onlyM2 = false;
    public bool $onlyWarranty = false;
    public bool $voucherClaimed = false;

    // Calculator Modal State (Untyped agar tidak 500 saat input dikosongkan di HP)
    public bool $showCalcModal = false;
    public ?int $selectedServiceId = null;
    public $propertyMultiplier = '1';
    public string $propertyType = 'Rumah Tinggal';
    public string $scheduledDate = '';
    public $length = 10;
    public $width = 10;
    public $qty = 100;
    public string $promoCode = '';
    public array $calcResult = [];

    // Cart & Checkout State
    public bool $showCartModal = false;
    public array $cart = [];
    public string $customerName = '';
    public string $customerPhone = '';

    // Free Survey Form State
    public string $surveyName = '';
    public string $surveyPhone = '';
    public string $surveyNeed = 'Survei Anti Rayap (Termite Inspection)';
    public string $surveyDate = '';
    public string $surveyAddress = '';

    // Flash Notification
    public ?string $flashMessage = null;

    public function mount(): void
    {
        $tomorrow = now()->addDay()->format('Y-m-d');
        $this->scheduledDate = $tomorrow;
        $this->surveyDate = $tomorrow;
    }

    public function claimVoucher(): void
    {
        $this->voucherClaimed = true;
        $this->promoCode = 'ISP10';
        $this->flashMessage = 'Voucher ISP10 (Diskon 10%) berhasil diklaim dan otomatis aktif di kalkulator!';
    }

    public function setCategory(string $cat): void
    {
        $this->category = $cat;
        $this->activeTab = 'order';
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = 'ALL';
        $this->onlyM2 = false;
        $this->onlyWarranty = false;
        $this->sortBy = 'popular';
    }

    public function openCalcModal(int $serviceId): void
    {
        $service = Service::findOrFail($serviceId);
        $this->selectedServiceId = $service->id;
        $this->length = 10;
        $this->width = 10;
        $this->qty = $service->unit === 'm²' ? 100 : max(2, $service->min_qty);
        $this->propertyMultiplier = '1';
        $this->propertyType = 'Rumah Tinggal';
        if ($this->voucherClaimed) {
            $this->promoCode = 'ISP10';
        }
        $this->recalculate();
        $this->showCalcModal = true;
    }

    public function updatedLength(): void
    {
        $l = (int) ($this->length ?: 0);
        $w = (int) ($this->width ?: 0);
        $this->qty = max(1, $l * $w);
        $this->recalculate();
    }

    public function updatedWidth(): void
    {
        $l = (int) ($this->length ?: 0);
        $w = (int) ($this->width ?: 0);
        $this->qty = max(1, $l * $w);
        $this->recalculate();
    }

    public function updatedQty(): void
    {
        $this->recalculate();
    }

    public function updatedPropertyMultiplier(): void
    {
        $map = [
            '1' => 'Rumah Tinggal',
            '1.1' => 'Ruko / Kantor',
            '1.2' => 'Gudang / Pabrik',
        ];
        $this->propertyType = $map[(string) $this->propertyMultiplier] ?? 'Rumah Tinggal';
        $this->recalculate();
    }

    public function recalculate(): void
    {
        if (!$this->selectedServiceId) {
            return;
        }
        $service = Service::find($this->selectedServiceId);
        if (!$service) {
            return;
        }

        $safeQty = max(1, (int) ($this->qty ?: 1));
        $safeMultiplier = (float) ($this->propertyMultiplier ?: 1.0);

        $calculator = app(PricingCalculatorService::class);
        $this->calcResult = $calculator->calculate(
            $service,
            $safeQty,
            $safeMultiplier,
            $this->promoCode
        );
    }

    public function addToCart(): void
    {
        $service = Service::findOrFail($this->selectedServiceId);
        $this->recalculate();

        $this->cart[] = [
            'service_id' => $service->id,
            'service_name' => $service->name,
            'unit' => $service->unit,
            'length' => $service->unit === 'm²' ? max(1, (int) ($this->length ?: 1)) : null,
            'width' => $service->unit === 'm²' ? max(1, (int) ($this->width ?: 1)) : null,
            'qty' => $this->calcResult['billable_qty'],
            'rate' => $this->calcResult['effective_rate'],
            'subtotal' => $this->calcResult['subtotal'],
            'discount' => $this->calcResult['discount'],
            'total' => $this->calcResult['total'],
            'voucher_code' => $this->calcResult['voucher_code'],
        ];

        $this->showCalcModal = false;
        $this->showCartModal = true;
    }

    public function removeCartItem(int $index): void
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function checkoutOrder(): void
    {
        $this->validate([
            'customerName' => 'required|min:2',
            'customerPhone' => 'required|min:8',
        ], [
            'customerName.required' => 'Nama pelanggan/perusahaan wajib diisi.',
            'customerPhone.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        if (empty($this->cart)) {
            return;
        }

        DB::transaction(function () {
            $subtotal = collect($this->cart)->sum('subtotal');
            $discount = collect($this->cart)->sum('discount');
            $total = collect($this->cart)->sum('total');
            $orderNumber = 'ISP-' . now()->format('Y') . '-' . str_pad((string) (Order::count() + 101), 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $this->customerName,
                'customer_phone' => $this->customerPhone,
                'branch' => $this->branch,
                'property_type' => $this->propertyType,
                'property_multiplier' => (float) ($this->propertyMultiplier ?: 1.0),
                'scheduled_date' => $this->scheduledDate,
                'voucher_code' => $this->cart[0]['voucher_code'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $total,
                'status' => 'Baru Masuk',
                'payment_status' => 'Belum Bayar',
            ]);

            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $item['service_id'],
                    'length' => $item['length'],
                    'width' => $item['width'],
                    'qty' => $item['qty'],
                    'unit' => $item['unit'],
                    'rate_snapshot' => $item['rate'],
                    'subtotal' => $item['total'],
                ]);
            }

            $this->flashMessage = "Order {$orderNumber} berhasil masuk ke sistem! Tim ISP akan segera menghubungi Anda.";
        });

        $this->cart = [];
        $this->customerName = '';
        $this->customerPhone = '';
        $this->showCartModal = false;
        $this->activeTab = 'track';
    }

    public function submitSurvey(): void
    {
        $this->validate([
            'surveyName' => 'required|min:2',
            'surveyPhone' => 'required|min:8',
            'surveyDate' => 'required|date',
            'surveyAddress' => 'required|min:5',
        ]);

        $surveyNumber = 'SRV-' . now()->format('Y') . '-' . str_pad((string) (Survey::count() + 101), 3, '0', STR_PAD_LEFT);

        Survey::create([
            'survey_number' => $surveyNumber,
            'customer_name' => $this->surveyName,
            'customer_phone' => $this->surveyPhone,
            'service_need' => $this->surveyNeed,
            'visit_date' => $this->surveyDate,
            'address' => $this->surveyAddress,
            'status' => 'Menunggu',
        ]);

        $this->reset(['surveyName', 'surveyPhone', 'surveyAddress']);
        $this->flashMessage = "Booking Survei Gratis ({$surveyNumber}) berhasil dijadwalkan!";
        $this->activeTab = 'track';
    }

    public function render()
    {
        $query = Service::where('is_active', true);

        if ($this->category !== 'ALL') {
            $query->where('category', $this->category);
        }
        if ($this->onlyM2) {
            $query->where('unit', 'm²');
        }
        if ($this->onlyWarranty) {
            $query->where('has_warranty', true);
        }
        if ($this->search !== '') {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('category', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        match ($this->sortBy) {
            'price_asc' => $query->orderBy('rate', 'asc'),
            'rating' => $query->orderBy('rating', 'desc'),
            default => $query->orderBy('projects_count', 'desc'),
        };

        $selectedService = $this->selectedServiceId ? Service::find($this->selectedServiceId) : null;

        return view('livewire.customer.order-portal', [
            'services' => $query->get(),
            'selectedService' => $selectedService,
            'recentOrders' => Order::with('items.service')->latest()->take(10)->get(),
            'recentSurveys' => Survey::latest()->take(10)->get(),
            'totalOrdersCount' => Order::count() + Survey::count(),
        ]);
    }
}
