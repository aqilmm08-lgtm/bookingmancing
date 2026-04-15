@extends('layout')

@section('content')

<h3>{{ $kolam->nama }}</h3>

@if ($errors->any())
<div class="alert alert-danger">
    {{ implode('', $errors->all(':message')) }}
</div>
@endif

<form action="/booking" method="POST">
    @csrf

    <input type="hidden" name="kolam_id" value="{{ $kolam->id }}">

    <div class="mb-2">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>

    <div class="mb-2">
        <label>Jam</label>
        <input type="time" name="jam" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success mt-2">
        Booking Sekarang
    </button>
</form>

@endsection