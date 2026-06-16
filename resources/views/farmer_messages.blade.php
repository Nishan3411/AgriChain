@extends('layouts.app')

@section('content')
    <h2>Messages from Consumers</h2>

    <table>
        <tr>
            <th>Consumer</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        @foreach($messages as $m)
            <tr>
                <td>{{ $m->consumer->name }}</td>
                <td>{{ $m->message }}</td>
                <td>{{ $m->created_at }}</td>
            </tr>
        @endforeach
    </table>

    <a href="{{ route('farmer.dashboard') }}">⬅ Back to Dashboard</a>
<!-- Footer -->
    @endsection
