@extends('layout')
@section('content')
    <div class="container w-75">
        <div class="card">
        <div class="card-header bg-primary text-light">
            <h2>Update Customer</h2>
        </div>
        <div class="card-body">
        <form action="{{route('customer.update', $customer->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group mb-2">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" placeholder="Input Name" class="form-control" value="{{ $customer->name }}">
            </div>
            <div class="form-group mb-2">
                <label for="email" >Email</label>
                <input type="text" name="email" id="email" placeholder="Input Email" class="form-control" value="{{ $customer->email }}">
            </div>
            <div class="form-group mb-2">
            <label for="phone">Phone</label>
            <input type="text" name="phone" id="phone" placeholder="Input Phone Number" class="form-control" value="{{ $customer->phone }}">
            </div>
            <div class="form-group mb-2">
            <label for="address">Address</label>
            <input type="text" name="address" id="address" placeholder="Input Address" class="form-control" value="{{ $customer->address }}">
            </div>
            <div class="form-group mb-2">
            <label for="photo">Photo</label>
            <input type="file" name="image" id="photo" placeholder="photo" class="form-control">
            @if($customer->photo)
                <img src="{{ asset($customer->photo) }}" width="100" class="rounded-circle img-fluid img-thumbnail" >
            @endif
            </div>
            <div class="card-footer text-center">

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg">Update</button>
                </div>
            </div>

        </form>
        </div>
    </div>
    </div>
@endsection