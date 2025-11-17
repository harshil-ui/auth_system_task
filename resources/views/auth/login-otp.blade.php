@extends('layouts.master')

@section('title', 'Login via OTP')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card mb-3">
                <div class="card-header">Login via Mobile OTP</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login.otp.send') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror"
                                value="{{ old('mobile') }}">
                            @error('mobile')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <button class="btn btn-secondary w-100" type="submit">Send OTP</button>
                    </form>
                </div>
            </div>


            <div class="card">
                <div class="card-header">Verify OTP</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login.otp.verify') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Mobile</label>
                            <input type="text" name="mobile" class="form-control @error('mobile') is-invalid @enderror">
                            @error('mobile')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">OTP</label>
                            <input type="text" name="otp" class="form-control @error('otp') is-invalid @enderror">
                            @error('otp')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <button class="btn btn-primary w-100" type="submit">Login</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('password.request') }}">Forgot Password?</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
