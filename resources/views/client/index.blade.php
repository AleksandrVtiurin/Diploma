@extends('layouts.client')

@section('title', 'ИдёмВКино - Расписание')

@section('content')
<nav class="page-nav">
    @foreach($days as $day)
    <a class="page-nav__day {{ $day['class'] }}" href="?date={{ $day['date'] }}">
        <span class="page-nav__day-week">{{ $day['week'] }}</span><span class="page-nav__day-number">{{ $day['number'] }}</span>
    </a>
    @endforeach
</nav>

<main>
    @foreach($movies as $movie)
    <section class="movie">
        <div class="movie__info">
            <div class="movie__poster">
                @if($movie->poster)
                    <img class="movie__poster-image" alt="{{ $movie->title }}" src="{{ asset('storage/'.$movie->poster) }}">
                @else
                    <img class="movie__poster-image" alt="{{ $movie->title }}" src="{{ asset('i/poster1.jpg') }}">
                @endif
            </div>
            <div class="movie__description">
                <h2 class="movie__title">{{ $movie->title }}</h2>
                <p class="movie__synopsis">{{ $movie->description }}</p>
                <p class="movie__data">
                    <span class="movie__data-duration">{{ $movie->duration }} минут</span>
                    <span class="movie__data-origin">{{ $movie->country }}</span>
                </p>
            </div>
        </div>

        @foreach($movie->sessions->groupBy('hall_id') as $hallId => $sessions)
        <div class="movie-seances__hall">
            <h3 class="movie-seances__hall-title">{{ $sessions->first()->hall->name }}</h3>
            <ul class="movie-seances__list">
                @foreach($sessions as $session)
                <li class="movie-seances__time-block">
                    <a class="movie-seances__time" href="{{ route('client.hall', $session->id) }}">
                        {{ $session->start_time->format('H:i') }}
                    </a>
                </li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </section>
    @endforeach
</main>
@endsection