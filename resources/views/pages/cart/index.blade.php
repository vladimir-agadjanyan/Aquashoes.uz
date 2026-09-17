@extends('layouts.app')

@section('content')
    <main class="cart-page">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            {{-- Заголовок страницы --}}
            <div class="cart-page__header">
                <div>
                    <div class="cart-page__breadcrumbs">
                        <a href="{{ url('/') }}"> Главная </a>

                        <i class="bi bi-arrow-right"></i>

                        <span>
                            Корзина
                        </span>
                    </div>

                    <h1 class="cart-page__title">
                        КОРЗИНА
                    </h1>

                </div>

                {{-- Декоративные элементы --}}
                <div class="cart-page__decoration">
                    <div class="cart-page__shell">
                        <img src="{{ Vite::asset('resources/images/decor/web_shell.png') }}" alt="">
                    </div>
                    <div class="cart-page__starfish">
                        <img src="{{ Vite::asset('resources/images/decor/star.png') }}" alt="">
                    </div>
                </div>

            </div>

            {{-- Динамическая корзина --}}
            <livewire:cart.cart />

        </div>

    </main>

@endsection