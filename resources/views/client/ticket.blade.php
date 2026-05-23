@extends('layouts.client')

@section('title', 'Электронный билет')

@section('content')
<main>
    <section class="ticket">
        <header class="tichet__check">
            <h2 class="ticket__check-title">Электронный билет</h2>
        </header>
        <div class="ticket__info-wrapper">
            <p class="ticket__info">На фильм: <span class="ticket__details ticket__title">{{ $ticket->session->movie->title }}</span></p>
            <p class="ticket__info">Места: <span class="ticket__details ticket__chairs">{{ $ticket->seat->row }} ряд, {{ $ticket->seat->col }} место</span></p>
            <p class="ticket__info">В зале: <span class="ticket__details ticket__hall">{{ $ticket->session->hall->name }}</span></p>
            <p class="ticket__info">Начало сеанса: <span class="ticket__details ticket__start">{{ $ticket->session->start_time->format('H:i') }}</span></p>
            <p class="ticket__info">Код бронирования: <span class="ticket__details">{{ $ticket->booking_code }}</span></p>

            <img class="ticket__info-qr" src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $ticket->booking_code }}" alt="QR-код">

            <p class="ticket__hint">Покажите QR-код нашему контроллеру для подтверждения бронирования.</p>
            <p class="ticket__hint">Приятного просмотра!</p>
        </div>
    </section>
</main>
@endsection