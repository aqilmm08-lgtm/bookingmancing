@extends('layout')

@section('content')
<div class="p-5 text-center rounded shadow"
    style="
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
        url('{{ asset('images/bg.jpg') }}');
        background-size: cover;
        background-position: center;
        color: white;
    "
>
    <h1 class="fw-bold">Booking Pemancingan</h1>
    <p>Nikmati pengalaman memancing terbaik 🎣</p>

    <a href="/kolam" class="btn btn-success mt-3">
        Booking Sekarang
    </a>
</div>
<div id="info" class="bg-light py-5">
    <div class="container text-center">
        <h3 class="fw-bold">Kenapa Pilih Kami?</h3>

        <div class="row mt-4">
            <div class="col-md-4">
                <h5>🎣 Kolam Berkualitas</h5>
                <p>Air bersih & ikan melimpah untuk pengalaman terbaik</p>
            </div>

            <div class="col-md-4">
                <h5>💰 Harga Terjangkau</h5>
                <p>Cocok untuk semua kalangan, dari pemula sampai pro</p>
            </div>

            <div class="col-md-4">
                <h5>🌿 Suasana Nyaman</h5>
                <p>Lingkungan adem, cocok buat santai bareng teman</p>
            </div>
        </div>
    </div>
</div>
@endsection