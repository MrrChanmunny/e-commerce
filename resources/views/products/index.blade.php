@extends('layout')

@section('content')

<div class="container">

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Product List</h3>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            ➕ Add Product
        </a>
    </div>

    <!-- Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="60">ID</th>
                        <th>Name</th>
                        <th width="120">Price</th>
                        <th width="120">Image</th>
                        <th>Description</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td class="text-center">{{  $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td class="text-center">${{ $product->price }}</td>
                            <td class="text-center">
                                @if($product->image)
                                    <img src="{{ asset($product->image) }}" class="img-thumbnail" width="70">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{{ $product->description }}</td>
                            <td class="text-center">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn btn-sm btn-warning mb-1">
                                    ✏️ Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')"
                                            class="btn btn-sm btn-danger">
                                        🗑 Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted p-4">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection
