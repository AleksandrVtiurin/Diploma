// Аккордеон секций в админке
document.addEventListener('DOMContentLoaded', () => {
    const headers = document.querySelectorAll('.conf-step__header');
    headers.forEach(header => {
        header.addEventListener('click', () => {
            header.classList.toggle('conf-step__header_closed');
            header.classList.toggle('conf-step__header_opened');
        });
    });

    // Переключение типа кресла в схеме зала (админка)
    const hallChairs = document.querySelectorAll('.conf-step__hall .conf-step__chair');
    hallChairs.forEach(chair => {
        chair.addEventListener('click', function() {
            if (this.classList.contains('conf-step__chair_standart')) {
                this.classList.remove('conf-step__chair_standart');
                this.classList.add('conf-step__chair_vip');
            } else if (this.classList.contains('conf-step__chair_vip')) {
                this.classList.remove('conf-step__chair_vip');
                this.classList.add('conf-step__chair_disabled');
            } else {
                this.classList.remove('conf-step__chair_disabled');
                this.classList.add('conf-step__chair_standart');
            }
        });
    });
});