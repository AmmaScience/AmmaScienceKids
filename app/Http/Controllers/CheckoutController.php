<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    /**
    * Remove items whose program is inactive, ended, or deleted.
    *
    * @param  array<string, array<string, mixed>>  $cart
    * @return array{0: array<string, array<string, mixed>>, 1: list<string>}
    */
    private function removeUnavailableItems(array $cart): array
    {
        $ids = collect($cart)->pluck('program_id')->filter()->all();
        $programs = Program::whereIn('id', $ids)->get()->keyBy('id');
        $removed = [];

        foreach ($cart as $key => $item) {
            $program = $programs->get($item['program_id'] ?? null);

            if (! $program || ! $program->isPurchasable()) {
                $removed[] = $item['title'] ?? 'Program';
                unset($cart[$key]);
            }
        }
        return [$cart, $removed];
    }
    /**
     * Tampilkan halaman checkout.
     */
    public function index(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (! is_array($cart) || empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Keranjang Anda masih kosong. Silakan pilih program terlebih dahulu.');
        }

        if (! $this->cartQuantitiesAreValid($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Periksa kembali jumlah item di keranjang sebelum checkout.');
        }

        [$cart, $removed] = $this->removeUnavailableItems($cart);
        if ($removed !== []) {
            session()->put('cart', $cart);

            return redirect()->route('cart.index')
                ->with('warning', 'Program berikut sudah berakhir dan dihapus dari keranjang: '.implode(', ', $removed).'.');
        }
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['price'] * $item['quantity']);
        }

        $serviceFee = 0; // Biaya layanan gratis
        $total = $subtotal + $serviceFee;

        $user = auth()->user();

        return view('checkout', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'serviceFee' => $serviceFee,
            'total' => $total,
            'user' => $user,
        ]);
    }

    /**
     * Proses pembuatan pesanan dan simpan ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (! is_array($cart) || empty($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Keranjang Anda masih kosong.');
        }

        if (! $this->cartQuantitiesAreValid($cart)) {
            return redirect()->route('cart.index')->with('warning', 'Periksa kembali jumlah item di keranjang sebelum checkout.');
        }
        
        [$cart, $removed] = $this->removeUnavailableItems($cart);
        if ($removed !== []) {
            session()->put('cart', $cart);

            return redirect()->route('cart.index')
                ->with('warning', 'Program berikut sudah berakhir dan dihapus dari keranjang: '.implode(', ', $removed).'.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:50',
            'customer_email' => 'required|email|max:255',
            'notes' => 'nullable|string|max:1000',
            'payment_method' => 'nullable|in:qris,bank_transfer',
        ]);

        $order = DB::transaction(function () use ($cart, $validated) {
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += ($item['price'] * $item['quantity']);
            }

            $serviceFee = 0;
            $totalAmount = $subtotal + $serviceFee;

            // Generate nomor invoice unik: INV-AMMA-YYYYXXXX
            $year = date('Y');
            $latestOrder = Order::latest('id')->first();
            $nextNumber = $latestOrder ? ($latestOrder->id + 1) : 1;
            $orderNumber = 'INV-AMMA-'.$year.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $order = Order::create([
                'order_number' => $orderNumber,
                'user_id' => auth()->id(),
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'customer_email' => $validated['customer_email'],
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment_method'] ?? 'qris',
                'subtotal' => $subtotal,
                'service_fee' => $serviceFee,
                'total_amount' => $totalAmount,
                'status' => 'menunggu_pembayaran',
                'payment_due_date' => now()->addDays(3),
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'program_id' => $item['program_id'] ?? null,
                    'item_name' => $item['title'],
                    'item_category' => $item['category'] ?? 'Program Sains',
                    'item_image' => $item['image'] ?? null,
                    'item_subtitle' => $item['subtitle'] ?? null,
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            session()->forget('cart');

            return $order;
        });
        session()->push('my_orders', $order->id);

        return redirect()->route('invoice.show', $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Tampilkan nota / invoice pesanan.
     */
    public function invoice(int $id): View
    {
        $order = Order::with('items')->findOrFail($id);
        $user = auth()->user();

        $canView = in_array($order->id, session('my_orders', []), true)
            || ($user && $order->user_id === $user->id)
            || ($user && $user->hasRole('admin'));

        abort_unless($canView, 404);

        return view('invoice', [
            'order' => $order,
        ]);
    }

    /**
     * Ensure stale session carts cannot bypass the per-item quantity limit.
     *
     * @param  array<string, array<string, mixed>>  $cart
     */
    private function cartQuantitiesAreValid(array $cart): bool
    {
        $maxItemQuantity = (int) config('cart.max_item_quantity');

        foreach ($cart as $item) {
            $quantity = is_array($item) && isset($item['quantity'])
                ? filter_var($item['quantity'], FILTER_VALIDATE_INT)
                : false;

            if ($quantity === false || $quantity < 1 || $quantity > $maxItemQuantity) {
                return false;
            }
        }

        return true;
    }
}
