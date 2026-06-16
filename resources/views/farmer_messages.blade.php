@extends('layouts.app')

@section('content')
    <h2>Messages from Consumers</h2>

    <table>
        <tr>
            <th>Consumer</th>
            <th>Message</th>
            <th>Date</th>
        </tr>
        @forelse($messages as $message)
            <tr>
                <td>{{ $message->consumer?->name ?? 'Unknown consumer' }}</td>
                <td>{{ $message->message }}</td>
                <td>{{ $message->created_at }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">No messages yet.</td>
            </tr>
        @endforelse
    </table>

    <a href="{{ route('farmer.dashboard') }}">Back to Dashboard</a>
@endsection
