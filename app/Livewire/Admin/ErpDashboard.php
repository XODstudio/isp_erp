<?php

namespace App\Livewire\Admin;

use App\Models\Inventory;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Service;
use App\Models\Survey;
use App\Models\TechnicianTeam;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ErpDashboard extends Component
{
    public string $activeTab = 'dashboard';
    public ?string $flashMessage = null;

    // State Modal Order B2B Manual
    public bool $showManualOrderModal = false;
    public string $manualCustomerName = '';
    public string $manualCustomerPhone = '';
    public string $manualBranch = 'Kota Tangerang';
    public string $manualPropertyType = 'Ruko / Kantor';
    public ?int $manualServiceId = null;
    public int $manualQty = 100;
    public string $manualScheduledDate = '';

    public function mount(): void
    {
        $this->manualScheduledDate = now()->addDay()->format('Y-m-d');
        $this->manualServiceId = Service::first()?->id;
    }

    public function openManualOrderModal(): void
    {
        $this->resetValidation();
        $this->manualServiceId = $this->manualServiceId ?? Service::first()?->id;
        $this->showManualOrderModal = true;
    }

    public function saveManualOrder(): void
    {
        $this->validate([
            'manualCustomerName' => 'required|min:2',
            'manualCustomerPhone' => 'required|min:8',
            'manualServiceId' => 'required|exists:services,id',
            'manualQty' => 'required|integer|min:1',
        ], [
            'manualCustomerName.required' => 'Nama klien/perusahaan wajib diisi.',
            'manualCustomerPhone.required' => 'Nomor WA wajib diisi.',
        ]);

        $service = Service::findOrFail($this->manualServiceId);
        $billableQty = max((int) $this->manualQty, $service->min_qty);
        $total = $billableQty * $service->rate;

        DB::transaction(function () use ($service, $billableQty, $total) {
            $orderNumber = 'B2B-' . now()->format('Y') . '-' . str_pad((string) (Order::count() + 101), 3, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $this->manualCustomerName,
                'customer_phone' => $this->manualCustomerPhone,
                'branch' => $this->manualBranch,
                'property_type' => $this->manualPropertyType,
                'property_multiplier' => 1.0,
                'scheduled_date' => $this->manualScheduledDate,
                'subtotal' => $total,
                'discount' => 0,
                'total_amount' => $total,
                'status' => 'Jadwal Survei',
                'payment_status' => 'Belum Bayar',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'service_id' => $service->id,
                'qty' => $billableQty,
                'unit' => $service->unit,
                'rate_snapshot' => $service->rate,
                'subtotal' => $total,
            ]);

            $this->flashMessage = "Order B2B Manual ({$orderNumber}) berhasil disimpan!";
        });

        $this->reset(['manualCustomerName', 'manualCustomerPhone']);
        $this->manualQty = 100;
        $this->showManualOrderModal = false;
        $this->activeTab = 'orders';
    }

    public function getWhatsappUrl(Order $order): string
    {
        // Rapikan format nomor HP Indonesia (08xx -> 628xx)
        $phone = preg_replace('/[^0-9]/', '', $order->customer_phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $totalFormatted = 'Rp ' . number_format($order->total_amount, 0, ',', '.');
        $pdfLink = route('quotation.pdf', $order->id);

        $message = "Halo *{$order->customer_name}*,\n\n"
            . "Terima kasih telah menghubungi *PT. Intan Selaras Pertiwi (ISP)*.\n"
            . "Berikut rincian penawaran resmi untuk pesanan Anda:\n\n"
            . "• No. Order: *{$order->order_number}*\n"
            . "• Estimasi Total: *{$totalFormatted}*\n"
            . "• Status: {$order->status}\n\n"
            . "Silakan unduh/lihat dokumen *Quotation PDF* resmi di link berikut:\n"
            . "{$pdfLink}\n\n"
            . "Mohon konfirmasinya agar tim teknisi kami dapat segera menjadwalkan pengerjaan. Terima kasih!";

        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }

    public function updateOrderStatus(int $orderId, string $status): void
    {
        Order::where('id', $orderId)->update(['status' => $status]);
        $this->flashMessage = 'Status pengerjaan order berhasil diperbarui!';
    }

    public function assignTeam(int $orderId, $teamId): void
    {
        Order::where('id', $orderId)->update([
            'technician_team_id' => $teamId ?: null,
        ]);
        $this->flashMessage = 'Tim teknisi berhasil ditugaskan!';
    }

    public function markAsPaid(int $orderId): void
    {
        Order::where('id', $orderId)->update(['payment_status' => 'Lunas']);
        $this->flashMessage = 'Pembayaran order ditandai LUNAS!';
    }

    public function updateSurveyStatus(int $surveyId, string $status): void
    {
        Survey::where('id', $surveyId)->update(['status' => $status]);
        $this->flashMessage = 'Status jadwal survei berhasil diperbarui!';
    }

    public function adjustStock(int $inventoryId, int $delta): void
    {
        $item = Inventory::find($inventoryId);
        if (!$item) return;

        $item->stock = max(0, $item->stock + $delta);
        $item->save();
        $this->flashMessage = "Stok {$item->name} diperbarui menjadi {$item->stock} {$item->unit}.";
    }

    public function updateServiceRate(int $serviceId, $newRate): void
    {
        $rate = (int) $newRate;
        if ($rate <= 0) return;

        Service::where('id', $serviceId)->update(['rate' => $rate]);
        $this->flashMessage = 'Tarif layanan berhasil diperbarui (langsung sinkron ke Portal Order)!';
    }

    public function render()
    {
        $orders = Order::with(['items.service', 'technicianTeam'])->latest()->get();
        $surveys = Survey::latest()->get();
        $inventories = Inventory::all();
        $services = Service::all();
        $teams = TechnicianTeam::all();

        $paidRevenue = $orders->where('payment_status', 'Lunas')->sum('total_amount');
        $unpaidRevenue = $orders->where('payment_status', '!=', 'Lunas')->sum('total_amount');
        $totalArea = $orders->flatMap->items->where('unit', 'm²')->sum('qty');
        $lowStockCount = $inventories->filter(fn($i) => $i->stock <= $i->min_stock)->count();

        return view('livewire.admin.erp-dashboard', [
            'orders' => $orders,
            'surveys' => $surveys,
            'inventories' => $inventories,
            'services' => $services,
            'teams' => $teams,
            'paidRevenue' => $paidRevenue,
            'unpaidRevenue' => $unpaidRevenue,
            'totalArea' => $totalArea,
            'lowStockCount' => $lowStockCount,
        ]);
    }
}
