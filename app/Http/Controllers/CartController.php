<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function placeOrder()
    {
        $cart = Cart::where('user_id', Auth::id())->get();

        foreach ($cart as $item) {
            $food = Food::find($item->food_id);

            Order::create([

                'user_id' => Auth::id(),

                'food_name' => $food->title,

                'quantity' => $item->quantity,

                'price' => $food->price,

                'status' => 'Pending',

            ]);
        }

        // order ke baad cart empty
        Cart::where('user_id', Auth::id())->delete();

        return redirect()->back()
        ->with('message', 'Order Placed Successfully');
    }

public function approve($id)
{
    $order = Order::find($id);

    $order->status = 'Approved';

    $order->save();

    return redirect()->back();
}

public function reject($id)
{
    $order = Order::find($id);

    $order->status = 'Rejected';

    $order->save();

    return redirect()->back();
}
}
