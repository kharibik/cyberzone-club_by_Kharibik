/**
 * Автономная витрина CyberZone для frontend.html.
 */
document.addEventListener('DOMContentLoaded', () => {
    const TARIFFS = [
        {
            id: 1,
            name: 'Standard — 1 час',
            category: 'pc',
            categoryLabel: 'ПК Залы',
            formatBadge: '1 ПК · Почасовой',
            zoneKey: 'standard',
            hoursValue: 1,
            price: 150,
            duration: '1 час',
            rating: '4.8',
            badge: 'Хит',
            badgeClass: 'badge--popular',
            image: 'assets/images/products/tariff_standard.svg',
            desc: 'Intel Core i5-14600K, RTX 4070, 32 GB DDR5, монитор 240 Гц, периферия Logitech G Pro.'
        },
        {
            id: 2,
            name: 'Standard — Пакет 5 часов',
            category: 'pc',
            categoryLabel: 'ПК Залы',
            formatBadge: '1 ПК · Пакет 5 ч.',
            zoneKey: 'standard',
            hoursValue: 5,
            price: 600,
            duration: '5 часов',
            rating: '4.9',
            badge: 'Выгода',
            badgeClass: 'badge--new',
            image: 'assets/images/products/tariff_standard.svg',
            desc: 'Выгодная дневная или вечерняя сессия в основном зале. Экономия 150 ₽ от базовой ставки.'
        },
        {
            id: 3,
            name: 'VIP Arena — 1 час',
            category: 'vip',
            categoryLabel: 'VIP & Буткемп',
            formatBadge: '1 ПК · VIP',
            zoneKey: 'vip',
            hoursValue: 1,
            price: 260,
            duration: '1 час',
            rating: '5.0',
            badge: 'VIP',
            badgeClass: 'badge--vip',
            image: 'assets/images/products/tariff_vip.svg',
            desc: 'Intel Core i7-14700K, NVIDIA RTX 4090, OLED 280 Гц, кресло Noblechairs и повышенная шумоизоляция.'
        },
        {
            id: 4,
            name: 'Ночной пакет CyberNight',
            category: 'night',
            categoryLabel: 'Ночные пакеты',
            formatBadge: '1 ПК · Ночь 10 ч.',
            zoneKey: 'standard',
            hoursValue: 10,
            price: 550,
            duration: '10 часов (22:00–08:00)',
            rating: '4.9',
            badge: 'Ночь',
            badgeClass: 'badge--vip',
            image: 'assets/images/products/tariff_night.svg',
            desc: 'Нон-стоп катка всю ночь в зале Standard с 22:00 до 08:00 по фиксированной суперцене.'
        },
        {
            id: 5,
            name: 'VIP Ночной пакет',
            category: 'night',
            categoryLabel: 'Ночные пакеты',
            formatBadge: '1 ПК · VIP Ночь',
            zoneKey: 'vip',
            hoursValue: 10,
            price: 990,
            duration: '10 часов (22:00–08:00)',
            rating: '5.0',
            badge: 'VIP Ночь',
            badgeClass: 'badge--vip',
            image: 'assets/images/products/tariff_vip.svg',
            desc: 'Вся ночь на топовых ПК с RTX 4090 и 280 Гц. Идеально для марафонов в CS2, Dota 2 и Valorant.'
        },
        {
            id: 6,
            name: 'Bootcamp Room 5x5 (3 часа)',
            category: 'vip',
            categoryLabel: 'VIP & Буткемп',
            formatBadge: '5 ПК · Команда',
            zoneKey: 'bootcamp',
            hoursValue: 3,
            price: 3200,
            duration: '3 часа • 5 ПК',
            rating: '5.0',
            badge: 'Команда',
            badgeClass: 'badge--new',
            image: 'assets/images/products/tariff_bootcamp.svg',
            desc: 'Закрытая комната на 5 мест с климат-контролем, маркерной доской и гигабитным каналом.'
        },
        {
            id: 7,
            name: 'PlayStation 5 Lounge (1 час)',
            category: 'ps5',
            categoryLabel: 'PS5 & Турниры',
            formatBadge: 'до 4 чел. · Консоль',
            zoneKey: 'ps5',
            hoursValue: 1,
            price: 350,
            duration: '1 час • до 4 чел.',
            rating: '4.9',
            badge: '4K OLED',
            badgeClass: 'badge--popular',
            image: 'assets/images/products/tariff_ps5.svg',
            desc: 'Мягкий диван, 65" 4K OLED ТВ, 2–4 геймпада DualSense, EA FC 26, Mortal Kombat 1, UFC 5.'
        },
        {
            id: 8,
            name: 'Комбо «Кибер-заряд»',
            category: 'snack',
            categoryLabel: 'Снек-бар',
            formatBadge: 'Снек-бар · К ПК',
            zoneKey: null,
            hoursValue: null,
            price: 420,
            duration: 'Доставка к ПК',
            rating: '4.8',
            badge: 'Бар',
            badgeClass: 'badge--new',
            image: 'assets/images/products/tariff_snack.svg',
            desc: 'Горячий клаб-сэндвич с курицей + холодный энергетик 0.5 л прямо к вашему игровому месту.'
        }
    ];

    const ZONE_RATES = {
        standard: 150,
        vip: 260,
        bootcamp: 1100,
        ps5: 350
    };

    const CART_KEY = 'cyberzone_fe_cart_v1';
    const FAV_KEY = 'cyberzone_fe_favs_v1';
    const BOOKING_KEY = 'cyberzone_fe_booking_v1';
    const DRAFT_KEY = 'cyberzone_fe_booking_draft_v1';
    const REVIEWS_KEY = 'cyberzone_fe_reviews_v1';
    const ORDER_KEY = 'cyberzone_fe_order_v1';

    let cart = readStorage(CART_KEY, []).filter((item) => item && TARIFFS.some(({ id }) => item.id === id)
        && Number.isSafeInteger(item.qty) && item.qty > 0);
    let favorites = readStorage(FAV_KEY, []).filter((id) => TARIFFS.some((tariff) => tariff.id === id));
    let activeCategory = 'all';
    let favoritesOnly = false;
    let longOnly = false;
    let searchQuery = '';

    const gridEl = document.getElementById('tariffs-grid');
    const searchInput = document.getElementById('fe-search-input');
    const sortSelect = document.getElementById('fe-sort-select');
    const filterButtons = document.querySelectorAll('.filter-tab');
    const compareStripButtons = document.querySelectorAll('.format-pill-card');
    const favFilterChip = document.getElementById('fav-filter-chip');
    const longFilterChip = document.getElementById('long-filter-chip');
    const headerFavLink = document.getElementById('header-fav-link');
    const cartBadge = document.getElementById('cart-badge');
    const favBadge = document.getElementById('favorites-count');
    const cartModal = document.getElementById('cart-modal');
    const cartItemsContainer = document.getElementById('cart-modal-items');
    const cartTotalEl = document.getElementById('cart-modal-total');
    const checkoutButton = document.getElementById('checkout-btn');
    const cartToTariffs = document.getElementById('cart-to-tariffs');
    const toastEl = document.getElementById('cz-toast');

    function readStorage(key, fallback = null) {
        try {
            const value = JSON.parse(localStorage.getItem(key));
            if (Array.isArray(fallback)) return Array.isArray(value) ? value : fallback;
            return value ?? fallback;
        } catch {
            return fallback;
        }
    }

    function writeStorage(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
            return true;
        } catch {
            return false;
        }
    }

    function showToast(text) {
        if (!toastEl) return;
        toastEl.textContent = text;
        toastEl.classList.add('show');
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => toastEl.classList.remove('show'), 2800);
    }

    function saveState() {
        writeStorage(CART_KEY, cart);
        writeStorage(FAV_KEY, favorites);
        updateBadges();
    }

    function updateBadges() {
        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        if (cartBadge) {
            cartBadge.textContent = totalQty;
            cartBadge.hidden = totalQty === 0;
        }
        if (favBadge) {
            favBadge.textContent = favorites.length;
            favBadge.hidden = favorites.length === 0;
        }
    }

    function setCategoryFilter(category) {
        activeCategory = category;
        filterButtons.forEach((b) => setPressed(b, b.dataset.category === category));
        compareStripButtons.forEach((b) => setPressed(b, b.dataset.categoryFilter === category));
        renderTariffs();
    }

    function setPressed(button, pressed, activeClass = 'active') {
        button.classList.toggle(activeClass, pressed);
        button.setAttribute('aria-pressed', pressed);
    }

    function renderTariffs() {
        if (!gridEl) return;

        const list = TARIFFS.filter((item) => {
            const matchesCategory = activeCategory === 'all' || item.category === activeCategory;
            const matchesFav = !favoritesOnly || favorites.includes(item.id);
            const q = searchQuery.trim().toLowerCase();
            const matchesSearch = !q
                || item.name.toLowerCase().includes(q)
                || item.desc.toLowerCase().includes(q)
                || item.categoryLabel.toLowerCase().includes(q)
                || item.duration.toLowerCase().includes(q);
            return matchesCategory && matchesFav && matchesSearch && (!longOnly || item.hoursValue > 1);
        });

        if (sortSelect.value === 'price_asc') {
            list.sort((a, b) => a.price - b.price);
        } else if (sortSelect.value === 'price_desc') {
            list.sort((a, b) => b.price - a.price);
        } else {
            list.sort((a, b) => Number(b.rating) - Number(a.rating));
        }

        if (list.length === 0) {
            gridEl.innerHTML = `
                <div class="card" style="grid-column: 1 / -1; padding: 36px; text-align: center;">
                    <h3 class="card__title" style="margin-bottom: 10px;">Ничего не найдено</h3>
                    <p class="card__desc" style="margin-bottom: 18px;">${favoritesOnly ? 'В избранном пока нет тарифов по выбранным фильтрам.' : 'Попробуйте изменить поисковый запрос или выбрать другую категорию.'}</p>
                    <div><button type="button" class="btn btn--outline" id="reset-filters-btn">Сбросить фильтры</button></div>
                </div>
            `;
            document.getElementById('reset-filters-btn')?.addEventListener('click', () => {
                clearFilters();
                sortSelect.value = 'popular';
                setCategoryFilter('all');
            });
            return;
        }

        gridEl.innerHTML = list.map((item) => {
            const isFav = favorites.includes(item.id);
            return `
                <article class="card">
                    <div class="card__image-wrap">
                        <img src="${item.image}" alt="${item.name}" class="card__img" loading="lazy">
                        <span class="card__badge ${item.badgeClass}">${item.badge}</span>
                        <button type="button"
                                class="card__favorite-btn"
                                data-fav-id="${item.id}"
                                title="${isFav ? 'Убрать из избранного' : 'В избранное'}"
                                aria-label="Избранное: ${item.name}"
                                aria-pressed="${isFav}"><span class="icon icon--heart" aria-hidden="true"></span></button>
                    </div>
                    <div class="card__body">
                        <div class="card__top-meta">
                            <span class="card__category">${item.categoryLabel}</span>
                            <span class="card__rating"><span class="card__rating-star">★</span> ${item.rating}</span>
                        </div>
                        <h3 class="card__title">${item.zoneKey
                            ? `<a href="#booking" data-book-tariff="${item.id}">${item.name}</a>`
                            : item.name}</h3>
                        <p class="card__desc">${item.desc}</p>
                        <div class="card__meta">
                            <span class="card__duration"><span class="icon icon--clock" aria-hidden="true"></span> ${item.duration}</span>
                            <span style="color: var(--cz-subtle); font-size: 0.78rem; font-weight: 600;">${item.formatBadge}</span>
                        </div>
                        <div class="card__footer">
                            <div class="card__price-wrap">
                                <span class="card__price">${item.price} ₽</span>
                            </div>
                            <button type="button" class="btn btn--primary btn--small" data-add-cart="${item.id}">В корзину</button>
                        </div>
                    </div>
                </article>
            `;
        }).join('');
    }

    function renderCartModal() {
        if (!cartItemsContainer || !cartTotalEl) return;

        checkoutButton.hidden = cart.length === 0;
        cartToTariffs.hidden = cart.length > 0;
        if (cart.length === 0) {
            const lastOrder = readStorage(ORDER_KEY);
            const message = document.createElement('p');
            message.className = 'form-note';
            message.textContent = lastOrder?.code
                ? `Последний пробный заказ ${lastOrder.code} сохранён в этом браузере. Корзина пуста.`
                : 'Корзина пока пуста. Добавьте тарифы или напитки из каталога.';
            cartItemsContainer.replaceChildren(message);
            cartTotalEl.textContent = '0 ₽';
            return;
        }

        let total = 0;
        cartItemsContainer.innerHTML = cart.map((entry) => {
            const product = TARIFFS.find((t) => t.id === entry.id);
            if (!product) return '';
            const subtotal = product.price * entry.qty;
            total += subtotal;
            return `
                <div class="cart-item-row">
                    <div>
                        <strong style="display:block;">${product.name}</strong>
                        <span style="color: var(--cz-muted); font-size: 0.85rem;">${product.price} ₽ × ${entry.qty} = ${subtotal} ₽</span>
                    </div>
                    <div class="cart-qty-controls">
                        <button type="button" class="cart-qty-btn" data-cart-dec="${product.id}" aria-label="Уменьшить">−</button>
                        <span>${entry.qty}</span>
                        <button type="button" class="cart-qty-btn" data-cart-inc="${product.id}" aria-label="Увеличить">+</button>
                        <button type="button" class="cart-qty-btn" data-cart-del="${product.id}" aria-label="Удалить">✕</button>
                    </div>
                </div>
            `;
        }).join('');

        cartTotalEl.textContent = `${total} ₽`;
    }

    function openCartModal() {
        renderCartModal();
        cartModal.showModal();
    }

    function closeCartModal() {
        cartModal.close();
    }

    // Фильтры каталога
    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            setCategoryFilter(btn.dataset.category || 'all');
        });
    });

    compareStripButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.categoryFilter || 'all';
            setCategoryFilter(cat);
            document.getElementById('tariffs-toolbar')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
    });

    function setFavoritesOnly(value) {
        favoritesOnly = value;
        setPressed(favFilterChip, value);
        setPressed(headerFavLink, value, 'is-active');
    }

    function clearFilters() {
        setFavoritesOnly(false);
        longOnly = false;
        setPressed(longFilterChip, false);
        searchInput.value = searchQuery = '';
    }

    favFilterChip.addEventListener('click', () => {
        setFavoritesOnly(!favoritesOnly);
        renderTariffs();
    });

    longFilterChip.addEventListener('click', () => {
        longOnly = !longOnly;
        setPressed(longFilterChip, longOnly);
        renderTariffs();
    });

    headerFavLink.addEventListener('click', () => {
        const showFavorites = !favoritesOnly || activeCategory !== 'all' || longOnly || searchQuery !== '';
        clearFilters();
        setFavoritesOnly(showFavorites);
        setCategoryFilter('all');
        location.hash = 'tariffs';
        document.getElementById('tariffs').scrollIntoView();
    });

    document.querySelectorAll('[data-show-category]').forEach((link) => {
        link.addEventListener('click', () => {
            clearFilters();
            setCategoryFilter(link.dataset.showCategory);
        });
    });

    sortSelect.addEventListener('change', renderTariffs);

    searchInput?.addEventListener('input', () => {
        searchQuery = searchInput.value;
        renderTariffs();
    });

    document.getElementById('fe-search-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        document.getElementById('tariffs')?.scrollIntoView({ behavior: 'smooth' });
        renderTariffs();
    });

    // Калькулятор и форма онлайн-бронирования
    const zoneSelect = document.getElementById('booking-zone');
    const hoursInput = document.getElementById('booking-hours');
    const dateInput = document.getElementById('booking-date');
    const timeInput = document.getElementById('booking-time');
    const summaryPrice = document.getElementById('booking-summary-price');
    const summaryZone = document.getElementById('booking-summary-zone');
    const bookingForm = document.getElementById('fe-booking-form');
    const bookingResult = document.getElementById('booking-result');
    const bookingMessage = document.getElementById('booking-message');
    const guestNote = document.getElementById('account-guest-note');
    const bookingSubmit = bookingForm.querySelector('button[type="submit"]');
    const profileArena = document.getElementById('account-arena');
    const profileVisit = document.getElementById('account-arena-visit');
    const profileBookingLink = document.getElementById('account-booking-link');
    const quickHourBtns = document.querySelectorAll('.quick-hour-btn');
    let bookingKey = BOOKING_KEY;
    let draftKey = DRAFT_KEY;
    let bookedTariff = null;

    function localDate() {
        const now = new Date();
        return [now.getFullYear(), now.getMonth() + 1, now.getDate()]
            .map((part) => String(part).padStart(2, '0')).join('-');
    }

    function syncQuickHourButtons() {
        const val = Number(hoursInput.value);
        quickHourBtns.forEach((btn) => {
            setPressed(btn, Number(btn.dataset.hours) === val);
        });
    }

    function bookingPrice() {
        return bookedTariff?.price ?? (ZONE_RATES[zoneSelect.value] * (Number(hoursInput.value) || 1));
    }

    function updateBookingSummary() {
        const selectedText = zoneSelect.selectedOptions[0].textContent;
        summaryZone.textContent = `${bookedTariff?.name ?? selectedText} · ${hoursInput.value || '—'} ч.`;
        summaryPrice.textContent = `${bookingPrice()} ₽`;
        syncQuickHourButtons();
    }

    function bookingDraft() {
        return {
            zone: zoneSelect.value,
            hours: Number(hoursInput.value),
            date: dateInput.value,
            time: timeInput.value,
            tariffId: bookedTariff?.id ?? null
        };
    }

    function updateBookingDraft() {
        updateBookingSummary();
        if (writeStorage(draftKey, bookingDraft()) && draftKey === DRAFT_KEY) guestNote.hidden = false;
    }

    function zoneName(zone) {
        const option = Array.from(zoneSelect.options).find((item) => item.value === zone);
        return option?.textContent.split(' (')[0];
    }

    function showSavedBooking(saved) {
        const arena = zoneName(saved?.zone);
        const hasBooking = Boolean(arena && typeof saved.date === 'string' && saved.time && saved.hours);
        bookingResult.hidden = profileVisit.hidden = !hasBooking;
        bookingSubmit.lastChild.textContent = hasBooking ? ' Обновить бронь' : ' Сохранить бронь';
        profileBookingLink.textContent = hasBooking ? 'Изменить бронь' : 'Выбрать арену';
        if (!hasBooking) {
            profileArena.textContent = 'Пока нет брони';
            profileVisit.textContent = bookingMessage.textContent = '';
            return;
        }
        const date = saved.date.split('-').reverse().join('.');
        profileArena.textContent = arena;
        profileVisit.textContent = `${date} в ${saved.time} · ${saved.hours} ч.`;
        bookingMessage.textContent = `Бронь ${saved.code} сохранена в этом браузере. ${saved.label}, ${saved.hours} ч., ${date} в ${saved.time} · ${saved.total} ₽.`;
    }

    function restoreBooking(email) {
        const suffix = email ? `:${email}` : '';
        bookingKey = BOOKING_KEY + suffix;
        draftKey = DRAFT_KEY + suffix;

        let saved = readStorage(bookingKey);
        let draft = readStorage(draftKey);
        guestNote.hidden = Boolean(email || (!saved && !draft));
        // Переносим гостевую бронь и черновик только в пустой профиль.
        if (email && !saved && !draft) {
            const guestBooking = readStorage(BOOKING_KEY);
            const guestDraft = readStorage(DRAFT_KEY);
            if (guestBooking && writeStorage(bookingKey, guestBooking)) {
                saved = guestBooking;
                localStorage.removeItem(BOOKING_KEY);
            }
            if (guestDraft && writeStorage(draftKey, guestDraft)) {
                draft = guestDraft;
                localStorage.removeItem(DRAFT_KEY);
            }
        }

        bookingForm.reset();
        bookedTariff = null;
        dateInput.min = dateInput.value = localDate();
        draft ??= saved;
        if (draft) {
            if (Object.hasOwn(ZONE_RATES, draft.zone)) zoneSelect.value = draft.zone;
            if (Number.isInteger(draft.hours) && draft.hours >= 1 && draft.hours <= 12) {
                hoursInput.value = draft.hours;
            }
            if (draft.date >= dateInput.min) dateInput.value = draft.date;
            if (/^\d{2}:\d{2}$/.test(draft.time)) timeInput.value = draft.time;
            bookedTariff = TARIFFS.find((item) => item.id === draft.tariffId
                && item.zoneKey === zoneSelect.value && item.hoursValue === Number(hoursInput.value)
                && (item.category !== 'night' || timeInput.value === '22:00')) ?? null;
        }
        updateBookingSummary();
        showSavedBooking(saved);
    }

    document.addEventListener('cyberzone:accountchange', (event) => restoreBooking(event.detail));
    window.addEventListener('storage', (event) => {
        if (event.key === bookingKey || event.key === null) showSavedBooking(readStorage(bookingKey));
    });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('[data-book-zone], [data-book-tariff]');
        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        bookedTariff = TARIFFS.find((item) => item.id === Number(link.dataset.bookTariff)) ?? null;
        zoneSelect.value = bookedTariff?.zoneKey ?? link.dataset.bookZone;
        if (bookedTariff) {
            hoursInput.value = bookedTariff.hoursValue;
            if (bookedTariff.category === 'night') timeInput.value = '22:00';
        }
        updateBookingDraft();
    });

    // Клики по карточкам каталога.
    gridEl?.addEventListener('click', (e) => {
        const addBtn = e.target.closest('[data-add-cart]');
        if (addBtn) {
            const id = Number(addBtn.dataset.addCart);
            const existing = cart.find((c) => c.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id, qty: 1 });
            }
            saveState();
            const product = TARIFFS.find((t) => t.id === id);
            showToast(`Добавлено в корзину: ${product ? product.name : 'тариф'}`);
            return;
        }

        const favBtn = e.target.closest('[data-fav-id]');
        if (favBtn) {
            const id = Number(favBtn.dataset.favId);
            if (favorites.includes(id)) {
                favorites = favorites.filter((f) => f !== id);
                showToast('Удалено из избранного');
            } else {
                favorites.push(id);
                showToast('Добавлено в избранное');
            }
            saveState();
            renderTariffs();
            gridEl.querySelector(`[data-fav-id="${id}"]`)?.focus({ preventScroll: true });
        }
    });

    // Быстрые кнопки часов в бронировании
    quickHourBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            hoursInput.value = btn.dataset.hours;
            hoursInput.dispatchEvent(new Event('input'));
        });
    });

    // Модалка корзины
    document.getElementById('open-cart-btn')?.addEventListener('click', (e) => {
        e.preventDefault();
        openCartModal();
    });
    document.getElementById('close-cart-btn')?.addEventListener('click', closeCartModal);
    cartToTariffs.addEventListener('click', closeCartModal);
    cartModal.addEventListener('click', (e) => {
        if (e.target === cartModal) closeCartModal();
    });

    cartItemsContainer?.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-cart-inc]');
        const dec = e.target.closest('[data-cart-dec]');
        const del = e.target.closest('[data-cart-del]');

        if (inc) {
            const id = Number(inc.dataset.cartInc);
            const item = cart.find((c) => c.id === id);
            if (item) item.qty += 1;
        } else if (dec) {
            const id = Number(dec.dataset.cartDec);
            const item = cart.find((c) => c.id === id);
            if (item) {
                item.qty -= 1;
                if (item.qty <= 0) cart = cart.filter((c) => c.id !== id);
            }
        } else if (del) {
            const id = Number(del.dataset.cartDel);
            cart = cart.filter((c) => c.id !== id);
        } else {
            return;
        }

        saveState();
        renderCartModal();
    });

    checkoutButton.addEventListener('click', () => {
        if (!cart.length) return;
        const order = { code: `CZ-${Date.now().toString(36).toUpperCase()}`, items: cart };
        if (!writeStorage(ORDER_KEY, order)) {
            showToast('Не удалось сохранить пробный заказ в браузере');
            return;
        }
        cart = [];
        saveState();
        renderCartModal();
        cartToTariffs.focus();
    });

    [zoneSelect, hoursInput, dateInput, timeInput].forEach((field) => {
        field.addEventListener('input', () => {
            if (bookedTariff && (bookedTariff.zoneKey !== zoneSelect.value
                || bookedTariff.hoursValue !== Number(hoursInput.value)
                || (bookedTariff.category === 'night' && timeInput.value !== '22:00'))) {
                bookedTariff = null;
            }
            updateBookingDraft();
        });
    });

    bookingForm.addEventListener('submit', (e) => {
        e.preventDefault();
        dateInput.min = localDate();
        if (!bookingForm.reportValidity()) return;
        const draft = bookingDraft();
        if (new Date(`${draft.date}T${draft.time}`) <= new Date()) {
            showToast('Выберите будущее время визита');
            return;
        }
        const booking = {
            ...draft,
            code: readStorage(bookingKey)?.code ?? `BK-${Date.now().toString(36).toUpperCase()}`,
            label: bookedTariff?.name ?? zoneName(draft.zone),
            total: bookingPrice()
        };
        if (!writeStorage(bookingKey, booking)) {
            showToast('Не удалось сохранить бронь в браузере');
            return;
        }
        updateBookingDraft();
        showSavedBooking(booking);
    });

    const reviewsList = document.getElementById('fe-reviews-list');
    const reviewForm = document.getElementById('fe-review-form');
    const reviewStatus = document.getElementById('fe-review-status');
    let localReviews = readStorage(REVIEWS_KEY, []);

    function addReviewCard(review) {
        const card = document.createElement('article');
        card.className = 'review-card';
        const header = document.createElement('div');
        header.className = 'review-card__header';
        const author = document.createElement('strong');
        author.className = 'review-card__author';
        author.textContent = review.name;
        const stars = document.createElement('span');
        stars.className = 'review-card__stars';
        stars.setAttribute('aria-label', `Оценка ${review.rating} из 5`);
        stars.textContent = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
        const comment = document.createElement('p');
        comment.className = 'review-card__text';
        comment.textContent = review.text;
        header.append(author, stars);
        card.append(header, comment);
        reviewsList.prepend(card);
    }

    localReviews.forEach(addReviewCard);
    reviewForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const data = new FormData(reviewForm);
        const name = data.get('name').trim();
        const text = data.get('text').trim();
        const rating = Number(data.get('rating'));
        if (name.length < 2 || text.length < 5) {
            reviewStatus.textContent = 'Введите имя от 2 символов и отзыв от 5 символов.';
            return;
        }
        const review = { name, rating, text };
        const updated = [...localReviews, review];
        if (!writeStorage(REVIEWS_KEY, updated)) {
            reviewStatus.textContent = 'Браузер не смог сохранить отзыв.';
            return;
        }
        localReviews = updated;
        addReviewCard(review);
        reviewForm.reset();
        reviewStatus.textContent = 'Отзыв сохранён и появился выше.';
    });

    const navLinks = document.querySelectorAll('#main-nav .nav__link');
    function updateNavigation() {
        const destination = location.hash || '#hero';
        navLinks.forEach((link) => {
            const current = link.hash === destination;
            link.classList.toggle('nav__link--active', current);
            if (current) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    }
    window.addEventListener('hashchange', updateNavigation);

    // Синхронизация aria-expanded в аккордеоне FAQ (дополнительно к main.js Accordion)
    document.querySelectorAll('.accordion-item').forEach((item) => {
        const header = item.querySelector('.accordion-header');
        if (!header) return;
        const observer = new MutationObserver(() => {
            header.setAttribute('aria-expanded', item.classList.contains('active') ? 'true' : 'false');
        });
        observer.observe(item, { attributes: true, attributeFilter: ['class'] });
    });

    // Первичный рендер
    updateNavigation();
    updateBadges();
    setCategoryFilter('all');
});
