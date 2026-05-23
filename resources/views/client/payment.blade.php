@extends('layouts.client')

@section('title', 'Подтверждение бронирования')

@section('content')
<main>
    <section class="ticket">
        <header class="tichet__check">
            <h2 class="ticket__check-title">Вы выбрали билеты:</h2>
        </header>
        <div class="ticket__info-wrapper">
            <p class="ticket__info">На фильм: <span class="ticket__details ticket__title">{{ $session->movie->title }}</span></p>
            <p class="ticket__info">Места: <span class="ticket__details ticket__chairs">{{ $seatNumbers }}</span></p>
            <p class="ticket__info">В зале: <span class="ticket__details ticket__hall">{{ $session->hall->name }}</span></p>
            <p class="ticket__info">Начало сеанса: <span class="ticket__details ticket__start">{{ $session->start_time->format('H:i') }}</span></p>
            <p class="ticket__info">Стоимость: <span class="ticket__details ticket__cost">{{ $totalPrice }}</span> рублей</p>

            <form action="{{ route('client.book') }}" method="POST">
                @csrf
                <input type="hidden" name="session_id" value="{{ $session->id }}">
                <input type="hidden" name="seats" value="{{ $seats }}">
                <input type="hidden" name="confirm" value="1">
                <button class="acceptin-button">Получить код бронирования</button>
            </form>

            <p class="ticket__hint">После оплаты билет будет доступен в этом окне, а также придёт вам на почту. Покажите QR-код нашему контроллёру у входа в зал.</p>
            <p class="ticket__hint">Приятного просмотра!</p>
        </div>
    </section>
</main>
@endsection