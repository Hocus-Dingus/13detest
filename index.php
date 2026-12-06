<?php
declare(strict_types=1);

session_start();

function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function money(float|int $value): string
{
    return '$' . number_format((float)$value, 0, ',', '.');
}

function lower(string $value): string
{
    return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
}

function make_slug(string $value): string
{
    $ascii = function_exists('iconv') ? iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value) : $value;
    $slug = strtolower(trim((string)preg_replace('/[^a-z0-9]+/i', '-', (string)$ascii), '-'));
    return $slug !== '' ? $slug : 'rubro-' . bin2hex(random_bytes(3));
}

function sample_data(): array
{
    $categories = [
        ['id' => 'polleria', 'name' => 'Pollería', 'slug' => 'polleria', 'sort_order' => 0],
        ['id' => 'carniceria', 'name' => 'Carnicería', 'slug' => 'carniceria', 'sort_order' => 1],
        ['id' => 'verduleria', 'name' => 'Verdulería', 'slug' => 'verduleria', 'sort_order' => 2],
        ['id' => 'bazar', 'name' => 'Bazar', 'slug' => 'bazar', 'sort_order' => 3],
        ['id' => 'almacen', 'name' => 'Almacén', 'slug' => 'almacen', 'sort_order' => 4],
        ['id' => 'bebidas', 'name' => 'Bebidas', 'slug' => 'bebidas', 'sort_order' => 5],
    ];

    $rows = [
        ['polleria', 'Pollo entero', 'Fresco, listo para cocinar', 3200, 'kg', 0.5, 24],
        ['polleria', 'Pechuga de pollo', 'Deshuesada y sin piel', 6900, 'kg', 0.25, 16],
        ['polleria', 'Pata muslo', 'Ideal para horno', 3900, 'kg', 0.5, 18],
        ['polleria', 'Alitas de pollo', 'Para horno o parrilla', 3400, 'kg', 0.5, 10],
        ['polleria', 'Suprema rebozada', 'Lista para cocinar', 7600, 'kg', 0.25, 8],
        ['carniceria', 'Asado', 'Corte seleccionado', 12500, 'kg', 0.5, 18],
        ['carniceria', 'Milanesa de ternera', 'Cortada fina', 14800, 'kg', 0.25, 12],
        ['carniceria', 'Carne picada', 'Especial, recién molida', 8900, 'kg', 0.25, 20],
        ['carniceria', 'Vacío', 'Para la parrilla', 13900, 'kg', 0.5, 7],
        ['carniceria', 'Chorizo puro cerdo', 'Por unidad', 1600, 'unit', 1, 24],
        ['verduleria', 'Tomate', 'Fresco de estación', 2600, 'kg', 0.5, 22],
        ['verduleria', 'Papa', 'Lavada, selección', 1200, 'kg', 1, 40],
        ['verduleria', 'Banana', 'Dulce y fresca', 2200, 'kg', 0.5, 18],
        ['verduleria', 'Manzana roja', 'Por kilo', 2800, 'kg', 0.5, 0],
        ['verduleria', 'Cebolla', 'Malla seleccionada', 1100, 'kg', 0.5, 30],
        ['verduleria', 'Lechuga', 'Planta fresca', 1400, 'unit', 1, 14],
        ['bazar', 'Escobillón', 'Cerdas resistentes', 4200, 'unit', 1, 6],
        ['bazar', 'Detergente 750 ml', 'Limón', 1800, 'unit', 1, 17],
        ['bazar', 'Esponja multiuso', 'Pack x 2', 950, 'unit', 1, 21],
        ['bazar', 'Lavandina 1 litro', 'Clásica', 1200, 'unit', 1, 0],
        ['almacen', 'Yerba mate 1 kg', 'Sabor tradicional', 3900, 'unit', 1, 25],
        ['almacen', 'Fideos spaghetti 500 g', 'Harina de trigo', 1150, 'unit', 1, 30],
        ['almacen', 'Arroz largo fino 1 kg', 'Calidad seleccionada', 1800, 'unit', 1, 22],
        ['almacen', 'Aceite de girasol 900 ml', 'Botella', 2600, 'unit', 1, 15],
        ['almacen', 'Azúcar 1 kg', 'Paquete', 1300, 'unit', 1, 19],
        ['almacen', 'Harina 000 1 kg', 'Paquete', 1050, 'unit', 1, 26],
        ['bebidas', 'Gaseosa cola 2.25 L', 'Botella descartable', 3100, 'unit', 1, 16],
        ['bebidas', 'Agua sin gas 2 L', 'Botella', 1300, 'unit', 1, 28],
        ['bebidas', 'Jugo naranja 1 L', 'Listo para tomar', 1900, 'unit', 1, 12],
        ['bebidas', 'Cerveza rubia 1 L', 'Envase retornable', 2400, 'unit', 1, 10],
        ['bebidas', 'Soda 1.5 L', 'Botella descartable', 900, 'unit', 1, 8],
        ['almacen', 'Galletitas surtidas', 'Paquete familiar', 1450, 'unit', 1, 13],
    ];

    $products = [];
    foreach ($rows as $index => $row) {
        [$category, $name, $description, $price, $unit, $step, $stock] = $row;
        $products[] = [
            'id' => 'producto-' . ($index + 1),
            'category_id' => $category,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'unit' => $unit,
            'step' => $step,
            'stock' => $stock,
            'is_active' => $index !== 31,
        ];
    }

    return [
        'categories' => $categories,
        'products' => $products,
        'settings' => [
            'store_name' => '13 de Marzo',
            'whatsapp_number' => '5490000000000',
            'opening_hours' => 'Lun a sáb · 8:30 a 13:00 y 17:00 a 21:00',
            'notice' => '¡Gracias por elegirnos! Consultá por productos de temporada.',
        ],
    ];
}

function go(string $query = ''): void
{
    header('Location: index.php' . ($query !== '' ? '?' . $query : ''));
    exit;
}

function flash(string $message, string $kind = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

function is_admin(): bool
{
    return ($_SESSION['admin'] ?? false) === true;
}

function category_name(array $data, ?string $id): string
{
    foreach ($data['categories'] as $category) {
        if ($category['id'] === $id) {
            return $category['name'];
        }
    }
    return 'Sin rubro';
}

function product_by_id(array $data, string $id): ?array
{
    foreach ($data['products'] as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }
    return null;
}

function unit_label(array $product): string
{
    return $product['unit'] === 'kg' ? '/ kg' : '/ u.';
}

function quantity_label(float $quantity, string $unit): string
{
    $number = rtrim(rtrim(number_format($quantity, 2, ',', '.'), '0'), ',');
    return $number . ($unit === 'kg' ? ' kg' : ' u.');
}

function require_admin(): void
{
    if (!is_admin()) {
        go('page=login');
    }
}

if (!isset($_SESSION['data']) || !is_array($_SESSION['data'])) {
    $_SESSION['data'] = sample_data();
}
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$data = &$_SESSION['data'];
$page = (string)($_GET['page'] ?? 'catalog');
$action = (string)($_POST['action'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals((string)$_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        flash('La sesión del formulario venció. Volvé a intentar.', 'error');
        go($page === 'login' ? 'page=login' : 'page=' . rawurlencode($page));
    }

    if ($action === 'login') {
        if (($_POST['username'] ?? '') === 'demo' && ($_POST['password'] ?? '') === 'demo1234') {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            flash('¡Bienvenido al panel de administración!');
            go('page=admin');
        }
        flash('El usuario o la contraseña no coinciden.', 'error');
        go('page=login');
    }

    if ($action === 'whatsapp') {
        $name = trim((string)($_POST['customer_name'] ?? ''));
        $delivery = (string)($_POST['delivery'] ?? 'retiro');
        $address = trim((string)($_POST['address'] ?? ''));
        $notes = trim((string)($_POST['notes'] ?? ''));
        $cart = $_SESSION['cart'];
        $unavailable = false;
        $lines = ['¡Hola! Quiero hacer un pedido en ' . $data['settings']['store_name'] . '.', ''];
        $total = 0;
        foreach ($cart as $id => $quantity) {
            $product = product_by_id($data, (string)$id);
            if (!$product || !$product['is_active'] || $product['stock'] <= 0) {
                $unavailable = true;
                continue;
            }
            $subtotal = (float)$product['price'] * (float)$quantity;
            $total += $subtotal;
            $lines[] = '• ' . quantity_label((float)$quantity, $product['unit']) . ' ' . $product['name'] . ' — ' . money($subtotal);
        }
        if ($name === '' || ($delivery === 'envio' && $address === '') || $lines === ['¡Hola! Quiero hacer un pedido en ' . $data['settings']['store_name'] . '.', ''] || $unavailable) {
            flash($unavailable ? 'Hay productos no disponibles en el carrito. Quitalos para continuar.' : 'Completá tu nombre, la dirección si elegiste envío y agregá productos disponibles.', 'error');
            go('page=cart');
        }
        $lines[] = '';
        $lines[] = 'Total estimado: ' . money($total);
        $lines[] = 'Los productos por kilo se pesan al preparar el pedido; el total puede variar.';
        $lines[] = '';
        $lines[] = 'Nombre: ' . $name;
        $lines[] = 'Entrega: ' . ($delivery === 'envio' ? 'Envío a domicilio' : 'Retiro por el local');
        if ($delivery === 'envio') {
            $lines[] = 'Dirección: ' . $address;
        }
        if ($notes !== '') {
            $lines[] = 'Notas: ' . $notes;
        }
        $number = preg_replace('/\D+/', '', (string)$data['settings']['whatsapp_number']);
        header('Location: https://wa.me/' . $number . '?text=' . rawurlencode(implode("\n", $lines)));
        exit;
    }

    $adminActions = [
        'logout', 'inline_product', 'save_product', 'save_category', 'new_category',
        'delete_category', 'move_category', 'save_settings', 'bulk_preview',
        'bulk_apply', 'bulk_cancel', 'restore',
    ];
    if (in_array($action, $adminActions, true)) {
        require_admin();
    }

    switch ($action) {
        case 'logout':
            unset($_SESSION['admin']);
            flash('Sesión cerrada.');
            go();
        case 'add':
            $id = (string)($_POST['product_id'] ?? '');
            $product = product_by_id($data, $id);
            if ($product && $product['is_active'] && $product['stock'] > 0) {
                $_SESSION['cart'][$id] = round((float)($_SESSION['cart'][$id] ?? 0) + (float)$product['step'], 2);
                $_SESSION['cart_prices'][$id] = $product['price'];
                flash($product['name'] . ' se agregó al carrito.');
            } else {
                flash('Este producto no está disponible.', 'error');
            }
            go(($_POST['return_to'] ?? '') === 'cart' ? 'page=cart' : '');
        case 'decrease':
            $id = (string)($_POST['product_id'] ?? '');
            $product = product_by_id($data, $id);
            if ($product) {
                $_SESSION['cart'][$id] = round((float)($_SESSION['cart'][$id] ?? 0) - (float)$product['step'], 2);
                if ($_SESSION['cart'][$id] <= 0) {
                    unset($_SESSION['cart'][$id]);
                }
            }
            go('page=cart');
        case 'remove':
            $removedId = (string)($_POST['product_id'] ?? '');
            unset($_SESSION['cart'][$removedId], $_SESSION['cart_prices'][$removedId]);
            go('page=cart');
        case 'clear_cart':
            $_SESSION['cart'] = [];
            $_SESSION['cart_prices'] = [];
            go('page=cart');
        case 'inline_product':
            foreach ($data['products'] as &$product) {
                if ($product['id'] === (string)($_POST['product_id'] ?? '')) {
                    $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
                    $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_FLOAT);
                    if ($price === false || $price <= 0 || $stock === false || $stock < 0) {
                        flash('Ingresá un precio mayor a cero y un stock válido.', 'error');
                    } else {
                        $product['price'] = (float)$price;
                        $product['stock'] = (float)$stock;
                        $product['is_active'] = isset($_POST['is_active']);
                        flash('Cambios guardados para ' . $product['name'] . '.');
                    }
                    break;
                }
            }
            unset($product);
            go('page=admin');
        case 'save_product':
            $id = trim((string)($_POST['product_id'] ?? ''));
            $name = trim((string)($_POST['name'] ?? ''));
            $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_FLOAT);
            $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_FLOAT);
            $unit = (string)($_POST['unit'] ?? 'unit');
            $step = filter_var($_POST['step'] ?? null, FILTER_VALIDATE_FLOAT);
            $categoryId = (string)($_POST['category_id'] ?? '');
            $categoryExists = $categoryId === '';
            foreach ($data['categories'] as $category) {
                if ($category['id'] === $categoryId) {
                    $categoryExists = true;
                    break;
                }
            }
            if ($name === '' || $price === false || $price <= 0 || $stock === false || $stock < 0 ||
                $step === false || $step <= 0 || !in_array($unit, ['unit', 'kg'], true) || !$categoryExists) {
                flash('Revisá los datos del producto e intentá de nuevo.', 'error');
                go('page=admin');
            }
            $updated = [
                'id' => $id !== '' ? $id : 'producto-' . bin2hex(random_bytes(6)),
                'category_id' => $categoryId !== '' ? $categoryId : null,
                'name' => $name,
                'description' => trim((string)($_POST['description'] ?? '')),
                'price' => (float)$price,
                'unit' => $unit,
                'step' => (float)$step,
                'stock' => (float)$stock,
                'is_active' => isset($_POST['is_active']),
            ];
            $found = false;
            foreach ($data['products'] as &$product) {
                if ($product['id'] === $updated['id']) {
                    $product = $updated;
                    $found = true;
                    break;
                }
            }
            unset($product);
            if (!$found) {
                $data['products'][] = $updated;
            }
            flash('Producto guardado.');
            go('page=admin');
        case 'new_category':
            $name = trim((string)($_POST['name'] ?? ''));
            if ($name !== '') {
                $slug = make_slug($name);
                $id = $slug !== '' ? $slug : 'rubro-' . bin2hex(random_bytes(3));
                foreach ($data['categories'] as $category) {
                    if ($category['id'] === $id) {
                        $id .= '-' . bin2hex(random_bytes(2));
                        break;
                    }
                }
                $data['categories'][] = ['id' => $id, 'name' => $name, 'slug' => $id, 'sort_order' => count($data['categories'])];
                flash('Rubro creado.');
            }
            go('page=admin');
        case 'save_category':
            foreach ($data['categories'] as &$category) {
                if ($category['id'] === (string)($_POST['category_id'] ?? '')) {
                    $name = trim((string)($_POST['name'] ?? ''));
                    if ($name !== '') {
                        $category['name'] = $name;
                        $category['slug'] = make_slug($name);
                        flash('Nombre del rubro actualizado.');
                    }
                    break;
                }
            }
            unset($category);
            go('page=admin');
        case 'delete_category':
            $id = (string)($_POST['category_id'] ?? '');
            $hasProducts = false;
            foreach ($data['products'] as $product) {
                if ($product['category_id'] === $id) {
                    $hasProducts = true;
                    break;
                }
            }
            if ($hasProducts) {
                flash('No se puede borrar un rubro que tiene productos. Reasignalos primero.', 'error');
            } else {
                $data['categories'] = array_values(array_filter($data['categories'], fn($category) => $category['id'] !== $id));
                flash('Rubro eliminado.');
            }
            go('page=admin');
        case 'move_category':
            $id = (string)($_POST['category_id'] ?? '');
            $direction = (int)($_POST['direction'] ?? 0);
            usort($data['categories'], fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);
            foreach ($data['categories'] as $index => $category) {
                if ($category['id'] === $id) {
                    $other = $index + $direction;
                    if (isset($data['categories'][$other])) {
                        $currentOrder = $data['categories'][$index]['sort_order'];
                        $data['categories'][$index]['sort_order'] = $data['categories'][$other]['sort_order'];
                        $data['categories'][$other]['sort_order'] = $currentOrder;
                    }
                    break;
                }
            }
            go('page=admin');
        case 'save_settings':
            $number = trim((string)($_POST['whatsapp_number'] ?? ''));
            $storeName = trim((string)($_POST['store_name'] ?? ''));
            if ($storeName === '') {
                flash('El nombre del local es obligatorio.', 'error');
            } elseif (!preg_match('/^\d+$/', $number)) {
                flash('El WhatsApp debe contener únicamente dígitos, con código de país.', 'error');
            } else {
                $data['settings'] = [
                    'store_name' => $storeName,
                    'whatsapp_number' => $number,
                    'opening_hours' => trim((string)($_POST['opening_hours'] ?? '')),
                    'notice' => trim((string)($_POST['notice'] ?? '')),
                ];
                flash('Ajustes guardados.');
            }
            go('page=admin');
        case 'bulk_preview':
            $percent = filter_var($_POST['percent'] ?? null, FILTER_VALIDATE_FLOAT);
            $categoryId = (string)($_POST['category_id'] ?? 'all');
            if ($percent === false || $percent <= -100) {
                flash('Ingresá un porcentaje mayor a -100%.', 'error');
                go('page=admin');
            }
            $_SESSION['bulk_preview'] = [
                'percent' => (float)$percent,
                'category_id' => $categoryId,
            ];
            flash('Revisá la vista previa antes de confirmar.');
            go('page=admin');
        case 'bulk_apply':
            $preview = $_SESSION['bulk_preview'] ?? null;
            if (!$preview) {
                flash('Primero generá una vista previa del cambio.', 'error');
                go('page=admin');
            }
            foreach ($data['products'] as &$product) {
                if ($preview['category_id'] === 'all' || $product['category_id'] === $preview['category_id']) {
                    $product['price'] = max(1, round($product['price'] * (1 + $preview['percent'] / 100)));
                }
            }
            unset($product);
            unset($_SESSION['bulk_preview']);
            flash('Aumento de precios aplicado.');
            go('page=admin');
        case 'bulk_cancel':
            unset($_SESSION['bulk_preview']);
            go('page=admin');
        case 'restore':
            $data = sample_data();
            $_SESSION['cart'] = [];
            unset($_SESSION['bulk_preview']);
            flash('Se restauraron los datos de ejemplo.');
            go('page=admin');
    }
}

if ($page === 'csv') {
    require_admin();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="lista-de-precios.csv"');
    $output = fopen('php://output', 'w');
    if ($output !== false) {
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, ['Producto', 'Rubro', 'Precio ARS', 'Unidad', 'Stock', 'Activo'], ';');
        foreach ($data['products'] as $product) {
            fputcsv($output, [
                $product['name'],
                category_name($data, $product['category_id']),
                $product['price'],
                $product['unit'] === 'kg' ? 'kg' : 'unidad',
                $product['stock'],
                $product['is_active'] ? 'Sí' : 'No',
            ], ';');
        }
        fclose($output);
    }
    exit;
}

if ($page === 'admin') {
    require_admin();
}

$notice = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$categories = $data['categories'];
usort($categories, fn($a, $b) => $a['sort_order'] <=> $b['sort_order']);
$cartCount = array_sum($_SESSION['cart']);
$cartTotal = 0.0;
foreach ($_SESSION['cart'] as $id => $quantity) {
    $product = product_by_id($data, (string)$id);
    if ($product) {
        $cartTotal += (float)$product['price'] * (float)$quantity;
    }
}

$editingProduct = null;
if ($page === 'admin' && isset($_GET['edit'])) {
    $editingProduct = product_by_id($data, (string)$_GET['edit']);
    if (!$editingProduct) {
        $editingProduct = [
            'id' => '', 'category_id' => null, 'name' => '', 'description' => '',
            'price' => '', 'unit' => 'unit', 'step' => 1, 'stock' => 0, 'is_active' => true,
        ];
    }
}
?>
<!doctype html>
<html lang="es-AR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#315b43">
    <title><?= h($data['settings']['store_name']) ?> · Minimercado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php if ($page === 'login'): ?>
    <main class="login-wrap">
        <section class="login-card">
            <a class="back-link" href="index.php">← Volver al catálogo</a>
            <p class="eyebrow">Administración</p>
            <h1>Ingresá al panel</h1>
            <p class="muted">Acceso de demostración para evaluar el catálogo.</p>
            <div class="demo-hint"><strong>Credenciales demo</strong><br>Usuario: <code>demo</code> · Contraseña: <code>demo1234</code></div>
            <?php if ($notice): ?><p class="notice <?= h($notice['kind']) ?>" role="status"><?= h($notice['message']) ?></p><?php endif; ?>
            <form method="post" class="stack">
                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                <input type="hidden" name="action" value="login">
                <label>Usuario<input name="username" autocomplete="username" required></label>
                <label>Contraseña<input type="password" name="password" autocomplete="current-password" required></label>
                <button class="button primary wide" type="submit">Entrar al panel</button>
            </form>
            <p class="small muted">Este acceso está simulado; no protege datos reales ni reemplaza una autenticación segura.</p>
        </section>
    </main>
<?php else: ?>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="index.php">
                <span class="brand-name"><?= h($data['settings']['store_name']) ?></span>
                <span class="brand-hours"><?= h($data['settings']['opening_hours']) ?></span>
            </a>
            <?php if ($page === 'admin'): ?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                    <input type="hidden" name="action" value="logout">
                    <button class="button outline" type="submit">Salir del panel</button>
                </form>
            <?php else: ?>
                <a class="button primary cart-link" href="index.php?page=cart" aria-label="Abrir carrito">
                    <span>🛒</span><span class="cart-label">Mi carrito</span>
                    <span class="cart-count"><?= h(quantity_label((float)$cartCount, 'unit')) ?></span>
                </a>
            <?php endif; ?>
        </div>
    </header>

    <?php if ($notice): ?>
        <div class="notice-wrap"><p class="notice <?= h($notice['kind']) ?>" role="status"><?= h($notice['message']) ?></p></div>
    <?php endif; ?>

    <?php if ($page === 'catalog'): ?>
        <main class="container catalog">
            <?php if ($data['settings']['notice'] !== ''): ?><p class="store-notice"><?= h($data['settings']['notice']) ?></p><?php endif; ?>
            <section class="intro">
                <p class="eyebrow">El almacén del barrio</p>
                <h1>Lo rico y lo útil, cerca de casa</h1>
                <p class="muted">Elegí tus productos y armá tu pedido para confirmar por WhatsApp.</p>
            </section>
            <form class="search-form" method="get">
                <input type="hidden" name="page" value="catalog">
                <?php if (isset($_GET['category'])): ?><input type="hidden" name="category" value="<?= h($_GET['category']) ?>"><?php endif; ?>
                <label class="sr-only" for="search">Buscar productos</label>
                <span aria-hidden="true">⌕</span>
                <input id="search" name="q" value="<?= h($_GET['q'] ?? '') ?>" placeholder="¿Qué estás buscando?">
                <button class="button outline" type="submit">Buscar</button>
            </form>
            <nav class="chips" aria-label="Rubros">
                <a class="chip <?= !isset($_GET['category']) || $_GET['category'] === 'all' ? 'selected' : '' ?>" href="index.php">Todos</a>
                <?php foreach ($categories as $category): ?>
                    <a class="chip <?= ($_GET['category'] ?? '') === $category['id'] ? 'selected' : '' ?>" href="index.php?category=<?= h(rawurlencode($category['id'])) ?>"><?= h($category['name']) ?></a>
                <?php endforeach; ?>
            </nav>
            <?php
            $query = lower(trim((string)($_GET['q'] ?? '')));
            $selectedCategory = (string)($_GET['category'] ?? 'all');
            $visibleProducts = array_values(array_filter($data['products'], function ($product) use ($query, $selectedCategory) {
                return $product['is_active']
                    && ($selectedCategory === 'all' || $product['category_id'] === $selectedCategory)
                    && ($query === '' || strpos(lower($product['name']), $query) !== false);
            }));
            ?>
            <?php if (!$visibleProducts): ?>
                <div class="empty-state"><h2>No encontramos productos</h2><p>Probá con otra búsqueda o rubro.</p></div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($visibleProducts as $product):
                        $emoji = match ($product['category_id']) {
                            'polleria' => '🍗', 'carniceria' => '🥩', 'verduleria' => '🥬',
                            'bazar' => '🧹', 'almacen' => '🧉', 'bebidas' => '🥤', default => '🛍️',
                        };
                        $soldOut = $product['stock'] <= 0;
                        $quantity = (float)($_SESSION['cart'][$product['id']] ?? 0);
                    ?>
                        <article class="product-card">
                            <div class="product-art art-<?= h($product['category_id']) ?>" role="img" aria-label="<?= h(category_name($data, $product['category_id'])) ?>"><span><?= $emoji ?></span></div>
                            <div class="product-info">
                                <div class="product-title-row">
                                    <h2><?= h($product['name']) ?></h2>
                                    <?php if ($soldOut): ?><span class="badge sold-out">Agotado</span><?php endif; ?>
                                </div>
                                <?php if ($product['description'] !== ''): ?><p class="product-description"><?= h($product['description']) ?></p><?php endif; ?>
                                <p class="price"><?= money($product['price']) ?> <small><?= h(unit_label($product)) ?></small></p>
                                <?php if ($soldOut): ?>
                                    <button class="button disabled wide" type="button" disabled>Sin stock</button>
                                <?php elseif ($quantity > 0): ?>
                                    <div class="quantity-control">
                                        <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="decrease"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><button aria-label="Restar <?= h($product['name']) ?>" type="submit">−</button></form>
                                        <strong><?= h(quantity_label($quantity, $product['unit'])) ?></strong>
                                        <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><button aria-label="Agregar <?= h($product['name']) ?>" type="submit">+</button></form>
                                    </div>
                                <?php else: ?>
                                    <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><button class="button primary wide" type="submit">Agregar</button></form>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <footer class="site-footer"><a href="index.php?page=login">Acceso administración</a></footer>
        </main>
        <?php if ($cartCount > 0): ?>
            <a class="mobile-cart" href="index.php?page=cart"><span>🛒 Ver carrito</span><strong><?= money($cartTotal) ?></strong></a>
        <?php endif; ?>

    <?php elseif ($page === 'cart'): ?>
        <main class="container narrow">
            <a class="back-link" href="index.php">← Seguir comprando</a>
            <h1 class="page-title">Tu pedido</h1>
            <?php
            $cartProducts = [];
            $priceChanged = false;
            $hasUnavailable = false;
            foreach ($_SESSION['cart'] as $id => $quantity) {
                $product = product_by_id($data, (string)$id);
                if ($product) {
                    $cartProducts[] = [$product, (float)$quantity];
                    if (!$product['is_active'] || $product['stock'] <= 0) {
                        $hasUnavailable = true;
                    }
                    $savedPrice = $_SESSION['cart_prices'][$id] ?? $product['price'];
                    if ((float)$savedPrice !== (float)$product['price']) {
                        $priceChanged = true;
                        $_SESSION['cart_prices'][$id] = $product['price'];
                    }
                }
            }
            if ($priceChanged): ?><p class="notice warning">Actualizamos los precios del carrito según el catálogo vigente.</p><?php endif; ?>
            <?php if ($hasUnavailable): ?><p class="notice warning">Hay productos agotados o inactivos. Quitalos para continuar.</p><?php endif; ?>
            <?php if (!$cartProducts): ?>
                <section class="empty-state"><div class="empty-icon">🛍️</div><h2>Tu carrito está vacío</h2><p>El catálogo está lleno de cosas ricas y útiles.</p><a class="button primary" href="index.php">Volver al catálogo</a></section>
            <?php else: ?>
                <div class="cart-list">
                    <?php foreach ($cartProducts as [$product, $quantity]): ?>
                        <article class="cart-item">
                            <div class="cart-item-heading">
                                <div><h2><?= h($product['name']) ?></h2><p class="muted"><?= money($product['price']) ?> <?= h(unit_label($product)) ?><?php if (!$product['is_active'] || $product['stock'] <= 0): ?> · <strong class="text-red">No disponible</strong><?php endif; ?></p></div>
                                <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="remove"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><button class="icon-button danger" type="submit" aria-label="Quitar <?= h($product['name']) ?>">×</button></form>
                            </div>
                            <div class="cart-item-bottom">
                                <div class="quantity-control compact">
                                    <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="decrease"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><button aria-label="Restar cantidad" type="submit">−</button></form>
                                    <strong><?= h(quantity_label($quantity, $product['unit'])) ?></strong>
                                    <?php if ($product['is_active'] && $product['stock'] > 0): ?><form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="return_to" value="cart"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>"><button aria-label="Sumar cantidad" type="submit">+</button></form><?php else: ?><button disabled aria-label="Producto no disponible">+</button><?php endif; ?>
                                </div>
                                <strong><?= money($product['price'] * $quantity) ?></strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <form method="post" class="clear-cart"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="clear_cart"><button class="text-button" type="submit">Vaciar carrito</button></form>
                <section class="total-box">
                    <div class="total-line"><strong>Total estimado</strong><strong class="total-price"><?= money($cartTotal) ?></strong></div>
                    <p>Los productos vendidos por kilo son estimados: el importe final se confirma después del pesaje. El pedido se confirma por WhatsApp.</p>
                </section>
                <section class="form-card">
                    <h2>¿Cómo te lo preparamos?</h2>
                    <form method="post" action="index.php?page=whatsapp" target="_blank" rel="noopener noreferrer" class="stack">
                        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
                        <input type="hidden" name="action" value="whatsapp">
                        <label>Tu nombre <span class="text-red">*</span><input name="customer_name" required autocomplete="name"></label>
                        <fieldset class="delivery-options"><legend>Tipo de entrega</legend>
                            <label><input type="radio" name="delivery" value="retiro" checked> Retiro por el local</label>
                            <label><input type="radio" name="delivery" value="envio"> Envío a domicilio</label>
                        </fieldset>
                        <label>Dirección <span class="text-red">(obligatoria si elegís envío)</span><input id="delivery-address" name="address" autocomplete="street-address"></label>
                        <label>Notas (opcional)<textarea name="notes" rows="3" placeholder="Alguna indicación para tu pedido…"></textarea></label>
                        <button class="button primary wide tall" type="submit" <?= $hasUnavailable ? 'disabled' : '' ?>>Enviar pedido por WhatsApp</button>
                        <?php if ($hasUnavailable): ?><p class="text-red small">Quitá los productos no disponibles antes de enviar el pedido.</p><?php endif; ?>
                    </form>
                </section>
            <?php endif; ?>
        </main>

    <?php elseif ($page === 'admin'): ?>
        <main class="container admin">
            <div class="admin-heading">
                <div><p class="eyebrow">Panel de control</p><h1><?= h($data['settings']['store_name']) ?></h1></div>
                <a class="button outline" href="index.php?page=csv">↓ Exportar CSV</a>
            </div>
            <p class="admin-intro">Los cambios se guardan en la sesión de esta demo y se mantienen al recargar en este navegador.</p>

            <section class="admin-section">
                <div class="section-heading"><div><h2>Productos</h2><p>Precio y stock se guardan al salir del campo.</p></div><a class="button primary" href="index.php?page=admin&edit=new">＋ Nuevo</a></div>
                <form method="get" class="admin-filters">
                    <input type="hidden" name="page" value="admin">
                    <label class="sr-only" for="admin-q">Buscar producto</label><input id="admin-q" name="q" value="<?= h($_GET['q'] ?? '') ?>" placeholder="Buscar por nombre…">
                    <label class="sr-only" for="admin-category">Filtrar por rubro</label><select id="admin-category" name="category"><option value="all">Todos los rubros</option><?php foreach ($categories as $category): ?><option value="<?= h($category['id']) ?>" <?= ($_GET['category'] ?? 'all') === $category['id'] ? 'selected' : '' ?>><?= h($category['name']) ?></option><?php endforeach; ?></select>
                    <button class="button outline" type="submit">Filtrar</button>
                </form>
                <?php
                $adminQuery = lower(trim((string)($_GET['q'] ?? '')));
                $adminCategory = (string)($_GET['category'] ?? 'all');
                $adminProducts = array_values(array_filter($data['products'], fn($product) =>
                    ($adminCategory === 'all' || $product['category_id'] === $adminCategory)
                    && ($adminQuery === '' || strpos(lower($product['name']), $adminQuery) !== false)
                ));
                usort($adminProducts, fn($a, $b) => strcasecmp($a['name'], $b['name']));
                ?>
                <?php if (!$adminProducts): ?><div class="empty-state compact-empty">No hay productos para mostrar.</div><?php endif; ?>
                <div class="admin-product-list">
                    <?php foreach ($adminProducts as $product): ?>
                        <article class="admin-product">
                            <div class="admin-product-title"><div><h3><?= h($product['name']) ?></h3><p><?= h(category_name($data, $product['category_id'])) ?> · <?= $product['unit'] === 'kg' ? 'por kg' : 'por unidad' ?> · paso <?= h($product['step']) ?></p></div><a class="button small outline" href="index.php?page=admin&edit=<?= h(rawurlencode($product['id'])) ?>">Editar</a></div>
                            <form method="post" class="inline-product-form">
                                <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="inline_product"><input type="hidden" name="product_id" value="<?= h($product['id']) ?>">
                                <label>Precio ($)<input name="price" type="number" min="1" step="1" required value="<?= h($product['price']) ?>" onchange="this.form.requestSubmit()"></label>
                                <label>Stock<input name="stock" type="number" min="0" step="<?= $product['unit'] === 'kg' ? '0.25' : '1' ?>" required value="<?= h($product['stock']) ?>" onchange="this.form.requestSubmit()"></label>
                                <label class="switch-label"><input type="checkbox" name="is_active" value="1" <?= $product['is_active'] ? 'checked' : '' ?> onchange="this.form.requestSubmit()"> Activo</label>
                                <button class="button outline small save-inline" type="submit">Guardar</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <?php if ($editingProduct): ?>
                <section class="admin-section editor-section" id="editor">
                    <div class="section-heading"><div><h2><?= $editingProduct['id'] !== '' ? 'Editar producto' : 'Nuevo producto' ?></h2><p>Completá los datos del producto.</p></div><a class="icon-button" href="index.php?page=admin" aria-label="Cerrar editor">×</a></div>
                    <form method="post" class="admin-form-grid">
                        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_product"><input type="hidden" name="product_id" value="<?= h($editingProduct['id']) ?>">
                        <label class="span-two">Nombre<input name="name" required value="<?= h($editingProduct['name']) ?>"></label>
                        <label>Rubro<select name="category_id"><option value="">Sin rubro</option><?php foreach ($categories as $category): ?><option value="<?= h($category['id']) ?>" <?= $editingProduct['category_id'] === $category['id'] ? 'selected' : '' ?>><?= h($category['name']) ?></option><?php endforeach; ?></select></label>
                        <label>Unidad<select name="unit"><option value="unit" <?= $editingProduct['unit'] === 'unit' ? 'selected' : '' ?>>Por unidad</option><option value="kg" <?= $editingProduct['unit'] === 'kg' ? 'selected' : '' ?>>Por kilo</option></select></label>
                        <label>Paso de cantidad<input name="step" type="number" min="0.01" step="0.01" required value="<?= h($editingProduct['step']) ?>"></label>
                        <label>Precio (ARS)<input name="price" type="number" min="1" step="1" required value="<?= h($editingProduct['price']) ?>"></label>
                        <label>Stock<input name="stock" type="number" min="0" step="0.25" required value="<?= h($editingProduct['stock']) ?>"></label>
                        <label class="span-two">Descripción<textarea name="description" rows="3"><?= h($editingProduct['description']) ?></textarea></label>
                        <label class="check-label span-two"><input type="checkbox" name="is_active" value="1" <?= $editingProduct['is_active'] ? 'checked' : '' ?>> Visible en el catálogo</label>
                        <div class="form-actions span-two"><button class="button primary" type="submit">Guardar producto</button><a class="button outline" href="index.php?page=admin">Cancelar</a></div>
                    </form>
                </section>
            <?php endif; ?>

            <section class="admin-section">
                <h2>Aumento masivo de precios</h2><p class="section-copy">Usá un porcentaje positivo para aumentar o negativo para reducir.</p>
                <form method="post" class="bulk-form">
                    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="bulk_preview">
                    <label>Porcentaje (%)<input type="number" name="percent" step="0.1" value="<?= h($_SESSION['bulk_preview']['percent'] ?? '5') ?>" required></label>
                    <label>Aplicar a<select name="category_id"><option value="all">Todos los rubros</option><?php foreach ($categories as $category): ?><option value="<?= h($category['id']) ?>" <?= ($_SESSION['bulk_preview']['category_id'] ?? '') === $category['id'] ? 'selected' : '' ?>><?= h($category['name']) ?></option><?php endforeach; ?></select></label>
                    <button class="button tomato" type="submit">Ver vista previa</button>
                </form>
                <?php if (isset($_SESSION['bulk_preview'])):
                    $preview = $_SESSION['bulk_preview'];
                    $previewProducts = array_values(array_filter($data['products'], fn($product) => $preview['category_id'] === 'all' || $product['category_id'] === $preview['category_id']));
                ?>
                    <div class="preview-box"><h3>Vista previa · <?= count($previewProducts) ?> productos</h3>
                        <div class="preview-list"><?php foreach ($previewProducts as $product): ?><div><span><?= h($product['name']) ?></span><strong><?= money($product['price']) ?> → <?= money(max(1, round($product['price'] * (1 + $preview['percent'] / 100)))) ?></strong></div><?php endforeach; ?></div>
                        <div class="form-actions">
                            <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="bulk_apply"><button class="button primary" type="submit">Confirmar y aplicar</button></form>
                            <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="bulk_cancel"><button class="button outline" type="submit">Cancelar</button></form>
                        </div>
                    </div>
                <?php endif; ?>
            </section>

            <section class="admin-section">
                <h2>Rubros</h2><p class="section-copy">No se puede eliminar un rubro que tenga productos asignados.</p>
                <form method="post" class="new-category-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="new_category"><label class="sr-only" for="new-category">Nombre del rubro nuevo</label><input id="new-category" name="name" placeholder="Nuevo rubro…" required><button class="button primary" type="submit">＋ Crear rubro</button></form>
                <div class="category-list"><?php foreach ($categories as $index => $category): ?>
                    <div class="category-row">
                        <form method="post" class="category-rename"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_category"><input type="hidden" name="category_id" value="<?= h($category['id']) ?>"><label class="sr-only" for="category-<?= h($category['id']) ?>">Nombre del rubro</label><input id="category-<?= h($category['id']) ?>" name="name" value="<?= h($category['name']) ?>"><button class="button small outline" type="submit">Renombrar</button></form>
                        <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="move_category"><input type="hidden" name="category_id" value="<?= h($category['id']) ?>"><input type="hidden" name="direction" value="-1"><button class="icon-button" type="submit" aria-label="Subir rubro" <?= $index === 0 ? 'disabled' : '' ?>>↑</button></form>
                        <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="move_category"><input type="hidden" name="category_id" value="<?= h($category['id']) ?>"><input type="hidden" name="direction" value="1"><button class="icon-button" type="submit" aria-label="Bajar rubro" <?= $index === count($categories) - 1 ? 'disabled' : '' ?>>↓</button></form>
                        <form method="post"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="delete_category"><input type="hidden" name="category_id" value="<?= h($category['id']) ?>"><button class="icon-button danger" type="submit" aria-label="Eliminar rubro">×</button></form>
                    </div>
                <?php endforeach; ?></div>
            </section>

            <section class="admin-section">
                <h2>Ajustes del local</h2>
                <form method="post" class="admin-form-grid">
                    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="save_settings">
                    <label>Nombre del local<input name="store_name" required value="<?= h($data['settings']['store_name']) ?>"></label>
                    <label>WhatsApp (solo dígitos)<input name="whatsapp_number" inputmode="numeric" pattern="[0-9]+" required value="<?= h($data['settings']['whatsapp_number']) ?>"></label>
                    <label class="span-two">Horario<input name="opening_hours" value="<?= h($data['settings']['opening_hours']) ?>"></label>
                    <label class="span-two">Aviso en catálogo<textarea name="notice" rows="3"><?= h($data['settings']['notice']) ?></textarea></label>
                    <div class="span-two"><button class="button primary" type="submit">Guardar ajustes</button><p class="warning-box">Reemplazá el número de ejemplo (5490000000000) por el real con código de país, sin + ni espacios.</p></div>
                </form>
            </section>

            <section class="admin-section danger-section">
                <h2>Datos de demostración</h2><p class="section-copy">Reemplaza los cambios de esta sesión por los productos y ajustes originales.</p>
                <form method="post" class="restore-form"><input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="action" value="restore"><label class="check-label"><input type="checkbox" required> Confirmo que quiero reemplazar los cambios de esta sesión</label><button class="button danger-button" type="submit">↻ Restaurar datos de ejemplo</button></form>
            </section>
            <p class="security-note">El acceso de esta demo es simulado. En producción, la seguridad debe implementarse con autenticación real y controles de acceso en el servidor.</p>
        </main>

    <?php else: ?>
        <main class="container narrow"><section class="empty-state"><h1>Página no encontrada</h1><a class="button primary" href="index.php">Ir al catálogo</a></section></main>
    <?php endif; ?>
<?php endif; ?>
<script>
  const deliveryAddress = document.getElementById("delivery-address");
  const deliveryChoices = document.querySelectorAll('input[name="delivery"]');
  function updateAddressRequirement() {
    const shipping = document.querySelector('input[name="delivery"]:checked')?.value === "envio";
    if (deliveryAddress) deliveryAddress.required = Boolean(shipping);
  }
  deliveryChoices.forEach((choice) => choice.addEventListener("change", updateAddressRequirement));
</script>
</body>
</html>
