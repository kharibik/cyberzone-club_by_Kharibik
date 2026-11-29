/**
 * CyberZone — Компьютерный клуб
 * Главный JavaScript-файл
 * Все компоненты написаны на чистом ES6+ без внешних зависимостей
 */

'use strict';

/* ============================================================
   1. БУРГЕР-МЕНЮ (мобильная навигация)
   ============================================================ */
const BurgerMenu = (() => {
    let burger = null;
    let nav = null;
    let overlay = null;

    /** Переключить состояние меню */
    function toggle() {
        if (!burger || !nav) return;
        const isOpen = burger.classList.toggle('active');
        nav.classList.toggle('active');
        document.body.classList.toggle('no-scroll', isOpen);

        // Создаём/убираем оверлей
        if (isOpen) {
            _createOverlay();
        } else {
            _removeOverlay();
        }
    }

    /** Закрыть меню */
    function close() {
        if (!burger || !nav) return;
        burger.classList.remove('active');
        nav.classList.remove('active');
        document.body.classList.remove('no-scroll');
        _removeOverlay();
    }

    /** Создать затемняющий оверлей */
    function _createOverlay() {
        if (overlay) return;
        overlay = document.createElement('div');
        overlay.className = 'burger-overlay';
        overlay.addEventListener('click', close);
        document.body.appendChild(overlay);
        // Принудительный reflow для анимации
        overlay.offsetHeight;
        overlay.classList.add('visible');
    }

    /** Удалить оверлей */
    function _removeOverlay() {
        if (!overlay) return;
        overlay.classList.remove('visible');
        overlay.addEventListener('transitionend', () => {
            overlay?.remove();
            overlay = null;
        }, { once: true });
    }

    /** Инициализация */
    function init() {
        burger = document.querySelector('.burger');
        nav = document.querySelector('.nav-menu');
        if (!burger || !nav) return;

        burger.addEventListener('click', toggle);

        // Закрываем при клике на ссылку внутри меню
        nav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', close);
        });

        // Закрываем по Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && burger.classList.contains('active')) {
                close();
            }
        });
    }

    return { init, toggle, close };
})();


/* ============================================================
   2. СЛАЙДЕР / КАРУСЕЛЬ (hero-секция)
   ============================================================ */
const HeroSlider = (() => {
    let slider = null;
    let slides = [];
    let dots = [];
    let currentIndex = 0;
    let autoplayInterval = null;
    let touchStartX = 0;
    let touchEndX = 0;
    const AUTOPLAY_DELAY = 5000;
    const SWIPE_THRESHOLD = 50;

    /** Перейти к слайду по индексу */
    function goTo(index) {
        if (!slides.length) return;
        // Убираем активный класс у текущего слайда и точки
        slides[currentIndex]?.classList.remove('active');
        dots[currentIndex]?.classList.remove('active');

        // Нормализуем индекс
        currentIndex = (index + slides.length) % slides.length;

        // Активируем новый слайд и точку
        slides[currentIndex]?.classList.add('active');
        dots[currentIndex]?.classList.add('active');

        // Если слайдер использует transform вместо display
        const track = slider.querySelector('.slider-track');
        if (track) {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
        }
    }

    /** Следующий слайд */
    function next() {
        goTo(currentIndex + 1);
    }

    /** Предыдущий слайд */
    function prev() {
        goTo(currentIndex - 1);
    }

    /** Запустить автопрокрутку */
    function startAutoplay() {
        stopAutoplay();
        autoplayInterval = setInterval(next, AUTOPLAY_DELAY);
    }

    /** Остановить автопрокрутку */
    function stopAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
            autoplayInterval = null;
        }
    }

    /** Создать точки-индикаторы */
    function _createDots() {
        const dotsContainer = slider.querySelector('.slider-dots');
        if (!dotsContainer) return;
        dotsContainer.innerHTML = '';

        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = `slider-dot${i === 0 ? ' active' : ''}`;
            dot.setAttribute('aria-label', `Слайд ${i + 1}`);
            dot.addEventListener('click', () => {
                goTo(i);
                startAutoplay(); // Перезапускаем таймер
            });
            dotsContainer.appendChild(dot);
            dots.push(dot);
        });
    }

    /** Обработка свайпов на тач-устройствах */
    function _handleTouchStart(e) {
        touchStartX = e.changedTouches[0].screenX;
    }

    function _handleTouchEnd(e) {
        touchEndX = e.changedTouches[0].screenX;
        const diff = touchStartX - touchEndX;
        if (Math.abs(diff) > SWIPE_THRESHOLD) {
            if (diff > 0) {
                next();
            } else {
                prev();
            }
            startAutoplay();
        }
    }

    /** Инициализация */
    function init() {
        slider = document.querySelector('.hero-slider');
        if (!slider) return;

        slides = Array.from(slider.querySelectorAll('.slide'));
        if (!slides.length) return;

        // Первый слайд — активный
        slides[0]?.classList.add('active');

        // Создаём точки
        _createDots();

        // Кнопки вперёд/назад
        const prevBtn = slider.querySelector('.slider-prev');
        const nextBtn = slider.querySelector('.slider-next');
        prevBtn?.addEventListener('click', () => { prev(); startAutoplay(); });
        nextBtn?.addEventListener('click', () => { next(); startAutoplay(); });

        // Пауза при наведении
        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);

        // Поддержка свайпов
        slider.addEventListener('touchstart', _handleTouchStart, { passive: true });
        slider.addEventListener('touchend', _handleTouchEnd, { passive: true });

        // Запускаем автопрокрутку
        startAutoplay();
    }

    return { init, goTo, next, prev, startAutoplay, stopAutoplay };
})();


/* ============================================================
   3. МОДАЛЬНЫЕ ОКНА
   ============================================================ */
const Modal = (() => {
    let activeModal = null;
    let previouslyFocused = null;

    /** Открыть модальное окно по ID */
    function open(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;

        // Сохраняем элемент, который был в фокусе до открытия
        previouslyFocused = document.activeElement;

        activeModal = modal;
        modal.classList.add('active');
        document.body.classList.add('no-scroll');

        // Фокусируемся на первом интерактивном элементе
        const firstFocusable = _getFocusableElements(modal)[0];
        firstFocusable?.focus();
    }

    /** Закрыть текущее модальное окно */
    function close() {
        if (!activeModal) return;

        activeModal.classList.remove('active');
        document.body.classList.remove('no-scroll');

        // Возвращаем фокус
        previouslyFocused?.focus();
        activeModal = null;
        previouslyFocused = null;
    }

    /** Получить все фокусируемые элементы внутри контейнера */
    function _getFocusableElements(container) {
        return Array.from(container.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        ));
    }

    /** Ловушка фокуса — фокус не выходит за пределы модалки */
    function _trapFocus(e) {
        if (!activeModal) return;

        const focusable = _getFocusableElements(activeModal);
        if (!focusable.length) return;

        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    }

    /** Инициализация */
    function init() {
        // Кнопки открытия модалок (data-modal="modalId")
        document.querySelectorAll('[data-modal]').forEach(trigger => {
            trigger.addEventListener('click', (e) => {
                e.preventDefault();
                open(trigger.dataset.modal);
            });
        });

        // Кнопки закрытия внутри модалки
        document.querySelectorAll('.modal-close, [data-modal-close]').forEach(btn => {
            btn.addEventListener('click', close);
        });

        // Закрытие по клику на оверлей
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    close();
                }
            });
        });

        // Закрытие по Escape и ловушка фокуса
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                close();
            }
            if (e.key === 'Tab' && activeModal) {
                _trapFocus(e);
            }
        });
    }

    return { init, open, close };
})();


/* ============================================================
   4. АККОРДЕОН (FAQ)
   ============================================================ */
const Accordion = (() => {
    /**
     * @param {boolean} singleOpen — если true, только один элемент открыт одновременно
     */
    function init(singleOpen = true) {
        const accordions = document.querySelectorAll('.accordion');

        accordions.forEach(accordion => {
            const items = accordion.querySelectorAll('.accordion-item');
            const isSingle = accordion.dataset.single !== undefined
                ? accordion.dataset.single !== 'false'
                : singleOpen;

            items.forEach(item => {
                const header = item.querySelector('.accordion-header');
                const body = item.querySelector('.accordion-body');
                if (!header || !body) return;

                // Начальная высота для закрытых элементов
                if (!item.classList.contains('active')) {
                    body.style.maxHeight = '0';
                    body.style.overflow = 'hidden';
                } else {
                    body.style.maxHeight = body.scrollHeight + 'px';
                    body.style.overflow = 'hidden';
                }

                header.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');

                    // Если режим «один открытый» — закрываем остальные
                    if (isSingle) {
                        items.forEach(otherItem => {
                            if (otherItem !== item && otherItem.classList.contains('active')) {
                                _closeItem(otherItem);
                            }
                        });
                    }

                    // Переключаем текущий элемент
                    if (isActive) {
                        _closeItem(item);
                    } else {
                        _openItem(item);
                    }
                });
            });
        });
    }

    /** Открыть элемент аккордеона */
    function _openItem(item) {
        const body = item.querySelector('.accordion-body');
        if (!body) return;
        item.classList.add('active');
        body.style.maxHeight = body.scrollHeight + 'px';

        // Поворачиваем стрелку (через CSS класс)
        const arrow = item.querySelector('.accordion-arrow');
        arrow?.classList.add('rotated');
    }

    /** Закрыть элемент аккордеона */
    function _closeItem(item) {
        const body = item.querySelector('.accordion-body');
        if (!body) return;
        item.classList.remove('active');
        body.style.maxHeight = '0';

        const arrow = item.querySelector('.accordion-arrow');
        arrow?.classList.remove('rotated');
    }

    return { init };
})();


/* ============================================================
   5. КОРЗИНА (клиентская, localStorage)
   ============================================================ */
const Cart = (() => {
    const STORAGE_KEY = 'cyberzone_cart';

    /** Получить корзину из localStorage */
    function getCart() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        } catch {
            return [];
        }
    }

    /** Сохранить корзину в localStorage */
    function _saveCart(cart) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cart));
        _fireEvent();
        updateCartBadge();
    }

    /** Отправить пользовательское событие обновления корзины */
    function _fireEvent() {
        document.dispatchEvent(new CustomEvent('cartUpdated', {
            detail: { cart: getCart(), total: getCartTotal(), count: getCartCount() }
        }));
    }

    /** Добавить товар в корзину */
    function addToCart(productId, name, price, image) {
        const cart = getCart();
        const existingIndex = cart.findIndex(item => item.id === productId);

        if (existingIndex !== -1) {
            cart[existingIndex].quantity += 1;
        } else {
            cart.push({
                id: productId,
                name: name,
                price: parseFloat(price),
                image: image || '',
                quantity: 1
            });
        }

        _saveCart(cart);
    }

    /** Удалить товар из корзины */
    function removeFromCart(productId) {
        let cart = getCart();
        cart = cart.filter(item => item.id !== productId);
        _saveCart(cart);
    }

    /** Обновить количество товара (не менее 1) */
    function updateQuantity(productId, quantity) {
        const qty = Math.max(1, parseInt(quantity, 10) || 1);
        const cart = getCart();
        const item = cart.find(i => i.id === productId);
        if (item) {
            item.quantity = qty;
            _saveCart(cart);
        }
    }

    /** Общая сумма корзины */
    function getCartTotal() {
        return getCart().reduce((sum, item) => sum + item.price * item.quantity, 0);
    }

    /** Количество товаров в корзине */
    function getCartCount() {
        return getCart().reduce((count, item) => count + item.quantity, 0);
    }

    /** Обновить бейдж (счётчик) в шапке */
    function updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        if (!badge) return;
        const count = getCartCount();
        badge.textContent = count;
        badge.style.display = count > 0 ? '' : 'none';
    }

    /** Отрисовать корзину на странице корзины */
    function renderCart() {
        const container = document.querySelector('.cart-items');
        const totalEl = document.querySelector('.cart-total-value');
        const emptyMsg = document.querySelector('.cart-empty');

        if (!container) return;

        const cart = getCart();

        // Пустая корзина
        if (cart.length === 0) {
            container.innerHTML = '';
            if (emptyMsg) emptyMsg.style.display = '';
            if (totalEl) totalEl.textContent = '0 ₽';
            return;
        }

        if (emptyMsg) emptyMsg.style.display = 'none';

        container.innerHTML = cart.map(item => `
            <div class="cart-item" data-product-id="${item.id}">
                <div class="cart-item__image">
                    <img src="${_escapeHtml(item.image)}" alt="${_escapeHtml(item.name)}" loading="lazy">
                </div>
                <div class="cart-item__info">
                    <h3 class="cart-item__name">${_escapeHtml(item.name)}</h3>
                    <p class="cart-item__price">${_formatPrice(item.price)} ₽</p>
                </div>
                <div class="cart-item__quantity">
                    <button class="qty-btn qty-minus" data-id="${item.id}" aria-label="Уменьшить">−</button>
                    <input type="number" class="qty-input" value="${item.quantity}" min="1" max="99" data-id="${item.id}">
                    <button class="qty-btn qty-plus" data-id="${item.id}" aria-label="Увеличить">+</button>
                </div>
                <div class="cart-item__subtotal">
                    ${_formatPrice(item.price * item.quantity)} ₽
                </div>
                <button class="cart-item__remove" data-id="${item.id}" aria-label="Удалить">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        `).join('');

        // Общая сумма
        if (totalEl) {
            totalEl.textContent = _formatPrice(getCartTotal()) + ' ₽';
        }

        // Навешиваем обработчики на кнопки количества и удаления
        container.querySelectorAll('.qty-minus').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const item = getCart().find(i => i.id === id);
                if (item && item.quantity > 1) {
                    updateQuantity(id, item.quantity - 1);
                    renderCart();
                }
            });
        });

        container.querySelectorAll('.qty-plus').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.id;
                const item = getCart().find(i => i.id === id);
                if (item) {
                    updateQuantity(id, item.quantity + 1);
                    renderCart();
                }
            });
        });

        container.querySelectorAll('.qty-input').forEach(input => {
            input.addEventListener('change', () => {
                updateQuantity(input.dataset.id, input.value);
                renderCart();
            });
        });

        container.querySelectorAll('.cart-item__remove').forEach(btn => {
            btn.addEventListener('click', () => {
                removeFromCart(btn.dataset.id);
                renderCart();
            });
        });
    }

    /** Очистить всю корзину */
    function clearCart() {
        localStorage.removeItem(STORAGE_KEY);
        _fireEvent();
        updateCartBadge();
    }

    /** Инициализация */
    function init() {
        updateCartBadge();

        // Если мы на странице корзины — рендерим содержимое
        if (document.querySelector('.cart-items')) {
            renderCart();
        }

        // Кнопки «Добавить в корзину» по всему сайту
        document.querySelectorAll('[data-add-to-cart]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const { productId, productName, productPrice, productImage } = btn.dataset;
                addToCart(productId, productName, productPrice, productImage);
                FlashMessage.show('Товар добавлен в корзину', 'success');
            });
        });

        // Кнопка «Очистить корзину»
        document.querySelector('.cart-clear')?.addEventListener('click', (e) => {
            e.preventDefault();
            clearCart();
            renderCart();
        });
    }

    return { init, addToCart, removeFromCart, updateQuantity, getCart, getCartTotal, getCartCount, updateCartBadge, renderCart, clearCart };
})();


/* ============================================================
   6. ВАЛИДАЦИЯ ФОРМ (клиентская)
   ============================================================ */
const FormValidator = (() => {
    const EMAIL_REGEX = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
    const PHONE_REGEX = /^(\+7|8)\s?\(?\d{3}\)?\s?\d{3}[-\s]?\d{2}[-\s]?\d{2}$/;

    /** Проверить: поле не пустое */
    function validateRequired(field) {
        const value = field.value.trim();
        if (!value) {
            showError(field, 'Это поле обязательно для заполнения');
            return false;
        }
        clearError(field);
        return true;
    }

    /** Проверить: email */
    function validateEmail(field) {
        const value = field.value.trim();
        if (!value) return validateRequired(field);
        if (!EMAIL_REGEX.test(value)) {
            showError(field, 'Введите корректный email-адрес');
            return false;
        }
        clearError(field);
        return true;
    }

    /** Проверить: телефон (российский формат) */
    function validatePhone(field) {
        const value = field.value.trim();
        if (!value) return validateRequired(field);
        if (!PHONE_REGEX.test(value)) {
            showError(field, 'Введите номер в формате +7 (XXX) XXX-XX-XX');
            return false;
        }
        clearError(field);
        return true;
    }

    /** Проверить: пароль (мин. 8 символов, цифра, заглавная буква) */
    function validatePassword(field) {
        const value = field.value;
        if (value.length < 8) {
            showError(field, 'Пароль должен быть не менее 8 символов');
            return false;
        }
        if (!/\d/.test(value)) {
            showError(field, 'Пароль должен содержать хотя бы одну цифру');
            return false;
        }
        if (!/[A-ZА-ЯЁ]/.test(value)) {
            showError(field, 'Пароль должен содержать хотя бы одну заглавную букву');
            return false;
        }
        clearError(field);
        return true;
    }

    /** Проверить: пароли совпадают */
    function validatePasswordMatch(passField, confirmField) {
        if (passField.value !== confirmField.value) {
            showError(confirmField, 'Пароли не совпадают');
            return false;
        }
        clearError(confirmField);
        return true;
    }

    /** Проверить: минимальная длина */
    function validateMinLength(field, min) {
        if (field.value.trim().length < min) {
            showError(field, `Минимальная длина — ${min} символов`);
            return false;
        }
        clearError(field);
        return true;
    }

    /** Проверить: максимальная длина */
    function validateMaxLength(field, max) {
        if (field.value.trim().length > max) {
            showError(field, `Максимальная длина — ${max} символов`);
            return false;
        }
        clearError(field);
        return true;
    }

    /** Показать ошибку под полем */
    function showError(field, message) {
        clearError(field);
        field.classList.add('input-error');

        const errorEl = document.createElement('span');
        errorEl.className = 'field-error';
        errorEl.textContent = message;

        // Вставляем после поля (или после его обёртки)
        const wrapper = field.closest('.form-group') || field.parentElement;
        wrapper.appendChild(errorEl);
    }

    /** Убрать ошибку у поля */
    function clearError(field) {
        field.classList.remove('input-error');
        const wrapper = field.closest('.form-group') || field.parentElement;
        const existing = wrapper.querySelector('.field-error');
        existing?.remove();
    }

    /** Валидировать всю форму (поля с атрибутом data-validate) */
    function validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('[data-validate]');

        fields.forEach(field => {
            const rules = field.dataset.validate.split(',').map(r => r.trim());

            rules.forEach(rule => {
                let result = true;

                switch (rule) {
                    case 'required':
                        result = validateRequired(field);
                        break;
                    case 'email':
                        result = validateEmail(field);
                        break;
                    case 'phone':
                        result = validatePhone(field);
                        break;
                    case 'password':
                        result = validatePassword(field);
                        break;
                    default:
                        // minLength:N
                        if (rule.startsWith('minLength:')) {
                            const min = parseInt(rule.split(':')[1], 10);
                            result = validateMinLength(field, min);
                        }
                        // maxLength:N
                        if (rule.startsWith('maxLength:')) {
                            const max = parseInt(rule.split(':')[1], 10);
                            result = validateMaxLength(field, max);
                        }
                        // match:fieldName
                        if (rule.startsWith('match:')) {
                            const targetName = rule.split(':')[1];
                            const targetField = form.querySelector(`[name="${targetName}"]`);
                            if (targetField) {
                                result = validatePasswordMatch(targetField, field);
                            }
                        }
                        break;
                }

                if (!result) isValid = false;
            });
        });

        return isValid;
    }

    /** Инициализация — навешиваем обработчики на формы */
    function init() {
        // Валидация в реальном времени (blur)
        document.querySelectorAll('[data-validate]').forEach(field => {
            field.addEventListener('blur', () => {
                const form = field.closest('form');
                if (!form) return;
                const rules = field.dataset.validate.split(',').map(r => r.trim());
                rules.forEach(rule => {
                    switch (rule) {
                        case 'required': validateRequired(field); break;
                        case 'email': validateEmail(field); break;
                        case 'phone': validatePhone(field); break;
                        case 'password': validatePassword(field); break;
                        default:
                            if (rule.startsWith('minLength:')) {
                                validateMinLength(field, parseInt(rule.split(':')[1], 10));
                            }
                            if (rule.startsWith('maxLength:')) {
                                validateMaxLength(field, parseInt(rule.split(':')[1], 10));
                            }
                            if (rule.startsWith('match:')) {
                                const target = field.closest('form')?.querySelector(`[name="${rule.split(':')[1]}"]`);
                                if (target) validatePasswordMatch(target, field);
                            }
                            break;
                    }
                });
            });

            // Убираем ошибку при вводе
            field.addEventListener('input', () => {
                clearError(field);
            });
        });

        // Валидация при отправке формы
        document.querySelectorAll('form[data-validate-form]').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!validateForm(form)) {
                    e.preventDefault();
                    // Прокрутить к первой ошибке
                    const firstError = form.querySelector('.input-error');
                    firstError?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        });
    }

    return {
        init, validateRequired, validateEmail, validatePhone,
        validatePassword, validatePasswordMatch, validateMinLength,
        validateMaxLength, showError, clearError, validateForm
    };
})();


/* ============================================================
   7. ПОИСК (живой, с debounce)
   ============================================================ */
const Search = (() => {
    let input = null;
    let dropdown = null;
    let results = [];
    let activeIndex = -1;
    let debounceTimer = null;
    const DEBOUNCE_DELAY = 300;

    /** Задержка перед поиском (debounce) */
    function _debounce(fn, delay) {
        return (...args) => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => fn(...args), delay);
        };
    }

    /** Выполнить поиск */
    async function _performSearch(query) {
        if (!query || query.length < 2) {
            _hideDropdown();
            return;
        }

        try {
            const response = await fetch(`/search.php?q=${encodeURIComponent(query)}`);
            if (!response.ok) throw new Error('Ошибка сети');
            const data = await response.json();
            _renderResults(data.results || []);
        } catch (error) {
            console.error('Ошибка поиска:', error);
            _renderResults([]);
        }
    }

    /** Отрисовать результаты поиска */
    function _renderResults(items) {
        if (!dropdown) return;

        results = items;
        activeIndex = -1;

        if (items.length === 0) {
            dropdown.innerHTML = '<div class="search-no-results">Ничего не найдено</div>';
        } else {
            dropdown.innerHTML = items.map((item, i) => `
                <a href="${_escapeHtml(item.url)}" class="search-result-item" data-index="${i}">
                    ${item.image ? `<img src="${_escapeHtml(item.image)}" alt="" class="search-result-image">` : ''}
                    <div class="search-result-info">
                        <span class="search-result-name">${_escapeHtml(item.name)}</span>
                        ${item.price ? `<span class="search-result-price">${_formatPrice(item.price)} ₽</span>` : ''}
                    </div>
                </a>
            `).join('');
        }

        _showDropdown();
    }

    /** Показать выпадающий список */
    function _showDropdown() {
        dropdown?.classList.add('active');
    }

    /** Скрыть выпадающий список */
    function _hideDropdown() {
        dropdown?.classList.remove('active');
        activeIndex = -1;
    }

    /** Навигация стрелками по результатам */
    function _handleKeyboard(e) {
        const items = dropdown?.querySelectorAll('.search-result-item');
        if (!items || !items.length) return;

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                activeIndex = Math.min(activeIndex + 1, items.length - 1);
                _highlightResult(items);
                break;
            case 'ArrowUp':
                e.preventDefault();
                activeIndex = Math.max(activeIndex - 1, 0);
                _highlightResult(items);
                break;
            case 'Enter':
                if (activeIndex >= 0 && items[activeIndex]) {
                    e.preventDefault();
                    items[activeIndex].click();
                }
                break;
            case 'Escape':
                _hideDropdown();
                input?.blur();
                break;
        }
    }

    /** Подсветить активный результат */
    function _highlightResult(items) {
        items.forEach((item, i) => {
            item.classList.toggle('highlighted', i === activeIndex);
        });
        // Прокрутить к видимому элементу
        items[activeIndex]?.scrollIntoView({ block: 'nearest' });
    }

    /** Инициализация */
    function init() {
        input = document.querySelector('.search-input');
        dropdown = document.querySelector('.search-dropdown');
        if (!input) return;

        // Создаём dropdown, если его нет в разметке
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'search-dropdown';
            input.parentElement.style.position = 'relative';
            input.parentElement.appendChild(dropdown);
        }

        // Живой поиск с задержкой
        const debouncedSearch = _debounce(_performSearch, DEBOUNCE_DELAY);
        input.addEventListener('input', () => {
            debouncedSearch(input.value.trim());
        });

        // Навигация клавиатурой
        input.addEventListener('keydown', _handleKeyboard);

        // Закрытие при клике вне
        document.addEventListener('click', (e) => {
            if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                _hideDropdown();
            }
        });

        // Показать при фокусе, если есть содержимое
        input.addEventListener('focus', () => {
            if (dropdown.innerHTML.trim()) {
                _showDropdown();
            }
        });
    }

    return { init };
})();


/* ============================================================
   8. ФИЛЬТРЫ И СОРТИРОВКА (страница каталога)
   ============================================================ */
const CatalogFilter = (() => {
    let filterForm = null;

    /** Собрать параметры фильтра из формы */
    function _getFilterParams() {
        if (!filterForm) return {};
        const formData = new FormData(filterForm);
        const params = {};

        for (const [key, value] of formData.entries()) {
            if (value) {
                params[key] = value;
            }
        }

        return params;
    }

    /** Обновить URL с параметрами фильтра */
    function _updateURL(params) {
        const url = new URL(window.location);
        // Очищаем старые параметры фильтра
        for (const key of [...url.searchParams.keys()]) {
            if (key !== 'page') { // Сохраняем пагинацию отдельно, если нужно
                url.searchParams.delete(key);
            }
        }
        // Добавляем новые
        for (const [key, value] of Object.entries(params)) {
            url.searchParams.set(key, value);
        }
        // Сбрасываем на первую страницу при смене фильтров
        url.searchParams.delete('page');

        window.history.pushState({}, '', url);
    }

    /** Применить фильтр (отправка формы) */
    function applyFilter() {
        const params = _getFilterParams();
        _updateURL(params);
        filterForm?.submit();
    }

    /** Сбросить фильтр */
    function resetFilter() {
        if (!filterForm) return;
        filterForm.reset();
        const url = new URL(window.location);
        url.search = '';
        window.history.pushState({}, '', url);
        filterForm.submit();
    }

    /** Инициализация */
    function init() {
        filterForm = document.querySelector('.filter-form');
        if (!filterForm) return;

        // Сортировка — мгновенная смена при выборе
        const sortSelect = document.querySelector('.sort-select, [name="sort"]');
        sortSelect?.addEventListener('change', () => {
            applyFilter();
        });

        // Кнопка «Применить фильтр»
        filterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            applyFilter();
        });

        // Кнопка «Сбросить»
        const resetBtn = filterForm.querySelector('.filter-reset');
        resetBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            resetFilter();
        });

        // Ползунок цены — обновление отображения
        const priceMin = filterForm.querySelector('[name="price_min"]');
        const priceMax = filterForm.querySelector('[name="price_max"]');
        const priceDisplay = filterForm.querySelector('.price-range-display');

        const updatePriceDisplay = () => {
            if (priceDisplay && priceMin && priceMax) {
                priceDisplay.textContent = `${_formatPrice(priceMin.value)} ₽ — ${_formatPrice(priceMax.value)} ₽`;
            }
        };

        priceMin?.addEventListener('input', updatePriceDisplay);
        priceMax?.addEventListener('input', updatePriceDisplay);

        // Категории — чекбоксы
        filterForm.querySelectorAll('[name="category"]').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                // Можно применять сразу или ждать кнопки
            });
        });
    }

    return { init, applyFilter, resetFilter };
})();


/* ============================================================
   9. ГАЛЕРЕЯ ИЗОБРАЖЕНИЙ (страница товара)
   ============================================================ */
const ImageGallery = (() => {
    let mainImage = null;
    let thumbnails = [];
    let lightbox = null;
    let lightboxImg = null;
    let images = [];
    let currentImageIndex = 0;

    /** Сменить главное изображение */
    function _setMainImage(src, index) {
        if (!mainImage) return;
        mainImage.src = src;
        mainImage.dataset.index = index;
        currentImageIndex = index;

        // Обновить активную миниатюру
        thumbnails.forEach((thumb, i) => {
            thumb.classList.toggle('active', i === index);
        });
    }

    /** Открыть лайтбокс */
    function _openLightbox(index) {
        if (!lightbox) _createLightbox();
        currentImageIndex = index;
        lightboxImg.src = images[index];
        lightbox.classList.add('active');
        document.body.classList.add('no-scroll');
    }

    /** Закрыть лайтбокс */
    function _closeLightbox() {
        lightbox?.classList.remove('active');
        document.body.classList.remove('no-scroll');
    }

    /** Создать элемент лайтбокса */
    function _createLightbox() {
        lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-overlay"></div>
            <div class="lightbox-content">
                <button class="lightbox-close" aria-label="Закрыть">&times;</button>
                <button class="lightbox-prev" aria-label="Предыдущее">&lsaquo;</button>
                <img class="lightbox-image" src="" alt="Увеличенное изображение">
                <button class="lightbox-next" aria-label="Следующее">&rsaquo;</button>
            </div>
        `;
        document.body.appendChild(lightbox);

        lightboxImg = lightbox.querySelector('.lightbox-image');

        // Обработчики
        lightbox.querySelector('.lightbox-close').addEventListener('click', _closeLightbox);
        lightbox.querySelector('.lightbox-overlay').addEventListener('click', _closeLightbox);
        lightbox.querySelector('.lightbox-prev').addEventListener('click', () => {
            currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
            lightboxImg.src = images[currentImageIndex];
        });
        lightbox.querySelector('.lightbox-next').addEventListener('click', () => {
            currentImageIndex = (currentImageIndex + 1) % images.length;
            lightboxImg.src = images[currentImageIndex];
        });
    }

    /** Инициализация */
    function init() {
        mainImage = document.querySelector('.gallery-main-image');
        const gallery = document.querySelector('.product-gallery');
        if (!mainImage || !gallery) return;

        thumbnails = Array.from(gallery.querySelectorAll('.gallery-thumbnail'));
        images = thumbnails.map(thumb => thumb.dataset.full || thumb.src);

        // Если нет миниатюр — берём src главного изображения
        if (!images.length && mainImage.src) {
            images = [mainImage.src];
        }

        // Клик по миниатюре — смена главного изображения
        thumbnails.forEach((thumb, i) => {
            thumb.addEventListener('click', () => {
                _setMainImage(thumb.dataset.full || thumb.src, i);
            });
        });

        // Клик по главному изображению — лайтбокс
        mainImage.addEventListener('click', () => {
            _openLightbox(currentImageIndex);
        });

        // Навигация стрелками в лайтбоксе
        document.addEventListener('keydown', (e) => {
            if (!lightbox?.classList.contains('active')) return;
            if (e.key === 'ArrowLeft') {
                currentImageIndex = (currentImageIndex - 1 + images.length) % images.length;
                lightboxImg.src = images[currentImageIndex];
            } else if (e.key === 'ArrowRight') {
                currentImageIndex = (currentImageIndex + 1) % images.length;
                lightboxImg.src = images[currentImageIndex];
            } else if (e.key === 'Escape') {
                _closeLightbox();
            }
        });
    }

    return { init };
})();


/* ============================================================
   10. ИЗБРАННОЕ (сердечко, toggle)
   ============================================================ */
const Favorites = (() => {
    const STORAGE_KEY = 'cyberzone_favorites';

    /** Получить ID избранных товаров из localStorage */
    function _getLocalFavorites() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
        } catch {
            return [];
        }
    }

    /** Сохранить в localStorage */
    function _saveLocalFavorites(ids) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
    }

    /** Переключить товар в избранном */
    async function toggle(productId, button) {
        try {
            const response = await fetch('/favorites/toggle.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId })
            });

            if (response.ok) {
                const data = await response.json();
                _updateIcon(button, data.isFavorite);
                _syncLocal(productId, data.isFavorite);
            } else {
                // Гостевой режим — работаем только с localStorage
                _toggleLocal(productId, button);
            }
        } catch {
            // Нет связи с сервером — работаем локально
            _toggleLocal(productId, button);
        }
    }

    /** Переключить в localStorage (для гостей) */
    function _toggleLocal(productId, button) {
        const favs = _getLocalFavorites();
        const index = favs.indexOf(productId);
        const isFavorite = index === -1;

        if (isFavorite) {
            favs.push(productId);
        } else {
            favs.splice(index, 1);
        }

        _saveLocalFavorites(favs);
        _updateIcon(button, isFavorite);
    }

    /** Синхронизировать localStorage с ответом сервера */
    function _syncLocal(productId, isFavorite) {
        const favs = _getLocalFavorites();
        const index = favs.indexOf(productId);

        if (isFavorite && index === -1) {
            favs.push(productId);
        } else if (!isFavorite && index !== -1) {
            favs.splice(index, 1);
        }

        _saveLocalFavorites(favs);
    }

    /** Обновить иконку сердечка */
    function _updateIcon(button, isFavorite) {
        if (!button) return;
        button.classList.toggle('active', isFavorite);
        button.setAttribute('aria-pressed', isFavorite);
        button.title = isFavorite ? 'Убрать из избранного' : 'Добавить в избранное';
    }

    /** Инициализация — восстановить состояние из localStorage */
    function init() {
        const favs = _getLocalFavorites();

        document.querySelectorAll('.favorite-btn, [data-favorite]').forEach(btn => {
            const productId = btn.dataset.productId || btn.dataset.favorite;
            if (!productId) return;

            // Восстановить состояние
            if (favs.includes(productId)) {
                _updateIcon(btn, true);
            }

            // Обработчик клика
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                toggle(productId, btn);
            });
        });
    }

    return { init, toggle };
})();


/* ============================================================
   11. РЕЙТИНГ (звёзды)
   ============================================================ */
const Rating = (() => {
    /** Инициализация */
    function init() {
        document.querySelectorAll('.rating-stars').forEach(container => {
            const stars = container.querySelectorAll('.star');
            const input = container.querySelector('.rating-value') || container.querySelector('input[name="rating"]');
            const isReadonly = container.dataset.readonly !== undefined;

            if (isReadonly || !stars.length) return;

            // Предпросмотр при наведении
            stars.forEach((star, index) => {
                star.addEventListener('mouseenter', () => {
                    _highlightStars(stars, index);
                });

                star.addEventListener('mouseleave', () => {
                    const current = input ? parseInt(input.value, 10) - 1 : -1;
                    _highlightStars(stars, current);
                });

                // Клик — выбор рейтинга
                star.addEventListener('click', () => {
                    const rating = index + 1;
                    if (input) input.value = rating;
                    container.dataset.rating = rating;
                    _highlightStars(stars, index);
                });
            });

            // Восстановить текущий рейтинг
            const current = input ? parseInt(input.value, 10) - 1 : -1;
            if (current >= 0) {
                _highlightStars(stars, current);
            }
        });
    }

    /** Подсветить звёзды до указанного индекса */
    function _highlightStars(stars, activeIndex) {
        stars.forEach((star, i) => {
            star.classList.toggle('filled', i <= activeIndex);
            star.classList.toggle('empty', i > activeIndex);
        });
    }

    return { init };
})();


/* ============================================================
   12. ПЛАВНАЯ ПРОКРУТКА И КНОПКА «НАВЕРХ»
   ============================================================ */
const SmoothScroll = (() => {
    let backToTopBtn = null;
    const SCROLL_THRESHOLD = 300;

    /** Инициализация */
    function init() {
        // Плавная прокрутка для якорных ссылок
        document.querySelectorAll('a[href^="#"]').forEach(link => {
            link.addEventListener('click', (e) => {
                const targetId = link.getAttribute('href');
                if (targetId === '#' || targetId === '') return;

                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });

                    // Обновляем URL без прокрутки
                    history.pushState(null, null, targetId);
                }
            });
        });

        // Кнопка «Наверх»
        backToTopBtn = document.querySelector('.back-to-top');
        if (!backToTopBtn) {
            backToTopBtn = document.createElement('button');
            backToTopBtn.className = 'back-to-top';
            backToTopBtn.innerHTML = '&uarr;';
            backToTopBtn.setAttribute('aria-label', 'Наверх');
            backToTopBtn.title = 'Наверх';
            document.body.appendChild(backToTopBtn);
        }

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Показываем/скрываем кнопку при скролле
        window.addEventListener('scroll', _throttle(() => {
            backToTopBtn.classList.toggle('visible', window.scrollY > SCROLL_THRESHOLD);
        }, 100), { passive: true });
    }

    return { init };
})();


/* ============================================================
   13. ЛЕНИВАЯ ЗАГРУЗКА ИЗОБРАЖЕНИЙ (IntersectionObserver)
   ============================================================ */
const LazyLoad = (() => {
    let observer = null;

    /** Инициализация */
    function init() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        if (!lazyImages.length) return;

        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;

                        // Поддержка srcset
                        if (img.dataset.srcset) {
                            img.srcset = img.dataset.srcset;
                        }

                        img.removeAttribute('data-src');
                        img.removeAttribute('data-srcset');
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px', // Начинаем загрузку чуть раньше
                threshold: 0.01
            });

            lazyImages.forEach(img => observer.observe(img));
        } else {
            // Фолбэк для старых браузеров — загружаем всё сразу
            lazyImages.forEach(img => {
                img.src = img.dataset.src;
                if (img.dataset.srcset) img.srcset = img.dataset.srcset;
                img.removeAttribute('data-src');
                img.removeAttribute('data-srcset');
            });
        }
    }

    return { init };
})();


/* ============================================================
   14. FLASH-СООБЩЕНИЯ (уведомления)
   ============================================================ */
const FlashMessage = (() => {
    const DISPLAY_DURATION = 5000; // 5 секунд
    let container = null;

    /** Показать flash-сообщение */
    function show(message, type = 'info') {
        _ensureContainer();

        const flash = document.createElement('div');
        flash.className = `flash-message flash-${type}`;
        flash.innerHTML = `
            <span class="flash-text">${_escapeHtml(message)}</span>
            <button class="flash-close" aria-label="Закрыть">&times;</button>
        `;

        container.appendChild(flash);

        // Анимация появления
        requestAnimationFrame(() => {
            flash.classList.add('flash-show');
        });

        // Кнопка закрытия
        flash.querySelector('.flash-close').addEventListener('click', () => {
            _dismiss(flash);
        });

        // Автоматическое скрытие
        setTimeout(() => {
            _dismiss(flash);
        }, DISPLAY_DURATION);
    }

    /** Скрыть сообщение с анимацией */
    function _dismiss(flash) {
        if (!flash || !flash.parentElement) return;
        flash.classList.remove('flash-show');
        flash.classList.add('flash-hide');
        flash.addEventListener('animationend', () => {
            flash.remove();
        }, { once: true });
        // Запасной вариант удаления
        setTimeout(() => flash.remove(), 500);
    }

    /** Убедиться, что контейнер для flash-сообщений существует */
    function _ensureContainer() {
        if (container && document.body.contains(container)) return;
        container = document.querySelector('.flash-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'flash-container';
            document.body.appendChild(container);
        }
    }

    /** Инициализация — обработать существующие flash-сообщения на странице */
    function init() {
        _ensureContainer();

        // Анимация для существующих сообщений (отрендеренных сервером)
        document.querySelectorAll('.flash-message').forEach(flash => {
            requestAnimationFrame(() => {
                flash.classList.add('flash-show');
            });

            flash.querySelector('.flash-close')?.addEventListener('click', () => {
                _dismiss(flash);
            });

            setTimeout(() => _dismiss(flash), DISPLAY_DURATION);
        });
    }

    return { init, show };
})();


/* ============================================================
   15. ПОЛЕ КОЛИЧЕСТВА (плюс/минус)
   ============================================================ */
const QuantityInput = (() => {
    const MIN_VALUE = 1;
    const MAX_VALUE = 99;

    /** Инициализация */
    function init() {
        document.querySelectorAll('.quantity-control').forEach(control => {
            const input = control.querySelector('.quantity-input');
            const minusBtn = control.querySelector('.quantity-minus');
            const plusBtn = control.querySelector('.quantity-plus');
            if (!input) return;

            const min = parseInt(input.min, 10) || MIN_VALUE;
            const max = parseInt(input.max, 10) || MAX_VALUE;

            minusBtn?.addEventListener('click', () => {
                const current = parseInt(input.value, 10) || min;
                const newVal = Math.max(min, current - 1);
                input.value = newVal;
                _triggerChange(input);
                _updatePrice(control, newVal);
            });

            plusBtn?.addEventListener('click', () => {
                const current = parseInt(input.value, 10) || min;
                const newVal = Math.min(max, current + 1);
                input.value = newVal;
                _triggerChange(input);
                _updatePrice(control, newVal);
            });

            // Ручной ввод
            input.addEventListener('change', () => {
                let val = parseInt(input.value, 10);
                if (isNaN(val) || val < min) val = min;
                if (val > max) val = max;
                input.value = val;
                _updatePrice(control, val);
            });

            // Запретить ввод нечисловых символов
            input.addEventListener('keydown', (e) => {
                if (['e', 'E', '+', '-', '.', ','].includes(e.key)) {
                    e.preventDefault();
                }
            });
        });
    }

    /** Обновить отображение цены рядом с количеством */
    function _updatePrice(control, quantity) {
        const priceEl = control.querySelector('.quantity-total-price');
        const unitPrice = parseFloat(control.dataset.price);
        if (priceEl && !isNaN(unitPrice)) {
            priceEl.textContent = _formatPrice(unitPrice * quantity) + ' ₽';
        }
    }

    /** Имитировать событие change */
    function _triggerChange(input) {
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    return { init };
})();


/* ============================================================
   16. КОПИРОВАНИЕ В БУФЕР ОБМЕНА
   ============================================================ */
const Clipboard = (() => {
    /** Скопировать текст в буфер обмена */
    async function copyText(text) {
        try {
            await navigator.clipboard.writeText(text);
            FlashMessage.show('Скопировано в буфер обмена!', 'success');
            return true;
        } catch {
            // Фолбэк для старых браузеров
            return _fallbackCopy(text);
        }
    }

    /** Фолбэк копирования через textarea */
    function _fallbackCopy(text) {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.style.cssText = 'position:fixed;left:-9999px;top:-9999px;opacity:0';
        document.body.appendChild(textarea);
        textarea.select();

        try {
            document.execCommand('copy');
            FlashMessage.show('Скопировано в буфер обмена!', 'success');
            return true;
        } catch {
            FlashMessage.show('Не удалось скопировать', 'error');
            return false;
        } finally {
            textarea.remove();
        }
    }

    /** Инициализация — кнопки копирования */
    function init() {
        document.querySelectorAll('[data-copy]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const text = btn.dataset.copy;
                copyText(text);

                // Визуальный отклик на кнопке
                const originalText = btn.textContent;
                btn.textContent = 'Скопировано!';
                btn.classList.add('copied');
                setTimeout(() => {
                    btn.textContent = originalText;
                    btn.classList.remove('copied');
                }, 2000);
            });
        });
    }

    return { init, copyText };
})();


/* ============================================================
   17. ПЕРЕКЛЮЧЕНИЕ ТЕМЫ (тёмная/светлая)
   ============================================================ */
const ThemeToggle = (() => {
    const STORAGE_KEY = 'cyberzone_theme';
    let toggleBtn = null;

    /** Получить сохранённую тему */
    function _getSavedTheme() {
        return localStorage.getItem(STORAGE_KEY);
    }

    /** Определить системную тему */
    function _getSystemTheme() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    /** Применить тему */
    function setTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        document.body.classList.toggle('dark-theme', theme === 'dark');
        document.body.classList.toggle('light-theme', theme === 'light');
        localStorage.setItem(STORAGE_KEY, theme);
        _updateToggleIcon(theme);
    }

    /** Переключить тему */
    function toggle() {
        const current = document.documentElement.getAttribute('data-theme') || _getSystemTheme();
        const next = current === 'dark' ? 'light' : 'dark';
        setTheme(next);
    }

    /** Обновить иконку кнопки */
    function _updateToggleIcon(theme) {
        if (!toggleBtn) return;
        toggleBtn.setAttribute('aria-label', theme === 'dark' ? 'Светлая тема' : 'Тёмная тема');
        toggleBtn.title = theme === 'dark' ? 'Переключить на светлую тему' : 'Переключить на тёмную тему';

        // Обновляем иконку
        const sunIcon = toggleBtn.querySelector('.icon-sun');
        const moonIcon = toggleBtn.querySelector('.icon-moon');
        if (sunIcon && moonIcon) {
            sunIcon.style.display = theme === 'dark' ? '' : 'none';
            moonIcon.style.display = theme === 'dark' ? 'none' : '';
        } else {
            toggleBtn.textContent = theme === 'dark' ? '☀️' : '🌙';
        }
    }

    /** Инициализация */
    function init() {
        // Применяем сохранённую тему или системную
        const savedTheme = _getSavedTheme();
        const theme = savedTheme || _getSystemTheme();
        setTheme(theme);

        // Кнопка переключения
        toggleBtn = document.querySelector('.theme-toggle');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', toggle);
            _updateToggleIcon(theme);
        }

        // Следим за изменением системной темы
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!_getSavedTheme()) {
                setTheme(e.matches ? 'dark' : 'light');
            }
        });
    }

    return { init, setTheme, toggle };
})();


/* ============================================================
   ВСПОМОГАТЕЛЬНЫЕ ФУНКЦИИ (утилиты)
   ============================================================ */

/** Экранирование HTML для защиты от XSS */
function _escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

/** Форматирование цены (разделение разрядов) */
function _formatPrice(price) {
    const num = parseFloat(price);
    if (isNaN(num)) return '0';
    return num.toLocaleString('ru-RU', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    });
}

/** Throttle — ограничение частоты вызова функции */
function _throttle(fn, delay) {
    let lastTime = 0;
    return function (...args) {
        const now = Date.now();
        if (now - lastTime >= delay) {
            lastTime = now;
            fn.apply(this, args);
        }
    };
}


/* ============================================================
   18. ИНИЦИАЛИЗАЦИЯ ВСЕХ КОМПОНЕНТОВ
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    // Навигация
    BurgerMenu.init();

    // Слайдер
    HeroSlider.init();

    // Модальные окна
    Modal.init();

    // Аккордеон (FAQ)
    Accordion.init();

    // Корзина
    Cart.init();

    // Валидация форм
    FormValidator.init();

    // Поиск
    Search.init();

    // Фильтры каталога
    CatalogFilter.init();

    // Галерея изображений
    ImageGallery.init();

    // Избранное
    Favorites.init();

    // Рейтинг (звёзды)
    Rating.init();

    // Плавная прокрутка
    SmoothScroll.init();

    // Ленивая загрузка
    LazyLoad.init();

    // Flash-сообщения
    FlashMessage.init();

    // Поля количества
    QuantityInput.init();

    // Копирование в буфер
    Clipboard.init();

    // Тема (тёмная/светлая)
    ThemeToggle.init();

    console.log('🎮 CyberZone — все компоненты инициализированы');
});
