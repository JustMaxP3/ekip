<?php
/**
 * Admin-only POS / cart AJAX API.
 *   GET  ?action=get                                  -> current cart snapshot
 *   POST action=add     product_id [quantity]         -> add product
 *   POST action=qty     product_id quantity           -> set quantity
 *   POST action=remove  product_id                    -> remove line
 *   POST action=clear                                 -> empty cart
 *   POST action=lookup  code                          -> find by barcode / name / id and add
 *   POST action=search  q                             -> product suggestions (no cart change)
 *   POST action=checkout [note]                       -> commit sale
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/cart.php';

header('Content-Type: application/json; charset=utf-8');

function json_out(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Admin-only endpoint (POS is internal)
if (!is_admin()) {
    json_out(['ok' => false, 'error' => 'Bu işlem için yönetici girişi gereklidir.'], 403);
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? '';

function snapshot(PDO $pdo): array {
    $d = cart_details($pdo);
    return [
        'items' => array_map(function ($i) {
            $i['unit_price_fmt'] = format_price($i['price']);
            $i['subtotal_fmt']   = format_price($i['subtotal']);
            return $i;
        }, $d['items']),
        'total'     => $d['total'],
        'total_fmt' => format_price($d['total']),
        'count'     => $d['count'],
    ];
}

/**
 * Find a single product by scanned/typed code.
 * Priority:
 *   1) exact barcode match
 *   2) numeric id match
 *   3) unique LIKE match on barcode
 *   4) unique LIKE match on name
 */
function find_product(PDO $pdo, string $code): ?array {
    $code = trim($code);
    if ($code === '') return null;

    $stmt = $pdo->prepare('SELECT * FROM products WHERE barcode = ? LIMIT 1');
    $stmt->execute([$code]);
    if ($p = $stmt->fetch()) return $p;

    if (ctype_digit($code)) {
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([(int)$code]);
        if ($p = $stmt->fetch()) return $p;
    }

    $like = '%' . $code . '%';
    $stmt = $pdo->prepare('SELECT * FROM products WHERE barcode LIKE ? LIMIT 2');
    $stmt->execute([$like]);
    $rows = $stmt->fetchAll();
    if (count($rows) === 1) return $rows[0];

    $stmt = $pdo->prepare('SELECT * FROM products WHERE name LIKE ? LIMIT 2');
    $stmt->execute([$like]);
    $rows = $stmt->fetchAll();
    if (count($rows) === 1) return $rows[0];

    return null;
}

if ($method === 'GET' && $action === 'get') {
    json_out(['ok' => true, 'cart' => snapshot($pdo)]);
}

if ($method !== 'POST') {
    json_out(['ok' => false, 'error' => 'Geçersiz istek.'], 405);
}

// CSRF
$token = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    json_out(['ok' => false, 'error' => 'CSRF hatası, sayfayı yenileyin.'], 419);
}

switch ($action) {
    case 'add': {
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare('SELECT id, name, stock FROM products WHERE id = ?');
        $stmt->execute([$pid]);
        $p = $stmt->fetch();
        if (!$p) json_out(['ok' => false, 'error' => 'Ürün bulunamadı.'], 404);
        $current = (int)(cart_get()[$pid] ?? 0);
        if ($current + $qty > (int)$p['stock']) {
            json_out(['ok' => false, 'error' => 'Yetersiz stok. Mevcut: ' . $p['stock']]);
        }
        cart_add_product($pid, $qty);
        json_out(['ok' => true, 'message' => $p['name'] . ' sepete eklendi.', 'cart' => snapshot($pdo)]);
    }

    case 'qty': {
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        if ($qty > 0) {
            $stmt = $pdo->prepare('SELECT stock, name FROM products WHERE id = ?');
            $stmt->execute([$pid]);
            $p = $stmt->fetch();
            if (!$p) json_out(['ok' => false, 'error' => 'Ürün bulunamadı.'], 404);
            if ($qty > (int)$p['stock']) json_out(['ok' => false, 'error' => 'Yetersiz stok: ' . $p['name']]);
        }
        cart_set_qty($pid, $qty);
        json_out(['ok' => true, 'cart' => snapshot($pdo)]);
    }

    case 'remove': {
        cart_remove((int)($_POST['product_id'] ?? 0));
        json_out(['ok' => true, 'cart' => snapshot($pdo)]);
    }

    case 'clear': {
        cart_clear();
        json_out(['ok' => true, 'cart' => snapshot($pdo)]);
    }

    case 'lookup': {
        $code = trim((string)($_POST['code'] ?? $_POST['barcode'] ?? ''));
        if ($code === '') json_out(['ok' => false, 'error' => 'Kod boş.']);
        $p = find_product($pdo, $code);
        if (!$p) json_out(['ok' => false, 'error' => 'Eşleşen ürün bulunamadı: ' . $code]);
        $current = (int)(cart_get()[$p['id']] ?? 0);
        if ($current + 1 > (int)$p['stock']) {
            json_out(['ok' => false, 'error' => 'Yetersiz stok: ' . $p['name']]);
        }
        cart_add_product((int)$p['id'], 1);
        json_out([
            'ok'      => true,
            'message' => $p['name'] . ' sepete eklendi.',
            'product' => ['id' => (int)$p['id'], 'name' => $p['name'], 'barcode' => $p['barcode']],
            'cart'    => snapshot($pdo),
        ]);
    }

    case 'search': {
        $q = trim((string)($_POST['q'] ?? ''));
        if ($q === '') json_out(['ok' => true, 'results' => []]);
        $like = '%' . $q . '%';
        $stmt = $pdo->prepare(
            'SELECT id, name, barcode, price, stock FROM products
             WHERE name LIKE ? OR barcode LIKE ?
             ORDER BY name LIMIT 12'
        );
        $stmt->execute([$like, $like]);
        $rows = $stmt->fetchAll();
        foreach ($rows as &$r) {
            $r['price_fmt'] = format_price((float)$r['price']);
        }
        json_out(['ok' => true, 'results' => $rows]);
    }

    case 'checkout': {
        $note = trim((string)($_POST['note'] ?? '')) ?: null;
        $uid  = current_user()['id'] ?? null;
        $res  = cart_checkout($pdo, $uid ? (int)$uid : null, $note);
        if (!$res['ok']) json_out($res);
        json_out([
            'ok'        => true,
            'sale_id'   => $res['sale_id'],
            'total_fmt' => format_price($res['total']),
            'message'   => 'Satış tamamlandı. #' . $res['sale_id'],
        ]);
    }
}

json_out(['ok' => false, 'error' => 'Bilinmeyen aksiyon.'], 400);
