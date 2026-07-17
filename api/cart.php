<?php
/**
 * Sepet AJAX API
 *   GET  ?action=get                  -> sepet içeriği
 *   POST action=add     product_id    -> ürünü ekle
 *   POST action=qty     product_id qty
 *   POST action=remove  product_id
 *   POST action=clear
 *   POST action=lookup  barcode       -> barkoddan ürün bul + sepete ekle
 *   POST action=checkout note?
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/cart.php';

header('Content-Type: application/json; charset=utf-8');

function json_out(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_REQUEST['action'] ?? '';

// Cart snapshot helper
function snapshot(PDO $pdo): array {
    $d = cart_details($pdo);
    return [
        'items' => array_map(function($i) {
            $i['unit_price_fmt'] = format_price($i['price']);
            $i['subtotal_fmt']   = format_price($i['subtotal']);
            return $i;
        }, $d['items']),
        'total'     => $d['total'],
        'total_fmt' => format_price($d['total']),
        'count'     => $d['count'],
    ];
}

if ($method === 'GET' && $action === 'get') {
    json_out(['ok' => true, 'cart' => snapshot($pdo)]);
}

if ($method !== 'POST') {
    json_out(['ok' => false, 'error' => 'Geçersiz istek.'], 405);
}

// CSRF for POST
$token = $_POST['csrf_token'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    json_out(['ok' => false, 'error' => 'CSRF hatası.'], 419);
}

switch ($action) {
    case 'add': {
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $stmt = $pdo->prepare('SELECT id, name, stock FROM products WHERE id=?');
        $stmt->execute([$pid]);
        $p = $stmt->fetch();
        if (!$p) json_out(['ok'=>false,'error'=>'Ürün bulunamadı.'], 404);
        $current = (int)(cart_get()[$pid] ?? 0);
        if ($current + $qty > (int)$p['stock']) {
            json_out(['ok'=>false,'error'=>'Yetersiz stok. Mevcut: '.$p['stock']]);
        }
        cart_add_product($pid, $qty);
        json_out(['ok'=>true,'message'=>$p['name'].' sepete eklendi.','cart'=>snapshot($pdo)]);
    }
    case 'qty': {
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        if ($qty > 0) {
            $stmt = $pdo->prepare('SELECT stock, name FROM products WHERE id=?');
            $stmt->execute([$pid]);
            $p = $stmt->fetch();
            if (!$p) json_out(['ok'=>false,'error'=>'Ürün bulunamadı.'], 404);
            if ($qty > (int)$p['stock']) json_out(['ok'=>false,'error'=>'Yetersiz stok.']);
        }
        cart_set_qty($pid, $qty);
        json_out(['ok'=>true,'cart'=>snapshot($pdo)]);
    }
    case 'remove': {
        cart_remove((int)($_POST['product_id'] ?? 0));
        json_out(['ok'=>true,'cart'=>snapshot($pdo)]);
    }
    case 'clear': {
        cart_clear();
        json_out(['ok'=>true,'cart'=>snapshot($pdo)]);
    }
    case 'lookup': {
        $barcode = trim((string)($_POST['barcode'] ?? ''));
        if ($barcode === '') json_out(['ok'=>false,'error'=>'Barkod boş.']);
        $stmt = $pdo->prepare('SELECT id, name, stock FROM products WHERE barcode=? LIMIT 1');
        $stmt->execute([$barcode]);
        $p = $stmt->fetch();
        if (!$p) json_out(['ok'=>false,'error'=>'Barkod eşleşen ürün yok: '.$barcode]);
        $current = (int)(cart_get()[$p['id']] ?? 0);
        if ($current + 1 > (int)$p['stock']) {
            json_out(['ok'=>false,'error'=>'Yetersiz stok: '.$p['name']]);
        }
        cart_add_product((int)$p['id'], 1);
        json_out(['ok'=>true,'message'=>$p['name'].' sepete eklendi.','product'=>$p,'cart'=>snapshot($pdo)]);
    }
    case 'checkout': {
        $note = trim((string)($_POST['note'] ?? '')) ?: null;
        $uid  = current_user()['id'] ?? null;
        $res  = cart_checkout($pdo, $uid ? (int)$uid : null, $note);
        if (!$res['ok']) json_out($res);
        json_out(['ok'=>true,'sale_id'=>$res['sale_id'],'total_fmt'=>format_price($res['total']),'message'=>'Satış tamamlandı. #'.$res['sale_id']]);
    }
}

json_out(['ok'=>false,'error'=>'Bilinmeyen aksiyon.'], 400);
