@extends('layouts.master')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Dashboard</div>
                <div class="card-body">
                    <p>Welcome, {{ auth()->user()->name }}!</p>
                    <p>Email Verified At: {{ auth()->user()->email_verified_at }}</p>
                    <p>Status: {{ auth()->user()->status }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
