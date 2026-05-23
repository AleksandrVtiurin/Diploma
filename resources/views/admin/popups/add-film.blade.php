<div class="popup" id="popup-add-film">
  <div class="popup__container">
    <div class="popup__content">
      <div class="popup__header">
        <h2 class="popup__title">
          Добавление фильма
          <a class="popup__dismiss" href="#"><img src="{{ asset('i/close.png') }}" alt="Закрыть"></a>
        </h2>
      </div>
      <div class="popup__wrapper">
        <form id="add-film-form" enctype="multipart/form-data">
          <div class="popup__container">
            <div class="popup__poster" id="poster-preview"></div>
            <div class="popup__form">
              <label class="conf-step__label conf-step__label-fullsize">
                Название фильма
                <input class="conf-step__input" type="text" name="title" placeholder="Например, &laquo;Гражданин Кейн&raquo;" required>
              </label>
              <label class="conf-step__label conf-step__label-fullsize">
                Продолжительность (мин.)
                <input class="conf-step__input" type="number" name="duration" required>
              </label>
              <label class="conf-step__label conf-step__label-fullsize">
                Описание
                <textarea class="conf-step__input" name="description" required></textarea>
              </label>
              <label class="conf-step__label conf-step__label-fullsize">
                Страна
                <input class="conf-step__input" type="text" name="country" required>
              </label>
            </div>
          </div>
          <div class="conf-step__buttons text-center">
            <input type="submit" value="Добавить фильм" class="conf-step__button conf-step__button-accent">
            <button class="conf-step__button conf-step__button-regular close-popup" type="button">Отменить</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>