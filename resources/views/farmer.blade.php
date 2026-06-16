@extends('layouts.app')

@section('content')
    <h2>Welcome Farmer</h2>

    @if(session('success'))
        <p class="alert-success">{{ session('success') }}</p>
    @endif

    <!-- Add Product -->
    <h3>Add Product</h3>
    <form method="POST" action="{{ route('farmer.addProduct') }}">
        @csrf
        <input type="text" name="name" placeholder="Product Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <button type="submit">Add Product</button>
    </form>

    <!-- My Products -->
    <h3>My Products</h3>
    <table>
        <tr>
            <th>Name</th><th>Price</th><th>Qty</th><th>Description</th>
        </tr>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->quantity }}</td>
                <td>{{ $p->description }}</td>
            </tr>
        @endforeach
    </table>

    <!-- Orders -->
    <h3>Orders for My Products</h3>
    <table>
        <tr>
            <th>Product</th><th>Consumer</th><th>Status</th><th>Action</th>
        </tr>
        @foreach($orders as $o)
            <tr>
                <td>{{ $o->product->name }}</td>
                <td>{{ $o->consumer->name }}</td>
                <td>{{ $o->status }}</td>
                <td>
                    <form method="POST" action="{{ route('farmer.updateOrder',$o->id) }}">
                        @csrf
                        <select name="status">
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                        </select>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <!-- Messages -->
    <h3>Messages</h3>
    <table>
        <tr>
            <th>Consumer</th><th>Message</th><th>Date</th>
        </tr>
        @foreach($messages as $m)
            <tr>
                <td>{{ $m->consumer->name }}</td>
                <td>{{ $m->message }}</td>
                <td>{{ $m->created_at }}</td>
            </tr>
        @endforeach
    </table>
    <!-- Footer -->
@endsection
