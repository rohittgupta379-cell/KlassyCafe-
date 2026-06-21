<?php

namespace App\Http\Controllers;
use App\Models\Chef;
use Illuminate\Http\Request;

class ChefController extends Controller
{
    public function index()
{
    $chefs = Chef::all();

    return view('admin.chefs',compact('chefs'));
}




public function create()
{
    return view('admin.add_chef');
}



public function store(Request $request)
{

$image = $request->image;

$imagename = time().'.'.$image->getClientOriginalExtension();


$image->move('chef_images',$imagename);



Chef::create([

'name'=>$request->name,

'speciality'=>$request->speciality,

'image'=>$imagename

]);


return redirect('/chefs')
->with('message','Chef Added Successfully');


}



public function delete($id)
{

Chef::find($id)->delete();


return back()
->with('message','Chef Deleted Successfully');

}

public function updateChef($id)
{
    $chef = Chef::find($id);

    return view('admin.update_chef', compact('chef'));
}

public function editChef(Request $request, $id)
{
    $chef = Chef::find($id);

    $chef->name = $request->name;
    $chef->speciality = $request->speciality;

    if($request->hasFile('image'))
    {
        $image = $request->image;

        $imagename = time().'.'.$image->getClientOriginalExtension();

        $image->move('chef_images', $imagename);

        $chef->image = $imagename;
    }

    $chef->save();

    return redirect('/chefs')->with('message', 'Chef Updated Successfully');
}



}
