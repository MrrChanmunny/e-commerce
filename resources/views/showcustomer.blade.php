@extends('layout')
@section('title', 'Customer Page')
@section('content')
<div class="card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h3>Show Customer</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered text-center">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
            @foreach($customers as $customer)
            <tr>
                <td scope="row">{{ $loop->iteration }}</td>
                <td>{{ $customer->name }}</td>
                <td>{{ $customer->email }}</td>
                <td>{{ $customer->phone }}</td>
                <td>{{ $customer->address }}</td>
                <td>
                    <img src="{{ asset($customer->photo) }}" width="100" class="rounded-circle img-fluid img-thumbnail" >
                  
                </td>
                <td>

                    @if (session('success'))

                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('customer.destroy', $customer->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                        <button style="border: none;"><a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-primary">Edit</a></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</div>
@endsection