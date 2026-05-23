@extends('layouts.admin')

@section('title', 'Авторизация | ИдёмВКино')

@section('content')
<section class="login">
    <header class="login__header">
        <h2 class="login__title">Авторизация</h2>
    </header>
    <div class="login__wrapper">
        <form class="login__form" action="{{ route('admin.login') }}" method="POST">
            @csrf
            <label class="login__label" for="email">
                E-mail
                <input class="login__input" type="email" placeholder="example@domain.xyz" name="email" value="{{ old('email') }}" required>
            </label>
            @error('email')
                <p class="explanation-text">{{ $message }}</p>
            @enderror
            <label class="login__label" for="password">
                Пароль
                <input class="login__input" type="password" name="password" required>
            </label>
            <div class="text-center">
                <input value="Авторизоваться" type="submit" class="login__button">
            </div>
        </form>
    </div>
</section>
@endsection