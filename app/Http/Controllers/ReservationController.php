<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{

   public function reservation(Request $request)
{

    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'guest' => 'required',
        'date' => 'required',
        'time' => 'required',
    ]);


    Reservation::create([

        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'guests' => $request->guest,
        'date' => $request->date,
        'time' => $request->time,
        'message' => $request->message,

    ]);


    return back()->with('message','Table Reserved Successfully');

}


public function index()
{
    $data = Reservation::all();

    return view('admin.reservations', compact('data'));
}



public function accept($id)
{
    $reservation = Reservation::find($id);

    $reservation->status = "Accepted";
    $reservation->save();

    return back()->with('message','Reservation Accepted');
}



public function reject($id)
{
    $reservation = Reservation::find($id);

    $reservation->status = "Rejected";
    $reservation->save();

    return back()->with('message','Reservation Rejected');
}


public function delete($id)
{
    $reservation = Reservation::find($id);

    if($reservation)
    {
        $reservation->delete();
    }

    return back()->with('message','Reservation Deleted Successfully');
}

   


   

}