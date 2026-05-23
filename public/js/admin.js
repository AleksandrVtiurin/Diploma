document.addEventListener('DOMContentLoaded', function() {
    // CSRF-токен
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    // ========== ЗАЛЫ ==========
    const createHallBtn = document.getElementById('create-hall-btn');
    if (createHallBtn) {
        createHallBtn.addEventListener('click', () => {
            document.getElementById('popup-add-hall').classList.add('active');
        });
    }

    const addHallForm = document.getElementById('add-hall-form');
    if (addHallForm) {
        addHallForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const name = this.querySelector('[name="name"]').value;
            const res = await fetch('/admin/halls', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ name })
            });
            if (res.ok) location.reload();
        });
    }

    // Удаление зала
    document.querySelectorAll('.delete-hall-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const li = this.closest('li');
            document.getElementById('remove-hall-id').value = li.dataset.hallId;
            document.getElementById('remove-hall-name').textContent = li.childNodes[0].textContent.trim();
            document.getElementById('popup-remove-hall').classList.add('active');
        });
    });

    const removeHallForm = document.getElementById('remove-hall-form');
    if (removeHallForm) {
        removeHallForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const id = document.getElementById('remove-hall-id').value;
            const res = await fetch(`/admin/halls/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
            if (res.ok) location.reload();
        });
    }

    // ========== КОНФИГУРАЦИЯ ЗАЛА ==========
    const rowsInput = document.getElementById('rows-input');
    const colsInput = document.getElementById('cols-input');
    const scheme = document.getElementById('hall-scheme');

    function drawScheme(rows, cols, seats) {
        if (!scheme) return;
        scheme.innerHTML = '';
        for (let r = 0; r < rows; r++) {
            const rowDiv = document.createElement('div');
            rowDiv.className = 'conf-step__row';
            for (let c = 0; c < cols; c++) {
                const chair = document.createElement('span');
                const existing = seats.find(s => s.row === r && s.col === c);
                const type = existing ? existing.type : 'standard';
                chair.className = `conf-step__chair conf-step__chair_${type}`;
                chair.dataset.row = r;
                chair.dataset.col = c;
                chair.addEventListener('click', function() {
                    if (this.classList.contains('conf-step__chair_standart')) {
                        this.className = 'conf-step__chair conf-step__chair_vip';
                    } else if (this.classList.contains('conf-step__chair_vip')) {
                        this.className = 'conf-step__chair conf-step__chair_disabled';
                    } else {
                        this.className = 'conf-step__chair conf-step__chair_standart';
                    }
                });
                rowDiv.appendChild(chair);
            }
            scheme.appendChild(rowDiv);
        }
    }

    async function loadScheme() {
        const checkedRadio = document.querySelector('[name="chairs-hall"]:checked');
        if (!checkedRadio) return;
        const hallId = checkedRadio.value;
        const res = await fetch(`/admin/halls/${hallId}/seats`);
        const seats = await res.json();
        if (rowsInput) rowsInput.value = seats.length > 0 ? Math.max(...seats.map(s => s.row)) + 1 : 10;
        if (colsInput) colsInput.value = seats.length > 0 ? Math.max(...seats.map(s => s.col)) + 1 : 8;
        drawScheme(parseInt(rowsInput?.value || 10), parseInt(colsInput?.value || 8), seats);
    }

    document.querySelectorAll('[name="chairs-hall"]').forEach(r => r.addEventListener('change', loadScheme));
    if (rowsInput) rowsInput.addEventListener('change', () => drawScheme(parseInt(rowsInput.value), parseInt(colsInput?.value || 8), []));
    if (colsInput) colsInput.addEventListener('change', () => drawScheme(parseInt(rowsInput?.value || 10), parseInt(colsInput.value), []));

    const saveHallConfigBtn = document.getElementById('save-hall-config');
    if (saveHallConfigBtn) {
        saveHallConfigBtn.addEventListener('click', async () => {
            const checkedRadio = document.querySelector('[name="chairs-hall"]:checked');
            if (!checkedRadio) return;
            const hallId = checkedRadio.value;
            const chairs = document.querySelectorAll('#hall-scheme .conf-step__chair');
            const seats = Array.from(chairs).map(c => ({
                row: parseInt(c.dataset.row),
                col: parseInt(c.dataset.col),
                type: c.classList.contains('conf-step__chair_vip') ? 'vip' :
                      c.classList.contains('conf-step__chair_disabled') ? 'disabled' : 'standard'
            }));
            await fetch(`/admin/halls/${hallId}/seats`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ seats, rows: parseInt(rowsInput?.value || 10), cols: parseInt(colsInput?.value || 8) })
            });
            location.reload();
        });
    }

    const cancelBtn = document.getElementById('cancel-hall-config');
    if (cancelBtn) cancelBtn.addEventListener('click', () => loadScheme());

    // ========== ЦЕНЫ ==========
    const savePricesBtn = document.getElementById('save-prices');
    if (savePricesBtn) {
        savePricesBtn.addEventListener('click', async () => {
            const checkedRadio = document.querySelector('[name="prices-hall"]:checked');
            if (!checkedRadio) return;
            const hallId = checkedRadio.value;
            const priceStandard = document.getElementById('price-standard').value;
            const priceVip = document.getElementById('price-vip').value;
            await fetch(`/admin/prices/${hallId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({ price_standard: priceStandard, price_vip: priceVip })
            });
            alert('Цены сохранены!');
        });
    }

    // ========== ФИЛЬМЫ ==========
    const addMovieBtn = document.getElementById('add-movie-btn');
    if (addMovieBtn) {
        addMovieBtn.addEventListener('click', () => {
            document.getElementById('popup-add-film').classList.add('active');
        });
    }

    const addFilmForm = document.getElementById('add-film-form');
    if (addFilmForm) {
        addFilmForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            const res = await fetch('/admin/movies', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(data)
            });
            if (res.ok) location.reload();
        });
    }

    document.querySelectorAll('.delete-movie').forEach(a => {
        a.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const movieDiv = this.closest('.conf-step__movie');
            if (!movieDiv) return;
            document.getElementById('remove-film-id').value = movieDiv.dataset.movieId;
            document.getElementById('remove-film-name').textContent = movieDiv.querySelector('.conf-step__movie-title').textContent;
            document.getElementById('popup-remove-film').classList.add('active');
        });
    });

    const removeFilmForm = document.getElementById('remove-film-form');
    if (removeFilmForm) {
        removeFilmForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const id = document.getElementById('remove-film-id').value;
            const res = await fetch(`/admin/movies/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
            if (res.ok) location.reload();
        });
    }

    // ========== СЕАНСЫ ==========
    const addSeanceBtn = document.getElementById('add-seance-btn');
    if (addSeanceBtn) {
        addSeanceBtn.addEventListener('click', () => {
            document.getElementById('popup-add-seance').classList.add('active');
        });
    }

    const addSeanceForm = document.getElementById('add-seance-form');
    if (addSeanceForm) {
        addSeanceForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            const res = await fetch('/admin/sessions', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify(data)
            });
            if (res.ok) location.reload();
        });
    }

    // ========== ПРОДАЖИ ==========
    const toggleSalesBtn = document.getElementById('toggle-sales-btn');
    if (toggleSalesBtn) {
        toggleSalesBtn.addEventListener('click', async function() {
            const checkedRadio = document.querySelector('[name="chairs-hall"]:checked');
            if (!checkedRadio) return alert('Выберите зал');
            const hallId = checkedRadio.value;
            const res = await fetch(`/admin/halls/${hallId}/toggle`, {
                method: 'PATCH',
                headers: { 'X-CSRF-TOKEN': csrfToken }
            });
            const data = await res.json();
            this.textContent = data.is_active ? 'Приостановить продажу билетов' : 'Открыть продажу билетов';
        });
    }

    // ========== ЗАКРЫТИЕ POPUPS ==========
    document.querySelectorAll('.close-popup, .popup__dismiss').forEach(el => {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            this.closest('.popup').classList.remove('active');
        });
    });

    // Загрузка схемы при загрузке страницы
    if (document.querySelector('[name="chairs-hall"]:checked')) {
        loadScheme();
    }
});