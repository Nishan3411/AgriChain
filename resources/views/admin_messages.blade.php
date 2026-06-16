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
        @forelse($messages as $message)
            <tr>
                <td>{{ $message->consumer?->name ?? 'Unknown consumer' }}</td>
                <td>{{ $message->farmer?->name ?? 'Unknown farmer' }}</td>
                <td>{{ $message->message }}</td>
                <td>{{ $message->created_at }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">No messages yet.</td>
            </tr>
        @endforelse
    </table>

    <a href="{{ route('admin.dashboard') }}">Back to Dashboard</a>
@endsection
