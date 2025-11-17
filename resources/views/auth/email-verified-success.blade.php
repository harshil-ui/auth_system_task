@extends('layouts.master')

@section('title', 'Email Verified')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-header">Email Verified Successfully</div>
                <div class="card-body">
                    <p>Your email has been verified and your account is now active.</p>
                    <a href="{{ route('login') }}" class="btn btn-primary">Continue to Login</a>
                </div>
            </div>
        </div>
    </div>
@endsection
