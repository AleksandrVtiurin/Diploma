@extends('layouts.admin')

@section('title', 'Админ-панель')

@section('content')
{{-- Секция 1: Управление залами --}}
<section class="conf-step">
    <header class="conf-step__header conf-step__header_opened">
        <h2 class="conf-step__title">Управление залами</h2>
    </header>
    <div class="conf-step__wrapper">
        <p class="conf-step__paragraph">Доступные залы:</p>
        <ul class="conf-step__list" id="halls-list">
            @foreach($halls as $hall)
            <li data-hall-id="{{ $hall->id }}">
                {{ $hall->name }}
                <button class="conf-step__button conf-step__button-trash delete-hall-btn"></button>
            </li>
            @endforeach
        </ul>
        <button class="conf-step__button conf-step__button-accent" id="create-hall-btn">Создать зал</button>
    </div>
</section>

{{-- Секция 2: Конфигурация залов --}}
<section class="conf-step">
    <header class="conf-step__header conf-step__header_opened">
        <h2 class="conf-step__title">Конфигурация залов</h2>
    </header>
    <div class="conf-step__wrapper">
        <p class="conf-step__paragraph">Выберите зал для конфигурации:</p>
        <ul class="conf-step__selectors-box" id="halls-selectors">
            @foreach($halls as $hall)
            <li>
                <input type="radio" class="conf-step__radio" name="chairs-hall" value="{{ $hall->id }}"
                       @if($loop->first) checked @endif>
                <span class="conf-step__selector">{{ $hall->name }}</span>
            </li>
            @endforeach
        </ul>
        <p class="conf-step__paragraph">Укажите количество рядов и максимальное количество кресел в ряду:</p>
        <div class="conf-step__legend">
            <label class="conf-step__label">Рядов, шт
                <input type="number" class="conf-step__input" id="rows-input" min="1" max="15" value="10">
            </label>
            <span class="multiplier">x</span>
            <label class="conf-step__label">Мест, шт
                <input type="number" class="conf-step__input" id="cols-input" min="1" max="15" value="8">
            </label>
        </div>
        <p class="conf-step__paragraph">Теперь вы можете указать типы кресел на схеме зала:</p>
        <div class="conf-step__legend">
            <span class="conf-step__chair conf-step__chair_standart"></span> — обычные кресла
            <span class="conf-step__chair conf-step__chair_vip"></span> — VIP кресла
            <span class="conf-step__chair conf-step__chair_disabled"></span> — заблокированные
            <p class="conf-step__hint">Чтобы изменить вид кресла, нажмите по нему левой кнопкой мыши</p>
        </div>

        <div class="conf-step__hall">
            <div class="conf-step__hall-wrapper" id="hall-scheme">
            </div>
        </div>

        <fieldset class="conf-step__buttons text-center">
            <button class="conf-step__button conf-step__button-regular" id="cancel-hall-config">Отмена</button>
            <button class="conf-step__button conf-step__button-accent" id="save-hall-config">Сохранить</button>
        </fieldset>
    </div>
</section>

{{-- Секция 3: Конфигурация цен --}}
<section class="conf-step">
    <header class="conf-step__header conf-step__header_opened">
        <h2 class="conf-step__title">Конфигурация цен</h2>
    </header>
    <div class="conf-step__wrapper">
        <p class="conf-step__paragraph">Выберите зал для конфигурации:</p>
        <ul class="conf-step__selectors-box" id="prices-hall-selectors">
            @foreach($halls as $hall)
            <li>
                <input type="radio" class="conf-step__radio" name="prices-hall" value="{{ $hall->id }}"
                       @if($loop->first) checked @endif>
                <span class="conf-step__selector">{{ $hall->name }}</span>
            </li>
            @endforeach
        </ul>
        <p class="conf-step__paragraph">Установите цены для типов кресел:</p>
        <div class="conf-step__legend">
            <label class="conf-step__label">Цена, рублей
                <input type="number" class="conf-step__input" id="price-standard" placeholder="0" value="250">
            </label>
            за <span class="conf-step__chair conf-step__chair_standart"></span> обычные кресла
        </div>
        <div class="conf-step__legend">
            <label class="conf-step__label">Цена, рублей
                <input type="number" class="conf-step__input" id="price-vip" placeholder="0" value="350">
            </label>
            за <span class="conf-step__chair conf-step__chair_vip"></span> VIP кресла
        </div>
        <fieldset class="conf-step__buttons text-center">
            <button class="conf-step__button conf-step__button-regular">Отмена</button>
            <button class="conf-step__button conf-step__button-accent" id="save-prices">Сохранить</button>
        </fieldset>
    </div>
</section>

{{-- Секция 4: Сетка сеансов --}}
<section class="conf-step">
    <header class="conf-step__header conf-step__header_opened">
        <h2 class="conf-step__title">Сетка сеансов</h2>
    </header>
    <div class="conf-step__wrapper">
        <p class="conf-step__paragraph">
            <button class="conf-step__button conf-step__button-accent" id="add-movie-btn">Добавить фильм</button>
        </p>
        <div class="conf-step__movies" id="movies-list">
            @foreach($movies as $movie)
            <div class="conf-step__movie" data-movie-id="{{ $movie->id }}">
                @if($movie->poster)
                    <img class="conf-step__movie-poster" alt="{{ $movie->title }}" src="{{ asset('storage/'.$movie->poster) }}">
                @else
                    <img class="conf-step__movie-poster" alt="poster" src="{{ asset('i/poster.png') }}">
                @endif
                <h3 class="conf-step__movie-title">{{ $movie->title }}</h3>
                <p class="conf-step__movie-duration">{{ $movie->duration }} минут</p>
                <a href="#" class="delete-movie" title="Удалить фильм">🗑</a>
            </div>
            @endforeach
        </div>

        <div class="conf-step__seances" id="seances-timeline">
            @foreach($halls as $hall)
            <div class="conf-step__seances-hall">
                <h3 class="conf-step__seances-title">{{ $hall->name }}</h3>
                <div class="conf-step__seances-timeline" data-hall-id="{{ $hall->id }}">
                </div>
            </div>
            @endforeach
        </div>

        <fieldset class="conf-step__buttons text-center">
            <button class="conf-step__button conf-step__button-regular">Отмена</button>
            <button class="conf-step__button conf-step__button-accent" id="add-seance-btn">Добавить сеанс</button>
        </fieldset>
    </div>
</section>

{{-- Секция 5: Открыть продажи --}}
<section class="conf-step">
    <header class="conf-step__header conf-step__header_opened">
        <h2 class="conf-step__title">Открыть продажи</h2>
    </header>
    <div class="conf-step__wrapper text-center">
        <p class="conf-step__paragraph">Всё готово, теперь можно:</p>
        @php
            $activeHall = $halls->where('is_active', true)->first();
        @endphp
        <button class="conf-step__button conf-step__button-accent" id="toggle-sales-btn"
                data-active="{{ $activeHall ? '1' : '0' }}">
            {{ $activeHall ? 'Приостановить продажу билетов' : 'Открыть продажу билетов' }}
        </button>
    </div>
</section>

{{-- Модальные окна --}}
@include('admin.popups.add-hall')
@include('admin.popups.remove-hall')
@include('admin.popups.add-film')
@include('admin.popups.remove-film')
@include('admin.popups.add-seance')
@include('admin.popups.remove-seance')
@endsection

@push('scripts')
<script>
    const csrfToken = '{{ csrf_token() }}';
    const halls = @json($halls);
    const movies = @json($movies);
</script>
<script src="{{ asset('js/admin.js') }}"></script>
@endpush