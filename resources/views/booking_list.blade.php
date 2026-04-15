@extends('layout')

@section('content')
<h3>Data Booking</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Kolam</th>
            <th>Tanggal</th>
            <th>Jam</th>
        </tr>
    </thead>

    <tbody>
        @foreach($bookings as $b)
        <tr>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->kolam->nama }}</td>
            <td>{{ $b->tanggal }}</td>
            <td>{{ $b->jam }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection