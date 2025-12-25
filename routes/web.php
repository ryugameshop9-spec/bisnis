<?php

use App\Models\Order;
use App\Livewire\HomePage;
use App\Livewire\GuidePage;
use App\Livewire\TermsPage;
use App\Livewire\ProductPage;
use App\Livewire\CheckoutPage;
use App\Livewire\OrderPending;
use App\Livewire\ProductDetail;
use App\Livewire\PaymentSuccess;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\CheckoutMidtrans;

// Homepage Route
Route::get('/', HomePage::class)->name('home');

// Products Route
Route::get('/products', ProductPage::class)->name('products');

// Product Detail Route
Route::get('/products/{slug}', ProductDetail::class)->name('product.detail');

// Guide Route
Route::get('/panduan', GuidePage::class)->name('guide');

// Terms and Conditions Route
Route::get('/syarat-ketentuan', TermsPage::class)->name('terms');

// Checkout Route
Route::get('/checkout/{slug}/{variant_id?}', CheckoutPage::class)->name('checkout');

// Order Pending Route
Route::get('/order-pending/{token}', OrderPending::class)->name('order.pending');
 
// Payment Success Page
Route::get('/payment/success/{token}', PaymentSuccess::class)->name('payment.success');

// Admin Payment Proof Route
Route::get('/admin/payment-proof/{token}', function (string $token) {
    try {
        $order = Order::where('token', $token)->firstOrFail();

        if (!auth()->check()) {
            return redirect()->route('home');
        }
        return Storage::disk('local')->response($order->payment_proof);
    } catch (\Exception $e) {
        return redirect()->route('home');
    }
})->name('payment-proof.show');

// Notification Midtrans
Route::post('/payment/midtrans/notification', [CheckoutMidtrans::class, 'paymentMidtransNotification'])->name('payment.midtrans.notification'); 

// Fallback route for any undefined routes
Route::fallback(function () {
    return redirect()->route('home');
});
