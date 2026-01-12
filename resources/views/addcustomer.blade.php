@extends('layout')
@section('content')
    <div class="container w-75">
        <div class="card">
            <div class="card-header bg-primary text-light">
                <h2>Customer Register</h2>
            </div>
            <div class="card-body">
                @if (session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{route('customer')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group mb-2">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" placeholder="Input Name" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label for="email">Email</label>
                        <input type="text" name="email" id="email" placeholder="Input Email" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" placeholder="Input Phone Number" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label for="address">Address</label>
                        <input type="text" name="address" id="address" placeholder="Input Address" class="form-control">
                    </div>
                    <div class="form-group mb-2">
                        <label for="photo">Photo</label>
                        <input type="file" name="photo" id="photo" placeholder="photo" class="form-control">
                    </div>
            </div>
            <div class="card-footer text-center">

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-lg">Save</button>
                </div>
            </div>

            </form>
        </div>
    </div>
    </div>
@endsection