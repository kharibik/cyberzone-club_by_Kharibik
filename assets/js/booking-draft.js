(() => {
    const form = document.getElementById('booking-form');
    const key = `cyberzone_booking_draft_${form.dataset.draftUser}`;
    const fields = ['station_id', 'tariff_id', 'date', 'time_start'];

    try {
        const draft = JSON.parse(sessionStorage.getItem(key)) || {};
        if (form.dataset.restoreDraft === 'true') {
            for (const name of fields) {
                const field = form.elements[name];
                const value = draft[name];
                if (typeof value !== 'string') continue;
                if (field instanceof HTMLSelectElement && (field.value
                    || !Array.from(field.options).some((option) => option.value === value))) continue;
                if (field.type === 'date' && (!value || value < field.min)) continue;
                field.value = value;
            }
        }
    } catch {
        // Форма остаётся доступной при отключённом хранилище.
    }

    function saveDraft() {
        try {
            const draft = Object.fromEntries(fields.map((name) => [name, form.elements[name].value]));
            sessionStorage.setItem(key, JSON.stringify(draft));
        } catch {
            // Сохранение брони выполняется на сервере.
        }
    }

    form.addEventListener('change', saveDraft);
    form.addEventListener('submit', saveDraft);
})();
