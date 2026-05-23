<div class="popup" id="popup-remove-hall">
  <div class="popup__container">
    <div class="popup__content">
      <div class="popup__header">
        <h2 class="popup__title">
          Удаление зала
          <a class="popup__dismiss" href="#"><img src="{{ asset('i/close.png') }}" alt="Закрыть"></a>
        </h2>
      </div>
      <div class="popup__wrapper">
        <form id="remove-hall-form">
          <p class="conf-step__paragraph">Вы действительно хотите удалить зал <span id="remove-hall-name"></span>?</p>
          <input type="hidden" name="hall_id" id="remove-hall-id">
          <div class="conf-step__buttons text-center">
            <input type="submit" value="Удалить" class="conf-step__button conf-step__button-accent">
            <button class="conf-step__button conf-step__button-regular close-popup" type="button">Отменить</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>