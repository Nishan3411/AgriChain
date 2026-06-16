@extends('layouts.app')

@section('content')
    <h2>Welcome Consumer</h2>

    <!-- Browse Products -->
    <h3>Available Products</h3>
    <table>
        <tr><th>Product</th><th>Price</th><th>Farmer</th><th>Action</th></tr>
        @foreach($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->farmer->name }}</td>
                <td>
                    <form method="GET" action="{{ route('consumer.checkout',$p->id) }}">
    <button type="submit">Buy</button>
</form>

                </td>
            </tr>
        @endforeach
    </table>

    <!-- My Orders -->
    <h3>My Orders</h3>
    <table>
        <tr><th>Product</th><th>Status</th><th>Tracking</th><th>Contact Farmer</th></tr>
        @foreach($orders as $o)
            <tr>
                <td>{{ $o->product->name }}</td>
                <td>{{ $o->status }}</td>
                <td><a href="{{ route('consumer.track',$o->id) }}">Track</a></td>
                <td>
                    <form method="POST" action="{{ route('consumer.contactFarmer',$o->id) }}">
                        @csrf
                        <input type="text" name="message" placeholder="Message..." required>
                        <button type="submit">Send</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <!-- Footer -->
@endsection
