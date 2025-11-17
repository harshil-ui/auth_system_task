@extends('layouts.master')

@section('title', 'Verify Email')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Verify Your Email Address</div>

                <div class="card-body">
                    <p>
                        A verification link has been sent to your email address.
                        If you didn’t receive the email, click the button below to resend.
                    </p>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Resend Verification Email</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
