@extends('layouts.app')

@section('content')
    <h2>Tracking Order #{{ $order->id }}</h2>
    <h3>Product: {{ $order->product->name }}</h3>

    <table>
        <tr>
            <th>Stage</th>
            <th>Date</th>
        </tr>
        @forelse($order->tracking as $trackingEntry)
            <tr>
                <td>{{ ucfirst($trackingEntry->stage) }}</td>
                <td>{{ $trackingEntry->date }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">No tracking updates yet.</td>
            </tr>
        @endforelse
    </table>

    <a href="{{ route('consumer.dashboard') }}">Back to Dashboard</a>
@endsection
