<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Voucher;
use Livewire\Component;
use App\Models\Category;
use App\Models\PaymentMethod;
use Livewire\WithFileUploads;
use App\Services\PaymentService;
use App\Services\NotificationWhatsappService;

class CheckoutPage extends Component
{
    use WithFileUploads;

    public $settings;
    public $product;
    public $selectedVariantId = null;
    public $selectedVariant = null;
    public $categories;
    public $paymentMethods;
    public $fullName = '';
    public $email = '';
    public $phone = '';
    public $paymentMidtrans;
    public $paymentMethod = 'manual';
    public $agreeToTerms = false;
    public $showTransferGuide = true;
    public $showServiceFee = false;
    public $serviceFee = 0;

    public $voucherCode = '';
    public $appliedVoucher = null;
    public $discount = 0;
    public $voucherMessage = '';
    public $voucherApplied = false;

    public $paymentProof = null;
    public $showPaymentProofUpload = false;

    protected $rules = [
        'fullName' => 'required|string|min:3|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|regex:/^\+62[0-9]{9,13}$/',
        'paymentMethod' => 'required|in:manual,midtrans',
        'agreeToTerms' => 'accepted',
        'voucherCode' => 'nullable|string|max:50',
        'paymentProof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ];

    protected $messages = [
        'fullName.required' => 'Nama lengkap wajib diisi.',
        'fullName.min' => 'Nama lengkap minimal 3 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'phone.required' => 'Nomor telepon wajib diisi.',
        'phone.regex' => 'Nomor telepon harus dimulai dengan +62 dan berisi 10-14 digit.',
        'paymentMethod.required' => 'Metode pembayaran wajib dipilih.',
        'agreeToTerms.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
        'paymentProof.required' => 'Bukti pembayaran wajib diupload untuk metode manual.',
        'paymentProof.file' => 'File bukti pembayaran tidak valid.',
        'paymentProof.mimes' => 'Bukti pembayaran harus berformat JPG, JPEG, PNG, atau PDF.',
        'paymentProof.max' => 'Ukuran file bukti pembayaran maksimal 2MB.',
    ];

    public function mount($slug, $variant_id = null)
    {
        $this->product = Product::with('product_variants')->where('slug', $slug)->firstOrFail();
        $this->settings = Setting::first();
        $this->categories = Category::take(4)->get();
        $this->paymentMethods = PaymentMethod::active()->get();
        $this->paymentMidtrans = $this->settings->payment_gateway;

        // Handle variant selection from route parameter
        if ($variant_id) {
            $this->selectedVariantId = $variant_id;
            $this->selectedVariant = $this->product->product_variants->find($variant_id);

            if(!$this->selectedVariant){
                $this->selectedVariant = $this->product->product_variants->first();
                $this->selectedVariantId = $this->selectedVariant->id;
            }
        } else {
            if ($this->product->product_variants->isNotEmpty()) {
                $this->selectedVariant = $this->product->product_variants->first();
                $this->selectedVariantId = $this->selectedVariant->id;
            }
        }
    }

    public function updatedPaymentMethod()
    {
        $this->showTransferGuide = $this->paymentMethod === 'manual';
        $this->showPaymentProofUpload = $this->paymentMethod === 'midtrans';
        $this->showServiceFee = $this->paymentMethod === 'midtrans';

        // Reset payment proof when switching payment methods
        if ($this->paymentMethod !== 'midtrans') {
            $this->paymentProof = null;
            $this->serviceFee = 0;
        }else{
            $this->serviceFee = $this->settings->service_fee_midtrans;
        }
    }


    public function updatedPhone()
    {
        if (!empty($this->phone) && !str_starts_with($this->phone, '+62')) {
            if (str_starts_with($this->phone, '0')) {
                $this->phone = '+62' . substr($this->phone, 1);
            } elseif (str_starts_with($this->phone, '62')) {
                $this->phone = '+' . $this->phone;
            } elseif (is_numeric($this->phone)) {
                $this->phone = '+62' . $this->phone;
            }
        }
    }

    public function checkout()
    {
        if ($this->paymentMethod === 'manual') {
            $this->rules['paymentProof'] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
        }

        $this->validate();

        try {
            $orderData = [
                'product_id' => $this->product->id,
                'product_name' => $this->product->name,
                'product_variant_id' => $this->selectedVariantId,
                'product_variant_name' => $this->selectedVariant->variant_name,
                'product_price' => $this->selectedVariant->price,
                'product_discount' => $this->selectedVariant->discount_price,
                'voucher_id' => $this->appliedVoucher ? $this->appliedVoucher->id : null,
                'voucher_code' => $this->appliedVoucher ? $this->appliedVoucher->code : null,
                'voucher_discount' => $this->discount,
                'total_amount' => $this->total,
                'customer_name' => $this->fullName,
                'customer_email' => $this->email,
                'customer_phone' => $this->phone,
                'payment_type' => $this->paymentMethod,
            ];

            if ($this->paymentMethod === 'manual') {
                $paymentProofPath = null;
                if ($this->paymentProof) {
                    $paymentProofPath = 'payment-proofs/' . time() . '_' . $this->paymentProof->getClientOriginalName();
                }

                $orderData['payment_proof'] = $paymentProofPath;
                $orderData['status'] = 'pending_approval';
                $orderData['payment_status'] = 'unpaid';

                $order = Order::create($orderData);

                if ($this->paymentProof && $paymentProofPath && $order) {
                    $this->paymentProof->storeAs('payment-proofs', basename($paymentProofPath), 'local');
                }

                if ($this->appliedVoucher) {
                    $this->appliedVoucher->incrementUsage();
                }

                if ($order && $this->settings->whatsapp_notification) {
                    $this->sendNotifWhatsapp($order,$this->settings->whatsapp_number_notification);
                }

                $this->reset(['fullName', 'email', 'phone', 'paymentMethod', 'agreeToTerms', 'voucherCode', 'appliedVoucher', 'discount', 'voucherMessage', 'voucherApplied', 'paymentProof', 'selectedVariantId', 'selectedVariant']);

                return redirect()->route('order.pending', $order->token);
            } else {
                $orderData['service_fee_midtrans'] = $this->settings->service_fee_midtrans;
                $orderData['total_amount'] = $this->total;
                return $this->processMidtransPayment($orderData);
            }
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi. ' . $e->getMessage());
        }
    }

    private function processMidtransPayment($orderData)
    {
        try {
            $paymentService = app(PaymentService::class);
            $paymentResult = $paymentService->createPayment($orderData);
            $this->dispatch('initiateMidtransPayment', snapToken: $paymentResult['snap_token']);
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal memproses pembayaran Midtrans: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    private function sendNotifWhatsapp($order,$number)
    {
        $notificationService = app(NotificationWhatsappService::class);
        $message = "*Halo Admin👋,*\n\n";
        $message .= "*Ada pesanan baru yang memerlukan persetujuan:*\n\n";
        $message .= "Nomor Pesanan: *" . $order->order_number . "*\n";
        $message .= "Nama Produk: *" . $order->product_name . "*\n";
        $message .= "Variasi Produk: *" . $order->product_variant_name . "*\n";
        $message .= "Harga Produk: *" . $this->formatPrice($order->product_price) . "*\n";
        if ($order->product_discount > 0) {
            $message .= "Harga Diskon: *" . $this->formatPrice($order->product_discount) . "*\n";
        }
        if ($order->voucher_discount > 0) {
            $message .= "Diskon Voucher: *" . $this->formatPrice($order->voucher_discount) . "*\n";
            $message .= "Kode Voucher: *" . $order->voucher_code . "*\n";
        }
        $message .= "Total Pembayaran: *" . $this->formatPrice($order->total_amount) . "*\n\n";
        $message .= "*Detail Pelanggan:*\n";
        $message .= "Nama: *" . $order->customer_name . "*\n";
        $message .= "Email: *" . $order->customer_email . "*\n";
        $message .= "Telepon: *" . $order->customer_phone . "*\n\n";
        $message .= "*Mohon segera ditindak lanjuti. Terima kasih.*\n\n";
        $message .= "*Cek Pesanan: " . env('APP_URL') . "*";

        $notificationService->sendWhatsapp($message, $number);
    }

    public function formatPrice($price)
    {
        return 'Rp ' . number_format($price, 0, ',', '.');
    }

    public function applyVoucher()
    {
        $this->resetVoucherState();

        if (empty($this->voucherCode)) {
            $this->voucherMessage = 'Masukkan kode voucher terlebih dahulu.';
            return;
        }

        $voucher = Voucher::where('code', strtoupper($this->voucherCode))
            ->active()
            ->valid()
            ->available()
            ->first();

        if (!$voucher || !$voucher->canBeUsed()) {
            $this->voucherMessage = 'Kode voucher tidak valid.';
            return;
        }


        $this->appliedVoucher = $voucher;
        $this->calculateDiscount();
        $this->voucherApplied = true;
    }

    public function removeVoucher()
    {
        $this->resetVoucherState();
        $this->voucherCode = '';
    }

    private function resetVoucherState()
    {
        $this->appliedVoucher = null;
        $this->discount = 0;
        $this->voucherApplied = false;
        $this->voucherMessage = '';
    }

       private function calculateDiscount()
    {
        if (!$this->appliedVoucher) {
            $this->discount = 0;
            return;
        }

        // Use selected variant price if available, otherwise use product price
        if ($this->selectedVariant) {
            $productPrice = $this->selectedVariant->discount_price ? $this->selectedVariant->discount_price : $this->selectedVariant->price;
        } else {
            $productPrice = $this->product->discount_price ? $this->product->discount_price : $this->product->price;
        }

        if ($this->appliedVoucher->type === 'percentage') {
            $this->discount = ($productPrice * $this->appliedVoucher->value) / 100;
        } else {
            $this->discount = min($this->appliedVoucher->value, $productPrice);
        }
    }

    public function getTotalProperty()
    {
        // Use selected variant price if available, otherwise use product price
        if ($this->selectedVariant) {
            if ($this->selectedVariant->hasDiscount()) {
                return $this->selectedVariant->discount_price - $this->discount + $this->serviceFee;
            }
            return $this->selectedVariant->price - $this->discount + $this->serviceFee;
        } else {
            if ($this->product->hasDiscount()) {
                return $this->product->discount_price - $this->discount + $this->serviceFee;
            }
            return $this->product->price - $this->discount + $this->serviceFee;
        }
    }

    public function getDiscountPercentage()
    {
        // Use selected variant discount if available, otherwise use product discount
        if ($this->selectedVariant) {
            if (!$this->selectedVariant->hasDiscount()) {
                return 0;
            }
            return round((($this->selectedVariant->price - $this->selectedVariant->discount_price) / $this->selectedVariant->price) * 100);
        } else {
            if (!$this->product->hasDiscount()) {
                return 0;
            }
            return round((($this->product->price - $this->product->discount_price) / $this->product->price) * 100);
        }
    }

    public function getCurrentPrice()
    {
        return $this->selectedVariant ? $this->selectedVariant->price : $this->product->price;
    }

    public function getCurrentDiscountPrice()
    {
        return $this->selectedVariant ? $this->selectedVariant->discount_price : $this->product->discount_price;
    }

    public function hasCurrentDiscount()
    {
        return $this->selectedVariant ? $this->selectedVariant->hasDiscount() : $this->product->hasDiscount();
    }

    public function render()
    {
        return view('livewire.checkout-page')
            ->layout('layouts.app', [
                'setting' => $this->settings,
                'categories' => $this->categories,
            ])
            ->title('Checkout - ' . $this->product->name);
    }
}
