<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Address;
use App\Models\OrderItem;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Unicodeveloper\Paystack\Facades\Paystack;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::instance('cart')->content();
        return view('cart', compact('items'));
    }

    public function add_to_cart(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        Cart::instance('cart')->add($request->id, $request->name, $request->quantity, $request->price)
            ->associate('App\Models\Product');
        
        \Log::info('Added to cart: ', ['id' => $request->id, 'name' => $request->name, 'quantity' => $request->quantity]);

        return redirect()->back()->with('success', 'Item added to cart!');
    }

    public function increase_cart_quantity($rowId)
    {
        $product = Cart::instance('cart')->get($rowId);
        if (!$product) {
            \Log::warning('Cart item not found: ', ['rowId' => $rowId]);
            return redirect()->back()->with('error', 'Item not found in cart.');
        }

        Cart::instance('cart')->update($rowId, $product->qty + 1);
        \Log::info('Increased cart quantity: ', ['rowId' => $rowId, 'new_qty' => $product->qty + 1]);

        return redirect()->back()->with('success', 'Quantity updated!');
    }

    public function decrease_cart_quantity($rowId)
    {
        $product = Cart::instance('cart')->get($rowId);
        if (!$product) {
            \Log::warning('Cart item not found: ', ['rowId' => $rowId]);
            return redirect()->back()->with('error', 'Item not found in cart.');
        }

        $newQty = $product->qty - 1;
        if ($newQty < 1) {
            Cart::instance('cart')->remove($rowId);
            \Log::info('Removed item from cart (quantity zero): ', ['rowId' => $rowId]);
            return redirect()->back()->with('success', 'Item removed from cart.');
        }

        Cart::instance('cart')->update($rowId, $newQty);
        \Log::info('Decreased cart quantity: ', ['rowId' => $rowId, 'new_qty' => $newQty]);

        return redirect()->back()->with('success', 'Quantity updated!');
    }

    public function remove_item($rowId)
    {
        if (!Cart::instance('cart')->get($rowId)) {
            \Log::warning('Cart item not found for removal: ', ['rowId' => $rowId]);
            return redirect()->back()->with('error', 'Item not found in cart.');
        }

        Cart::instance('cart')->remove($rowId);
        \Log::info('Removed item from cart: ', ['rowId' => $rowId]);

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    public function empty_cart()
    {
        Cart::instance('cart')->destroy();
        Session::forget(['coupon', 'discounts', 'checkout', 'paystack_checkout']);
        \Log::info('Cart emptied and sessions cleared');

        return redirect()->back()->with('success', 'Cart cleared!');
    }

   public function apply_coupon_code(Request $request)
   {
        $request->validate([
            'coupon_code' => 'required|string',
        ]);

        // Clean the coupon code
        $couponCode = trim($request->coupon_code);
        
        // Get cart subtotal and remove commas before converting to float
        $cartSubtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
        
        \Log::info('Coupon application attempt', [
            'code' => $couponCode,
            'cart_subtotal' => $cartSubtotal,
            'raw_subtotal' => Cart::instance('cart')->subtotal()
        ]);

        $coupon = Coupon::where('code', $couponCode)
            ->where('expiry_date', '>=', Carbon::today())
            ->where('cart_value', '<=', $cartSubtotal)
            ->first();

        if (!$coupon) {
            // Debug logging
            $allCoupons = Coupon::where('code', $couponCode)->get();
            foreach ($allCoupons as $c) {
                \Log::info('Found coupon but failed validation', [
                    'code' => $c->code,
                    'expiry_date' => $c->expiry_date,
                    'cart_value_required' => $c->cart_value,
                    'current_cart_value' => $cartSubtotal,
                    'is_expired' => $c->expiry_date < Carbon::today(),
                    'cart_too_low' => $c->cart_value > $cartSubtotal
                ]);
            }
            
            return redirect()->back()->with('error', 'Invalid coupon code or minimum cart value not met!');
        }

        // Store coupon in session
        Session::put('coupon', [
            'code' => $coupon->code,
            'type' => $coupon->type,
            'value' => $coupon->value,
            'cart_value' => $coupon->cart_value,
        ]);

        // Calculate discount immediately
        $this->calculateDiscount();
        
        \Log::info('Coupon applied successfully', [
            'coupon' => Session::get('coupon'),
            'discounts' => Session::get('discounts')
        ]);

        return redirect()->back()->with('success', 'Coupon applied successfully!');
    }

    public function calculateDiscount()
    {
        if (!Session::has('coupon')) {
            \Log::info('calculateDiscount: No coupon in session');
            return;
        }

        // Get raw values and remove commas
        $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
        $currentTax = floatval(str_replace(',', '', Cart::instance('cart')->tax()));
        
        \Log::info('calculateDiscount: Starting calculation', [
            'subtotal' => $subtotal,
            'current_tax' => $currentTax,
            'coupon' => Session::get('coupon')
        ]);

        $coupon = Session::get('coupon');
        
        // Calculate discount amount
        if ($coupon['type'] === 'fixed') {
            $discount = floatval($coupon['value']);
        } else { // percentage
            $discount = ($subtotal * floatval($coupon['value'])) / 100;
        }
        
        // Make sure discount doesn't exceed subtotal
        $discount = min($discount, $subtotal);
        
        // Calculate new values after discount
        $subtotalAfterDiscount = $subtotal - $discount;
        
        // Calculate tax on the discounted amount
        // Get tax rate from config (default to 7.5% for Nigeria)
        $taxRate = config('cart.tax', 7.5);
        $taxAfterDiscount = ($subtotalAfterDiscount * $taxRate) / 100;
        
        $totalAfterDiscount = $subtotalAfterDiscount + $taxAfterDiscount;

        // Store calculated values in session
        Session::put('discounts', [
            'discount' => number_format($discount, 2, '.', ''),
            'subtotal' => number_format($subtotalAfterDiscount, 2, '.', ''),
            'tax' => number_format($taxAfterDiscount, 2, '.', ''),
            'total' => number_format($totalAfterDiscount, 2, '.', ''),
        ]);

        \Log::info('calculateDiscount: Calculation complete', [
            'original_subtotal' => $subtotal,
            'discount_amount' => $discount,
            'discount_type' => $coupon['type'],
            'discount_value' => $coupon['value'],
            'tax_rate' => $taxRate,
            'final_values' => Session::get('discounts')
        ]);
    }

    public function remove_coupon_code()
    {
        Session::forget(['coupon', 'discounts']);
        \Log::info('Coupon removed from session');

        return redirect()->back()->with('success', 'Coupon removed!');
    }


    // public function apply_coupon_code(Request $request)
    // {
    //     $request->validate([
    //         'coupon_code' => 'required|string',
    //     ]);

    //     $coupon = Coupon::where('code', $request->coupon_code)
    //         ->where('expiry_date', '>=', Carbon::today())
    //         ->where('cart_value', '<=', floatval(Cart::instance('cart')->subtotal()))
    //         ->first();

    //     if (!$coupon) {
    //         \Log::warning('Invalid coupon code: ', ['code' => $request->coupon_code]);
    //         return redirect()->back()->with('error', 'Invalid coupon code!');
    //     }

    //     Session::put('coupon', [
    //         'code' => $coupon->code,
    //         'type' => $coupon->type,
    //         'value' => $coupon->value,
    //         'cart_value' => $coupon->cart_value,
    //     ]);

    //     $this->calculateDiscount();
    //     \Log::info('Coupon applied: ', Session::get('coupon'));

    //     return redirect()->back()->with('success', 'Coupon applied successfully!');
    // }

    // public function calculateDiscount()
    // {
    //     if (!Session::has('coupon')) {
    //         return;
    //     }

    //     $subtotal = floatval(Cart::instance('cart')->subtotal());
    //     $discount = Session::get('coupon')['type'] === 'fixed'
    //         ? floatval(Session::get('coupon')['value'])
    //         : ($subtotal * floatval(Session::get('coupon')['value'])) / 100;

    //     $subtotalAfterDiscount = $subtotal - $discount;
    //     $taxAfterDiscount = ($subtotalAfterDiscount * config('cart.tax', 0)) / 100;
    //     $totalAfterDiscount = $subtotalAfterDiscount + $taxAfterDiscount;

    //     Session::put('discounts', [
    //         'discount' => number_format($discount, 2, '.', ''),
    //         'subtotal' => number_format($subtotalAfterDiscount, 2, '.', ''),
    //         'tax' => number_format($taxAfterDiscount, 2, '.', ''),
    //         'total' => number_format($totalAfterDiscount, 2, '.', ''),
    //     ]);

    //     \Log::info('Discount calculated: ', Session::get('discounts'));
    // }

    // public function remove_coupon_code()
    // {
    //     Session::forget(['coupon', 'discounts']);
    //     \Log::info('Coupon removed');

    //     return redirect()->back()->with('success', 'Coupon removed!');
    // }

    public function checkout()
    {
        if (!Auth::check()) {
            \Log::info('Unauthenticated user attempted to access checkout');
            return redirect()->route('login')->with('error', 'Please log in to proceed to checkout.');
        }

        if (Cart::instance('cart')->count() <= 0) {
            \Log::warning('Checkout attempted with empty cart');
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $address = Address::where('user_id', Auth::user()->id)->where('isdefault', 1)->first();
        \Log::info('Checkout page loaded', ['user_id' => Auth::user()->id, 'address' => $address ? $address->toArray() : null]);

        return view('checkout', compact('address'));
    }

    // public function place_an_order(Request $request)
    // {
    //     if (!Auth::check()) {
    //         \Log::info('Unauthenticated user attempted to place order');
    //         return redirect()->route('login')->with('error', 'Please log in to place an order.');
    //     }

    //     if (Cart::instance('cart')->count() <= 0) {
    //         \Log::warning('Order placement attempted with empty cart');
    //         return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
    //     }

    //     $validated = $request->validate([
    //         'name' => 'required|string|max:100',
    //         'email' => 'required|email|max:255',
    //         'phone' => 'required|string|max:20',
    //         'zip' => 'required|string',
    //         'state' => 'required|string',
    //         'city' => 'required|string',
    //         'address' => 'required|string',
    //         'locality' => 'required|string',
    //         'landmark' => 'nullable|string',
    //     ]);

    //     $user = Auth::user();

    //     // Create or update default address
    //     $address = Address::updateOrCreate(
    //         ['user_id' => $user->id, 'isdefault' => true],
    //         array_merge($validated, [
    //             'country' => 'NG',
    //             'isdefault' => true,
    //         ])
    //     );

    //     // Save session data
    //     Session::put('paystack_checkout', [
    //         'address_id' => $address->id,
    //         'cart' => Cart::instance('cart')->content()->toArray(),
    //     ]);

    //     $this->setAmountForCheckout();

    //     \Log::info('Order placement session data:', [
    //         'paystack_checkout' => Session::get('paystack_checkout'),
    //         'checkout' => Session::get('checkout'),
    //     ]);

    //     return redirect()->route('paystack.redirect');
    // }

    // public function setAmountForCheckout()
    // {
    //     if (Cart::instance('cart')->count() <= 0) {
    //         \Log::warning('setAmountForCheckout: Cart is empty');
    //         Session::forget('checkout');
    //         return;
    //     }

    //     $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
    //     $tax = floatval(str_replace(',', '', Cart::instance('cart')->tax()));
    //     $total = floatval(str_replace(',', '', Cart::instance('cart')->total()));

    //     if (Session::has('coupon')) {
    //         $discounts = Session::get('discounts');
    //         Session::put('checkout', [
    //             'discount' => floatval($discounts['discount']),
    //             'subtotal' => floatval($discounts['subtotal']),
    //             'tax' => floatval($discounts['tax']),
    //             'total' => floatval($discounts['total']),
    //         ]);
    //     } else {
    //         Session::put('checkout', [
    //             'discount' => 0,
    //             'subtotal' => number_format($subtotal, 2, '.', ''),
    //             'tax' => number_format($tax, 2, '.', ''),
    //             'total' => number_format($total, 2, '.', ''),
    //         ]);
    //     }

    //     \Log::info('Checkout session set:', Session::get('checkout'));
    // }

    // public function redirectToGateway(Request $request)
    // {
    //     if (!Auth::check()) {
    //         \Log::info('Unauthenticated user attempted to access Paystack redirect');
    //         return redirect()->route('login')->with('error', 'Please log in to proceed with payment.');
    //     }

    //     $user = Auth::user();
    //     $checkout = Session::get('checkout');

    //     \Log::info('redirectToGateway: Checkout session:', $checkout);

    //     if (!$checkout) {
    //         \Log::error('redirectToGateway: Checkout session missing');
    //         return redirect()->route('cart.checkout')->with('error', 'Session expired. Please try again.');
    //     }

    //     $totalAmount = floatval(str_replace(',', '', $checkout['total'])) * 100;

    //     $paystackParams = [
    //         'email' => $user->email,
    //         'amount' => (int) $totalAmount,
    //         'reference' => Paystack::genTranxRef(),
    //         'currency' => 'NGN',
    //         'callback_url' => route('paystack.callback'),
    //     ];

    //     \Log::info('Paystack parameters:', $paystackParams);

    //     try {
    //         $authorizationUrl = Paystack::getAuthorizationUrl($paystackParams);
    //         \Log::info('Paystack authorization URL: ' . $authorizationUrl->url);
    //         return $authorizationUrl->redirectNow();
    //     } catch (\Exception $e) {
    //         \Log::error('Paystack Redirect Error: ' . $e->getMessage());
    //         return redirect()->route('cart.checkout')->with('error', 'Unable to start transaction: ' . (config('app.env') === 'local' ? $e->getMessage() : 'Please try again.'));
    //     }
    // }
    public function place_an_order(Request $request)
    {
        \Log::info('place_an_order: Method called', ['request' => $request->all(), 'user_id' => Auth::id()]);

        if (!Auth::check()) {
            \Log::info('place_an_order: Unauthenticated user');
            return redirect()->route('login')->with('error', 'Please log in to place an order.');
        }

        if (Cart::instance('cart')->count() <= 0) {
            \Log::warning('place_an_order: Cart is empty');
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'zip' => 'required|string',
                'state' => 'required|string',
                'city' => 'required|string',
                'address' => 'required|string',
                'locality' => 'required|string',
                'landmark' => 'nullable|string',
            ], [], [
                'name' => 'Full Name',
                'email' => 'Email Address',
                'phone' => 'Phone Number',
                'zip' => 'Zipcode',
                'state' => 'State',
                'city' => 'Town/City',
                'address' => 'House No, Building Name',
                'locality' => 'Road Name, Area, Colony',
                'landmark' => 'Landmark',
            ]);

            $user = Auth::user();

            $address = Address::updateOrCreate(
                ['user_id' => $user->id, 'isdefault' => true],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'zip' => $validated['zip'],
                    'state' => $validated['state'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'locality' => $validated['locality'],
                    'landmark' => $validated['landmark'],
                    'country' => 'NG',
                    'isdefault' => true,
                    'type' => 'home',
                ]
            );

            \Log::info('place_an_order: Address saved', ['address_id' => $address->id]);

            Session::put('paystack_checkout', [
                'address_id' => $address->id,
                'cart' => Cart::instance('cart')->content()->toArray(),
                'email' => $validated['email'],
            ]);

            \Log::info('place_an_order: Before setAmountForCheckout');
            $this->setAmountForCheckout();
            \Log::info('place_an_order: After setAmountForCheckout');

            \Log::info('place_an_order: Session data set', [
                'paystack_checkout' => Session::get('paystack_checkout'),
                'checkout' => Session::get('checkout'),
            ]);

            Session::save();

            \Log::info('place_an_order: Before redirect to paystack.redirect');
            return redirect()->route('paystack.redirect')->with('success', 'Order submitted, proceeding to payment.');
        } catch (\Exception $e) {
            \Log::error('place_an_order: Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return redirect()->route('cart.checkout')->with('error', 'Failed to process order: ' . (config('app.env') === 'local' ? $e->getMessage() : 'Please try again.'));
        }
    }

    public function setAmountForCheckout()
    {
        \Log::info('setAmountForCheckout: Method called');

        if (Cart::instance('cart')->count() <= 0) {
            \Log::warning('setAmountForCheckout: Cart is empty');
            Session::forget('checkout');
            return;
        }

        $subtotal = floatval(str_replace(',', '', Cart::instance('cart')->subtotal()));
        $tax = floatval(str_replace(',', '', Cart::instance('cart')->tax()));
        $total = floatval(str_replace(',', '', Cart::instance('cart')->total()));

        \Log::info('setAmountForCheckout: Raw cart values', [
            'subtotal' => Cart::instance('cart')->subtotal(),
            'tax' => Cart::instance('cart')->tax(),
            'total' => Cart::instance('cart')->total(),
        ]);

        if ($subtotal <= 0 || $tax < 0 || $total <= 0) {
            \Log::error('setAmountForCheckout: Invalid cart values', [
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);
            Session::forget('checkout');
            return;
        }

        if (Session::has('coupon')) {
            $discounts = Session::get('discounts');
            Session::put('checkout', [
                'discount' => floatval($discounts['discount']),
                'subtotal' => floatval($discounts['subtotal']),
                'tax' => floatval($discounts['tax']),
                'total' => floatval($discounts['total']),
            ]);
        } else {
            Session::put('checkout', [
                'discount' => 0,
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'tax' => number_format($tax, 2, '.', ''),
                'total' => number_format($total, 2, '.', ''),
            ]);
        }

        \Log::info('setAmountForCheckout: Checkout session set', ['checkout' => Session::get('checkout')]);
    }

    public function redirectToGateway(Request $request)
    {
        \Log::info('redirectToGateway: Method called', ['user_id' => Auth::id()]);

        if (!Auth::check()) {
            \Log::info('redirectToGateway: Unauthenticated user');
            return redirect()->route('login')->with('error', 'Please log in to proceed with payment.');
        }

        $user = Auth::user();
        $checkout = Session::get('checkout');
        $paystackCheckout = Session::get('paystack_checkout');

        \Log::info('redirectToGateway: Session data', [
            'checkout' => $checkout,
            'paystack_checkout' => $paystackCheckout,
        ]);

        if (!$checkout || !$paystackCheckout) {
            \Log::error('redirectToGateway: Missing session data', [
                'checkout_exists' => !empty($checkout),
                'paystack_checkout_exists' => !empty($paystackCheckout),
            ]);
            return redirect()->route('cart.checkout')->with('error', 'Session expired. Please try again.');
        }

        $totalAmount = floatval(str_replace(',', '', $checkout['total'])) * 100;

        if ($totalAmount <= 0) {
            \Log::error('redirectToGateway: Invalid total amount', ['total' => $totalAmount]);
            return redirect()->route('cart.checkout')->with('error', 'Invalid cart total. Please try again.');
        }

        $paystackParams = [
            'email' => $paystackCheckout['email'] ?? $user->email,
            'amount' => (int) $totalAmount,
            'reference' => Paystack::genTranxRef(),
            'currency' => 'NGN',
            'callback_url' => route('paystack.callback'),
        ];

        \Log::info('redirectToGateway: Paystack parameters', $paystackParams);

        try {
            $authorizationUrl = Paystack::getAuthorizationUrl($paystackParams);
            \Log::info('redirectToGateway: Paystack authorization URL', ['url' => $authorizationUrl->url]);
            return $authorizationUrl->redirectNow();
        } catch (\Exception $e) {
            \Log::error('redirectToGateway: Paystack Redirect Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return redirect()->route('cart.checkout')->with('error', 'Unable to start transaction: ' . (config('app.env') === 'local' ? $e->getMessage() : 'Please try again.'));
        }
    }
    public function handleGatewayCallback()
    {
        if (!Session::has('paystack_checkout')) {
            \Log::error('handleGatewayCallback: paystack_checkout session missing');
            return redirect()->route('cart.checkout')->with('error', 'Session expired. Please try again.');
        }

        try {
            $paymentDetails = Paystack::getPaymentData();
            $status = $paymentDetails['data']['status'] ?? 'failed';

            \Log::info('Paystack payment response: ', $paymentDetails);

            if ($status !== 'success') {
                \Log::error('Paystack payment failed: ', ['status' => $status]);
                return redirect()->route('cart.checkout')->with('error', 'Payment was not successful or was cancelled.');
            }

            $user = Auth::user();
            $sessionData = Session::get('paystack_checkout');
            $address = Address::findOrFail($sessionData['address_id']);

            $this->setAmountForCheckout();
            $checkout = Session::get('checkout');

            // Create Order
            $order = new Order();
            $order->user_id = $user->id;
            $order->subtotal = $checkout['subtotal'];
            $order->discount = $checkout['discount'];
            $order->tax = $checkout['tax'];
            $order->total = $checkout['total'];
            $order->name = $address->name;
            $order->phone = $address->phone;
            $order->locality = $address->locality;
            $order->address = $address->address;
            $order->city = $address->city;
            $order->state = $address->state;
            $order->country = $address->country;
            $order->landmark = $address->landmark;
            $order->zip = $address->zip;
            $order->payment_status = 'paid';
            $order->status = 'processing';
            $order->save();
            // Save transaction
            $transaction = new Transaction();
            $transaction->user_id = $user->id;
            $transaction->order_id = $order->id;
            $transaction->mode = 'paystack';
            $transaction->status = 'approved';
            $transaction->payment_reference = $paymentDetails['data']['reference'];
            $transaction->save();
            
            // Save order items
            foreach ($sessionData['cart'] as $item) {
                $orderItem = new OrderItem();
                $orderItem->product_id = $item['id'];
                $orderItem->order_id = $order->id;
                $orderItem->price = $item['price'];
                $orderItem->quantity = $item['qty'];
                $orderItem->save();
            }


            \Log::info('Order created successfully: ', ['order_id' => $order->id, 'reference' => $paymentDetails['data']['reference']]);

            // Clear cart and sessions
            Cart::instance('cart')->destroy();
            Session::forget(['checkout', 'coupon', 'discounts', 'paystack_checkout']);
            Session::put('order_id', $order->id);

            return redirect()->route('cart.order.confirmation', ['order_id' => $order->id])
                ->with('success', 'Payment successful!');
        } catch (\Exception $e) {
            \Log::error('Paystack Callback Error: ' . $e->getMessage());
            return redirect()->route('cart.checkout')->with('error', 'Payment processing failed: ' . (config('app.env') === 'local' ? $e->getMessage() : 'Please try again.'));
        }
    }

    public function order_confirmation($order_id = null)
    {
        $orderId = $order_id ?? Session::get('order_id');

        if (!$orderId) {
            \Log::warning('Order confirmation accessed without order_id');
            return redirect()->route('cart.checkout')->with('error', 'No order found.');
        }

        $order = Order::find($orderId);
        if (!$order) {
            \Log::warning('Order not found: ', ['order_id' => $orderId]);
            return redirect()->route('cart.checkout')->with('error', 'No order found.');
        }

        \Log::info('Order confirmation displayed: ', ['order_id' => $orderId]);

        return view('order-confirmation', compact('order'));
    }
}