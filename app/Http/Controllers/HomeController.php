<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Chef;
use App\Models\Food;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{

public function index()
{
    $data = Food::all();

    $chefs = Chef::all();

    if(Auth::check())
    {
        $count = Cart::where('user_id',Auth::id())->count();

        $notifications = Notification::where('user_id',Auth::id())
                        ->latest()
                        ->get();

        // show hone ke baad delete
        Notification::where('user_id',Auth::id())->delete();

    }
    else
    {
        $count = 0;
        $notifications = collect();
    }


    return view('home',compact(
        'data',
        'chefs',
        'count',
        'notifications'
    ));
}



public function redirects()
{
    $user = Auth::user();


    if($user->usertype == '1')
    {
        return view('admin.index');
    }
    else
    {

        $data = Food::all();

        $chefs = Chef::all();

        $count = Cart::where('user_id',Auth::id())->count();


        $notifications = Notification::where('user_id',Auth::id())
                    ->latest()
                    ->get();


        // show hone ke baad delete
        Notification::where('user_id',Auth::id())->delete();


        return view('home',compact(
            'data',
            'chefs',
            'count',
            'notifications'
        ));
    }
}



public function add_cart(Request $request,$id)
{

    if(Auth::check())
    {

        $cart = new Cart();

        $cart->user_id = Auth::id();

        $cart->food_id = $id;

        $cart->quantity = $request->quantity;

        $cart->save();


        return redirect()->back()
        ->with('message','Product Added To Cart');

    }
    else
    {
        return redirect('/login');
    }

}



public function show_cart()
{
    $cart = Cart::where('user_id',Auth::id())->get();

    return view('showcart',compact('cart'));
}



public function remove_cart($id)
{
    $data = Cart::find($id);

    $data->delete();


    return redirect()->back()
    ->with('message','Item Removed Successfully');
}


}