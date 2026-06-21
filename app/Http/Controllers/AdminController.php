<?php

namespace App\Http\Controllers;

use App\Models\Food;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Notification;

class AdminController extends Controller
{
  public function orders(Request $request)
{
    $orders = Order::with('user');


    if($request->search)
    {
        $search = $request->search;

        $orders = $orders->whereHas('user', function($query) use ($search) {
            $query->where('name', 'LIKE', '%'.$search.'%')
                  ->orWhere('email', 'LIKE', '%'.$search.'%');
        });
    }


    $orders = $orders->latest()->get();


    return view('admin.orders', compact('orders'));
}

    public function users()
    {
        $users = User::all();

        return view('admin.users', compact('users'));
    }

    public function delete_user($id)
    {
        $user = User::find($id);

        if (! $user) {
            return redirect()->back()->with('message', 'User Not Found');
        }

        // Admin delete not allowed
        if ($user->usertype == 1) {
            return redirect()->back()->with('message', 'Admin Cannot Be Deleted');
        }

        $user->delete();

        return redirect()->back()->with('message', 'User Deleted Successfully');
    }

    public function food()
    {
        return view('admin.food');
    }

    public function upload_food(Request $request)
    {
        $food = new Food();

        $food->title = $request->title;
        $food->price = $request->price;
        $food->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $imagename = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('foodimage'), $imagename);

            $food->image = $imagename;
        }

        $food->save();

        return redirect('/view_food')
        ->with('message', 'Food Added Successfully');
    }

    public function view_food()
    {
        $data = Food::all();

        return view('admin.view_food', compact('data'));
    }

    public function delete_food($id)
    {
        $food = Food::find($id);

        if ($food) {
            $food->delete();
        }

        return redirect()->back()->with('message', 'Food Deleted Successfully');
    }

    public function update_food($id)
    {
        $food = Food::find($id);

        return view('admin.update_food', compact('food'));
    }

    public function update_food_data(Request $request, $id)
    {
        $food = Food::find($id);

        $food->title = $request->title;
        $food->price = $request->price;
        $food->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->image;

            $imagename = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('foodimage'), $imagename);

            $food->image = $imagename;
        }

        $food->save();

        return redirect('/view_food')
            ->with('message', 'Food Updated Successfully');
    }




public function approve($id)
{

    $order = Order::find($id);


    $order->status = "Approved";

    $order->save();



    Notification::create([

        'user_id' => $order->user_id,

        'message' => 'Your order is approved. Your food will arrive within 30 minutes.'

    ]);



    return redirect()->back()
    ->with('message','Order Approved Successfully');

}

   public function reject($id)
{

    $order = Order::find($id);


    $order->status = "Rejected";

    $order->save();



    Notification::create([

        'user_id' => $order->user_id,

        'message' => 'Sorry, your order has been rejected. Please try ordering again.'

    ]);



    return redirect()->back()
    ->with('message','Order Rejected Successfully');

}










public function orderDelete($id)
{

    $order = Order::find($id);


    if($order)
    {
        $order->delete();
    }


    return redirect()->back()
    ->with('message','Order Deleted Successfully');

}
}
