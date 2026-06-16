@extends('layouts.app')

@section('content')
    <h2>Tracking Order #{{ $order->id }}</h2>
    <h3>Product: {{ $order->product->name }}</h3>

    <table>
        <tr>
            <th>Stage</th>
            <th>Date</th>
        </tr>
        @foreach($order->tracking as $t)
            <tr>
                <td>{{ ucfirst($t->stage) }}</td>
                <td>{{ $t->date }}</td>
            </tr>
        @endforeach
    </table>

    <a href="{{ route('consumer.dashboard') }}">⬅ Back to Dashboard</a>

    @endsection
