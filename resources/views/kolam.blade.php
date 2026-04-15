@extends('layout')

@section('content')
<h3 class="mb-4">Pilih Kolam</h3>

<div class="row">

@forelse($kolams as $k)
<div class="col-md-4">
    <div class="card shadow-sm mb-4">

        <img 
            src="{{ asset('images/'.$k->gambar) }}" 
            onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'" 
            class="card-img-top"
                style="height: 200px; object-fit: cover;"

        >
        {{-- <img src="" width="150px"> --}}
        <div class="card-body">
            
            <h5>{{ $k->nama }}</h5>
            <p>{{ $k->deskripsi }}</p>
            <p><strong>Rp {{ number_format($k->harga) }}</strong></p>

            <a href="/kolam/{{ $k->id }}" class="btn btn-success w-100">
                Lihat Detail
            </a>
        </div>
    </div>
</div>

@empty
    <div class="alert alert-warning">
        Data kolam tidak tersedia
    </div>
@endforelse

</div>
@endsection