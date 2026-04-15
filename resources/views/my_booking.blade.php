@extends('layout')

@section('content')

<h3>Booking Saya</h3>

<table class="table">
    <tr>
        <th>Kolam</th>
        <th>Tanggal</th>
        <th>Jam</th>
    </tr>

    @foreach($bookings as $b)
    <tr>
        <td>{{ $b->kolam->nama }}</td>
        <td>{{ $b->tanggal }}</td>
        <td>{{ $b->jam }}</td>
    </tr>
    @endforeach
</table>

@endsection