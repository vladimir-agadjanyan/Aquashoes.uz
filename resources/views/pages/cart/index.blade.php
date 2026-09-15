@extends('layouts.app')

@section('content')
    <main class="cart-page">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <livewire:cart.cart />
        </div>
    </main>
@endsection