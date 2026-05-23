@extends('layouts.client')

@section('title', 'Выбор места')

@section('content')
<main>
    <section class="buying">
        <div class="buying__info">
            <div class="buying__info-description">
                <h2 class="buying__info-title">{{ $session->movie->title }}</h2>
                <p class="buying__info-start">Начало сеанса: {{ $session->start_time->format('H:i') }}</p>
                <p class="buying__info-hall">{{ $session->hall->name }}</p>
            </div>
            <div class="buying__info-hint">
                <p>Тапните дважды,<br>чтобы увеличить</p>
            </div>
        </div>
        <div class="buying-scheme">
            <div class="buying-scheme__wrapper" id="scheme-wrapper">
                @php
                    $seats = $session->hall->seats->groupBy('row');
                    $takenSeats = $session->tickets->pluck('seat_id')->toArray();
                @endphp
                @foreach($seats as $row => $rowSeats)
                <div class="buying-scheme__row">
                    @foreach($rowSeats as $seat)
                        @php
                            $class = 'buying-scheme__chair';
                            if ($seat->type === 'disabled') {
                                $class .= ' buying-scheme__chair_disabled';
                            } elseif (in_array($seat->id, $takenSeats)) {
                                $class .= ' buying-scheme__chair_taken';
                            } elseif ($seat->type === 'vip') {
                                $class .= ' buying-scheme__chair_vip';
                            } else {
                                $class .= ' buying-scheme__chair_standart';
                            }
                        @endphp
                        <span class="{{ $class }}" data-seat-id="{{ $seat->id }}" data-type="{{ $seat->type }}"></span>
                    @endforeach
                </div>
                @endforeach
            </div>
            <div class="buying-scheme__legend">
                <div class="col">
                    <p class="buying-scheme__legend-price"><span class="buying-scheme__chair buying-scheme__chair_standart"></span> Свободно (<span class="buying-scheme__legend-value">{{ $session->price_standard }}</span>руб)</p>
                    <p class="buying-scheme__legend-price"><span class="buying-scheme__chair buying-scheme__chair_vip"></span> Свободно VIP (<span class="buying-scheme__legend-value">{{ $session->price_vip }}</span>руб)</p>
                </div>
                <div class="col">
                    <p class="buying-scheme__legend-price"><span class="buying-scheme__chair buying-scheme__chair_taken"></span> Занято</p>
                    <p class="buying-scheme__legend-price"><span class="buying-scheme__chair buying-scheme__chair_selected"></span> Выбрано</p>
                </div>
            </div>
        </div>
        <form action="{{ route('client.book') }}" method="POST" id="booking-form">
            @csrf
            <input type="hidden" name="session_id" value="{{ $session->id }}">
            <input type="hidden" name="seats" id="selected-seats">
            <button type="submit" class="acceptin-button" id="book-btn" disabled>Забронировать</button>
        </form>
    </section>
</main>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chairs = document.querySelectorAll('.buying-scheme__chair_standart, .buying-scheme__chair_vip');
        const bookBtn = document.getElementById('book-btn');
        const selectedInput = document.getElementById('selected-seats');

        chairs.forEach(chair => {
            chair.addEventListener('click', function() {
                if (this.classList.contains('buying-scheme__chair_taken')) return;
                this.classList.toggle('buying-scheme__chair_selected');

                const selected = document.querySelectorAll('.buying-scheme__chair_selected');
                const ids = Array.from(selected).map(el => el.dataset.seatId);
                selectedInput.value = ids.join(',');
                bookBtn.disabled = ids.length === 0;
            });
        });
    });
</script>
@endpush
@endsection