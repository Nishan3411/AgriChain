@extends('layouts.app')

@section('content')
    <h2>All Messages Between Consumers & Farmers</h2>

    <table>
        <tr>
            <th>Consumer</th>
            <th>Farmer</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        @foreach($messages as $m)
            <tr>
                <td>{{ $m->consumer->name }}</td>
                <td>{{ $m->farmer->name }}</td>
                <td>{{ $m->message }}</td>
                <td>{{ $m->created_at }}</td>
            </tr>
        @endforeach
    </table>

    <a href="{{ route('admin.dashboard') }}">⬅ Back to Dashboard</a>
<!-- Footer -->

    @endsection
