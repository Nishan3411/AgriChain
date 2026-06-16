@extends('layouts.app')

@section('content')
    <h2>Welcome Admin</h2>

    <h3>Farmers</h3>
    <table>
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>
        @foreach($farmers as $f)
            <tr>
                <td>{{ $f->name }}</td>
                <td>{{ $f->email }}</td>
                <td>{{ $f->phone }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.deleteFarmer',$f->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>

    <h3>Consumers</h3>
    <table>
        <tr><th>Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>
        @foreach($consumers as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->phone }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.deleteConsumer',$c->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    <!-- Footer -->
@endsection
