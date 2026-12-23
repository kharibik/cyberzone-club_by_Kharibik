document.addEventListener('DOMContentLoaded', () => {
    const dialog = document.getElementById('account-dialog');
    const title = document.getElementById('account-dialog-title');
    const form = document.getElementById('account-form');
    const nameField = document.getElementById('account-name-field');
    const passwordHint = document.getElementById('account-password-hint');
    const submitButton = document.getElementById('account-submit');
    const switchButton = document.getElementById('account-switch');
    const status = document.getElementById('account-status');
    const profile = document.getElementById('account-profile');
    const profileName = document.getElementById('account-profile-name');
    const profileEmail = document.getElementById('account-profile-email');
    const openButtons = document.querySelectorAll('[data-open-account]');
    const accountLabels = document.querySelectorAll('[data-account-label]');
    const nameInput = form.elements.namedItem('name');
    const emailInput = form.elements.namedItem('email');
    const passwordInput = form.elements.namedItem('password');
    const sessionKey = 'cyberzone_fe_session_v1';
    const accountKey = (email) => `cyberzone_fe_account_v1:${email}`;
    let activeAccount = null;
    let registerMode = true;
    let operation = 0;

    function findAccount(email) {
        return JSON.parse(localStorage.getItem(accountKey(email)));
    }

    try {
        const email = sessionStorage.getItem(sessionKey);
        if (email) activeAccount = findAccount(email);
    } catch {
        // Витрина работает и при недоступном хранилище профиля.
    }

    async function hashPassword(password, salt) {
        const key = await crypto.subtle.importKey('raw', new TextEncoder().encode(password), 'PBKDF2', false, ['deriveBits']);
        const result = await crypto.subtle.deriveBits({
            name: 'PBKDF2',
            salt,
            iterations: 600_000,
            hash: 'SHA-256'
        }, key, 256);
        return Array.from(new Uint8Array(result), (byte) => byte.toString(16).padStart(2, '0')).join('');
    }

    function updateAccount() {
        const label = activeAccount ? 'Профиль' : 'Регистрация';
        document.getElementById('booking-profile').hidden = !activeAccount;
        accountLabels.forEach((element) => { element.textContent = label; });
        openButtons.forEach((button) => {
            button.title = label;
            if (button.hasAttribute('aria-label')) button.setAttribute('aria-label', label);
        });
        document.dispatchEvent(new CustomEvent('cyberzone:accountchange', {
            detail: activeAccount?.email ?? null
        }));
    }

    function updateDialog() {
        title.textContent = activeAccount ? 'Профиль' : (registerMode ? 'Регистрация' : 'Вход');
        form.hidden = Boolean(activeAccount);
        profile.hidden = !activeAccount;
        if (activeAccount) {
            profileName.textContent = activeAccount.name;
            profileEmail.textContent = activeAccount.email;
        }
        nameField.hidden = !registerMode;
        nameInput.disabled = !registerMode;
        passwordInput.minLength = registerMode ? 8 : 1;
        passwordInput.autocomplete = registerMode ? 'new-password' : 'current-password';
        passwordHint.hidden = !registerMode;
        submitButton.textContent = registerMode ? 'Зарегистрироваться' : 'Войти';
        switchButton.textContent = registerMode ? 'У меня есть профиль' : 'Создать профиль';
    }

    function setBusy(busy) {
        submitButton.disabled = busy;
        switchButton.disabled = busy;
    }

    updateAccount();
    openButtons.forEach((button) => button.addEventListener('click', () => {
        updateDialog();
        dialog.showModal();
        if (!activeAccount) (registerMode ? nameInput : emailInput).focus();
    }));

    dialog.addEventListener('close', () => {
        operation++;
        form.reset();
        status.textContent = '';
        setBusy(false);
    });

    switchButton.addEventListener('click', () => {
        registerMode = !registerMode;
        passwordInput.value = '';
        status.textContent = '';
        updateDialog();
        (registerMode ? nameInput : emailInput).focus();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (submitButton.disabled) return;

        const name = nameInput.value.trim();
        const email = emailInput.value.trim().toLowerCase();
        if (registerMode && name.length < 2) {
            status.textContent = 'Введите имя длиной от 2 символов.';
            nameInput.focus();
            return;
        }
        if (registerMode && passwordInput.value.length < 8) {
            status.textContent = 'Пароль должен содержать минимум 8 символов.';
            passwordInput.focus();
            return;
        }
        if (!globalThis.crypto?.subtle) {
            status.textContent = 'Браузер не поддерживает локальную регистрацию из этого файла.';
            return;
        }

        const attempt = ++operation;
        setBusy(true);
        status.textContent = '';
        try {
            let account = findAccount(email);
            if (registerMode && account) {
                status.textContent = 'Профиль с таким e-mail уже есть. Выберите вход.';
                return;
            }
            if (!registerMode && !account) {
                status.textContent = 'Неверный e-mail или пароль.';
                return;
            }

            const salt = registerMode ? crypto.getRandomValues(new Uint8Array(16)) : Uint8Array.from(account.salt);
            const hash = await hashPassword(passwordInput.value, salt);
            if (attempt !== operation || !dialog.open) return;

            if (registerMode) {
                if (findAccount(email)) {
                    status.textContent = 'Профиль с таким e-mail уже есть. Выберите вход.';
                    return;
                }
                account = { name, email, salt: Array.from(salt), hash };
                localStorage.setItem(accountKey(email), JSON.stringify(account));
            } else if (hash !== account.hash) {
                status.textContent = 'Неверный e-mail или пароль.';
                return;
            }

            sessionStorage.setItem(sessionKey, email);
            activeAccount = account;
            passwordInput.value = '';
            updateAccount();
            updateDialog();
            status.textContent = registerMode ? 'Профиль создан.' : 'Вход выполнен.';
            document.getElementById('account-booking-link').focus();
        } catch {
            status.textContent = 'Не удалось сохранить данные профиля. Проверьте, разрешено ли хранилище браузера.';
        } finally {
            if (attempt === operation) setBusy(false);
        }
    });

    document.getElementById('account-booking-link').addEventListener('click', () => dialog.close());
    document.getElementById('account-signout').addEventListener('click', () => {
        sessionStorage.removeItem(sessionKey);
        activeAccount = null;
        registerMode = false;
        form.reset();
        status.textContent = 'Вы вышли из профиля.';
        updateAccount();
        updateDialog();
        emailInput.focus();
    });
});
