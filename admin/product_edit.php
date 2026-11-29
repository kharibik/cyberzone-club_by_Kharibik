<?php
require_once __DIR__ . '/../init.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_new = ($id === 0);

$categories = queryAll("SELECT * FROM categories ORDER BY name ASC");
$error = '';
$product = [
    'name' => '',
    'category_id' => 1,
    'description' => '',
    'price' => 0.00,
    'duration_hours' => null,
    'image' => '',
    'is_available' => 1
];

if (!$is_new) {
    $found = queryOne("SELECT * FROM products WHERE id = ?", [$id]);
    if (!$found) {
        set_flash_message('error', 'Товар не найден.');
        redirect('/admin/products.php');
    }
    $product = $found;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $error = 'Ошибка безопасности (CSRF).';
    } else {
        $name = clean_input($_POST['name'] ?? '');
        $category_id = (int)($_POST['category_id'] ?? 1);
        $description = clean_input($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $duration = !empty($_POST['duration_hours']) ? (float)$_POST['duration_hours'] : null;
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        $image_name = $product['image'];

        if (mb_strlen($name) < 2) {
            $error = 'Наименование должно быть не менее 2 символов.';
        } elseif ($price <= 0) {
            $error = 'Цена должна быть строго больше нуля.';
        } else {
            // Безопасная загрузка изображения (ТЗ п. 4.3 Безопасность: блокировка php/exe)
            if (!empty($_FILES['image']['name'])) {
                $file = $_FILES['image'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                // 1. Проверка на ошибки загрузки
                if ($file['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Ошибка при загрузке файла изображения.';
                }
                // 2. Лимит размера (5 МБ)
                elseif ($file['size'] > MAX_UPLOAD_SIZE) {
                    $error = 'Размер файла превышает 5 МБ.';
                }
                // 3. Белый список расширений (блокировка .php, .exe, .sh, .phtml)
                elseif (!in_array($ext, ALLOWED_IMAGE_EXTS)) {
                    $error = 'Недопустимый формат файла! Разрешены только: ' . implode(', ', ALLOWED_IMAGE_EXTS);
                }
                // 4. Проверка реального MIME-типа через finfo
                else {
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = finfo_file($finfo, $file['tmp_name']);
                    finfo_close($finfo);

                    if (!in_array($mime, ALLOWED_IMAGE_TYPES)) {
                        $error = 'MIME-тип файла не соответствует изображению (' . e($mime) . ').';
                    } else {
                        // Безопасное уникальное имя файла
                        $upload_dir = ROOT_DIR . '/uploads/products';
                        if (!is_dir($upload_dir)) {
                            @mkdir($upload_dir, 0755, true);
                        }
                        $new_filename = 'prod_' . bin2hex(random_bytes(8)) . '.' . $ext;
                        $target_path = $upload_dir . '/' . $new_filename;

                        if (move_uploaded_file($file['tmp_name'], $target_path)) {
                            $image_name = $new_filename;
                        } else {
                            $error = 'Не удалось сохранить файл на сервере.';
                        }
                    }
                }
            }

            if (!$error) {
                if ($is_new) {
                    insertAndGetId("
                        INSERT INTO products (name, category_id, description, price, duration_hours, image, is_available, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
                    ", [$name, $category_id, $description, $price, $duration, $image_name, $is_available]);
                    set_flash_message('success', 'Новый тариф успешно добавлен!');
                } else {
                    query("
                        UPDATE products 
                        SET name = ?, category_id = ?, description = ?, price = ?, duration_hours = ?, image = ?, is_available = ? 
                        WHERE id = ?
                    ", [$name, $category_id, $description, $price, $duration, $image_name, $is_available, $id]);
                    set_flash_message('success', 'Данные позиции обновлены.');
                }
                redirect('/admin/products.php');
            }
        }
    }
}

$admin_title = $is_new ? 'Добавление тарифа' : 'Редактирование: ' . $product['name'];
require_once __DIR__ . '/admin_header.php';
?>

<div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-lg); padding:32px; max-width:760px;">
    <?php if ($error): ?>
        <div class="flash-message flash-message--error" style="margin-bottom:24px; padding:12px; border-radius:var(--radius-md);">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="p-name" class="form-label form-label--required">Наименование тарифа / товара</label>
            <input type="text" id="p-name" name="name" class="form-input" value="<?= e($product['name']) ?>" required>
        </div>

        <div class="form-group">
            <label for="p-cat" class="form-label form-label--required">Категория</label>
            <select id="p-cat" name="category_id" class="form-select">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat['id'] ?>" <?= (int)$product['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                        <?= e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
            <div class="form-group">
                <label for="p-price" class="form-label form-label--required">Цена (₽)</label>
                <input type="number" id="p-price" name="price" step="1" min="1" class="form-input" value="<?= (int)$product['price'] ?>" required>
            </div>
            <div class="form-group">
                <label for="p-duration" class="form-label">Длительность в часах (для тарифов)</label>
                <input type="number" id="p-duration" name="duration_hours" step="0.5" min="0" class="form-input" value="<?= e($product['duration_hours']) ?>" placeholder="Например: 1, 3, 5 или 10">
            </div>
        </div>

        <div class="form-group">
            <label for="p-desc" class="form-label">Описание тарифа</label>
            <textarea id="p-desc" name="description" class="form-textarea" rows="4"><?= e($product['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="p-image" class="form-label">Изображение (JPG, PNG, WebP до 5 МБ)</label>
            <?php if (!empty($product['image'])): ?>
                <div style="margin-bottom:10px;">
                    <img src="<?= e(get_product_image($product['image'])) ?>" alt="" style="width:100px; height:100px; object-fit:cover; border-radius:var(--radius-sm);">
                </div>
            <?php endif; ?>
            <input type="file" id="p-image" name="image" class="form-input" accept=".jpg,.jpeg,.png,.webp,.gif">
        </div>

        <div class="form-group">
            <label class="form-checkbox">
                <input type="checkbox" name="is_available" value="1" <?= $product['is_available'] ? 'checked' : '' ?>>
                <span>Позиция доступна для заказа в каталоге</span>
            </label>
        </div>

        <div style="display:flex; gap:16px; margin-top:28px;">
            <button type="submit" class="btn btn--primary">Сохранить</button>
            <a href="/admin/products.php" class="btn btn--outline">Отмена</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>