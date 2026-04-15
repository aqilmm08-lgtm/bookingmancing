@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">

        <div class="card p-4 shadow">
            <h4 class="text-center mb-3">Login</h4>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                <button class="btn btn-success w-100">
                    Login
                </button>
            </form>
        </div>

    </div>
</div>
@endsection