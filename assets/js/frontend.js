/**
 * CYBERZONE — автономный фронтенд-скрипт для index.html
 * Работает без PHP и сервера: каталог (Kiberpride UX), залы и точка (Langame/Colizeum UX),
 * корзина, избранное, калькулятор бронирования и синхронизация доступности.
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

    let cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
    let favorites = JSON.parse(localStorage.getItem(FAV_KEY) || '[]');
    let activeCategory = 'all';
    let favoritesOnly = false;
    let searchQuery = '';
    let sortMode = 'popular';

    const gridEl = document.getElementById('tariffs-grid');
    const searchInput = document.getElementById('fe-search-input');
    const sortSelect = document.getElementById('fe-sort-select');
    const filterButtons = document.querySelectorAll('.filter-tab');
    const compareStripButtons = document.querySelectorAll('.format-pill-card');
    const favFilterChip = document.getElementById('fav-filter-chip');
    const headerFavLink = document.getElementById('header-fav-link');
    const cartBadge = document.getElementById('cart-badge');
    const favBadge = document.getElementById('favorites-count');
    const cartModal = document.getElementById('cart-modal');
    const cartItemsContainer = document.getElementById('cart-modal-items');
    const cartTotalEl = document.getElementById('cart-modal-total');
    const toastEl = document.getElementById('cz-toast');

    function showToast(text) {
        if (!toastEl) return;
        toastEl.textContent = text;
        toastEl.classList.add('show');
        clearTimeout(showToast._timer);
        showToast._timer = setTimeout(() => toastEl.classList.remove('show'), 2800);
    }

    function saveState() {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        localStorage.setItem(FAV_KEY, JSON.stringify(favorites));
        updateBadges();
    }

    function updateBadges() {
        const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
        if (cartBadge) {
            cartBadge.textContent = totalQty;
            cartBadge.classList.toggle('hidden', totalQty === 0);
        }
        if (favBadge) {
            favBadge.textContent = favorites.length;
            favBadge.hidden = favorites.length === 0;
        }
    }

    function setCategoryFilter(category) {
        activeCategory = category;
        filterButtons.forEach((b) => b.classList.toggle('active', b.dataset.category === category));
        compareStripButtons.forEach((b) => b.classList.toggle('active', b.dataset.categoryFilter === category));
        renderTariffs();
    }

    function renderTariffs() {
        if (!gridEl) return;

        let list = TARIFFS.filter((item) => {
            const matchesCategory = activeCategory === 'all' || item.category === activeCategory;
            const matchesFav = !favoritesOnly || favorites.includes(item.id);
            const q = searchQuery.trim().toLowerCase();
            const matchesSearch = !q
                || item.name.toLowerCase().includes(q)
                || item.desc.toLowerCase().includes(q)
                || item.categoryLabel.toLowerCase().includes(q)
                || item.duration.toLowerCase().includes(q);
            return matchesCategory && matchesFav && matchesSearch;
        });

        if (sortMode === 'price_asc') {
            list = [...list].sort((a, b) => a.price - b.price);
        } else if (sortMode === 'price_desc') {
            list = [...list].sort((a, b) => b.price - a.price);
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
                favoritesOnly = false;
                favFilterChip?.classList.remove('active');
                headerFavLink?.classList.remove('is-active');
                searchQuery = '';
                if (searchInput) searchInput.value = '';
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
                                aria-label="Добавить в избранное">${isFav ? '❤️' : '🤍'}</button>
                    </div>
                    <div class="card__body">
                        <div class="card__top-meta">
                            <span class="card__category">${item.categoryLabel}</span>
                            <span class="card__rating"><span class="card__rating-star">★</span> ${item.rating}</span>
                        </div>
                        <h3 class="card__title">
                            <a href="#booking"
                               data-select-tariff="${item.name}"
                               ${item.zoneKey ? `data-zone="${item.zoneKey}"` : ''}
                               ${item.hoursValue ? `data-hours="${item.hoursValue}"` : ''}>${item.name}</a>
                        </h3>
                        <p class="card__desc">${item.desc}</p>
                        <div class="card__meta">
                            <span class="card__duration">⏱️ ${item.duration}</span>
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

        if (cart.length === 0) {
            cartItemsContainer.innerHTML = '<p style="color: var(--cz-muted); margin: 8px 0 20px;">Корзина пока пуста. Добавьте тарифы или напитки из каталога.</p>';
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
        cartModal?.classList.add('open');
    }

    function closeCartModal() {
        cartModal?.classList.remove('open');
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

    function toggleFavoritesFilter() {
        favoritesOnly = !favoritesOnly;
        favFilterChip?.classList.toggle('active', favoritesOnly);
        headerFavLink?.classList.toggle('is-active', favoritesOnly);
        renderTariffs();
    }

    favFilterChip?.addEventListener('click', toggleFavoritesFilter);

    headerFavLink?.addEventListener('click', (e) => {
        e.preventDefault();
        if (!favorites.length && !favoritesOnly) {
            showToast('Отметьте сердечком понравившиеся тарифы ❤️');
        } else {
            toggleFavoritesFilter();
        }
        document.getElementById('tariffs')?.scrollIntoView({ behavior: 'smooth' });
    });

    sortSelect?.addEventListener('change', () => {
        sortMode = sortSelect.value;
        renderTariffs();
    });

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
    const summaryPrice = document.getElementById('booking-summary-price');
    const summaryZone = document.getElementById('booking-summary-zone');
    const bookingForm = document.getElementById('fe-booking-form');
    const bookingResult = document.getElementById('booking-result');
    const quickHourBtns = document.querySelectorAll('.quick-hour-btn');

    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
        dateInput.value = today;
    }

    function syncQuickHourButtons() {
        if (!hoursInput) return;
        const val = Number(hoursInput.value);
        quickHourBtns.forEach((btn) => {
            btn.classList.toggle('active', Number(btn.dataset.hours) === val);
        });
    }

    function updateBookingSummary() {
        if (!zoneSelect || !hoursInput || !summaryPrice || !summaryZone) return;
        const zone = zoneSelect.value;
        const hours = Math.max(1, Math.min(12, Number(hoursInput.value) || 1));
        const rate = ZONE_RATES[zone] || 150;
        const total = rate * hours;
        const selectedText = zoneSelect.options[zoneSelect.selectedIndex]?.text || '';
        summaryZone.textContent = `${selectedText} • ${hours} ч.`;
        summaryPrice.textContent = `${total} ₽`;
        syncQuickHourButtons();
    }

    function selectZoneAndScroll(zone, hours) {
        if (zone && zoneSelect) {
            zoneSelect.value = zone;
        }
        if (hours && hoursInput) {
            hoursInput.value = Math.max(1, Math.min(12, Number(hours)));
        }
        updateBookingSummary();
        document.getElementById('booking')?.scrollIntoView({ behavior: 'smooth' });
    }

    // Клики по карточкам (корзина, избранное, выбор тарифа в бронь)
    gridEl?.addEventListener('click', (e) => {
        const tariffLink = e.target.closest('[data-select-tariff]');
        if (tariffLink) {
            e.preventDefault();
            const zone = tariffLink.dataset.zone;
            const hours = tariffLink.dataset.hours;
            selectZoneAndScroll(zone, hours);
            showToast(`Выбран формат: ${tariffLink.dataset.selectTariff}`);
            return;
        }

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
                showToast('Добавлено в избранное ❤️');
            }
            saveState();
            renderTariffs();
        }
    });

    // Быстрый выбор зоны из карточек залов
    document.querySelectorAll('[data-book-zone]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            selectZoneAndScroll(btn.dataset.bookZone);
        });
    });

    // Быстрые кнопки часов в бронировании
    quickHourBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!hoursInput) return;
            hoursInput.value = btn.dataset.hours || '3';
            updateBookingSummary();
        });
    });

    // Модалка корзины
    document.getElementById('open-cart-btn')?.addEventListener('click', (e) => {
        e.preventDefault();
        openCartModal();
    });
    document.getElementById('close-cart-btn')?.addEventListener('click', closeCartModal);
    cartModal?.addEventListener('click', (e) => {
        if (e.target === cartModal) closeCartModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && cartModal?.classList.contains('open')) {
            closeCartModal();
        }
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

    document.getElementById('checkout-btn')?.addEventListener('click', () => {
        if (cart.length === 0) {
            showToast('Сначала добавьте хотя бы один тариф в корзину');
            return;
        }
        const orderNum = `CZ-${Math.floor(100000 + Math.random() * 900000)}`;
        cart = [];
        saveState();
        renderCartModal();
        closeCartModal();
        showToast(`Заказ ${orderNum} оформлен! Ждём вас в клубе.`);
    });

    zoneSelect?.addEventListener('change', updateBookingSummary);
    hoursInput?.addEventListener('input', updateBookingSummary);
    updateBookingSummary();

    bookingForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        const name = document.getElementById('booking-name')?.value.trim();
        const phone = document.getElementById('booking-phone')?.value.trim();
        const time = document.getElementById('booking-time')?.value;

        if (!name || name.length < 2) {
            showToast('Укажите ваше имя (минимум 2 символа)');
            return;
        }
        if (!phone || phone.length < 6) {
            showToast('Укажите корректный номер телефона');
            return;
        }

        const code = `BK-${Math.floor(1000 + Math.random() * 9000)}`;
        if (bookingResult) {
            bookingResult.hidden = false;
            bookingResult.innerHTML = `✅ Бронь <strong>${code}</strong> подтверждена для <strong>${name}</strong> на ${dateInput?.value || 'сегодня'} в ${time}. Итого: <strong>${summaryPrice?.textContent}</strong>.`;
        }
        showToast(`Место забронировано (${code})!`);
        bookingForm.reset();
        if (dateInput) dateInput.value = new Date().toISOString().split('T')[0];
        updateBookingSummary();
    });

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
    updateBadges();
    renderTariffs();
});
