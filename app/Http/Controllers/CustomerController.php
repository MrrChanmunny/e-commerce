<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('showcustomer');
    }

    public function create()
    {
        return view('addcustomer');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time(). '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['photo'] = 'images/' . $filename;
        } else {
            $data['photo'] = null;
        }
        Customer::create($data);
        return redirect()->route('showcustomer');
    }

    
    public function show()
    {
        $customers = Customer::all();
        return view('showcustomer', compact('customers'));
    }
    public function destroy($id)
    {
        $customer = Customer::find($id);
        $customer->delete();
        return redirect()->route('showcustomer')->with('success', 'Customer deleted successfully');
    }
    public function edit($id)
    {
        $customer = Customer::find($id);
        return view('editcustomer', compact('customer'));
    }
    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);
        $data = $request->all();
        if($request->hasFile('image')){
            $file = $request->file('image');
            $filename = time(). '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $data['photo'] = 'images/' . $filename;
        }
        $customer->update($data);
        return redirect()->route('showcustomer')->with('success', 'Customer updated successfully');
    }

}