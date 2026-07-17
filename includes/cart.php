<?php
/** Sepet yardımcıları - session tabanlı */

function cart_get(): array {
    return $_SESSION['cart'] ?? [];
}

function cart_set(array $cart): void {
    $_SESSION['cart'] = $cart;
}

function cart_clear(): void {
    unset($_SESSION['cart']);
}

function cart_count(): int {
    $total = 0;
    foreach (cart_get() as $qty) { $total += (int)$qty; }
    return $total;
}

function cart_add_product(int $productId, int $qty = 1): void {
    $cart = cart_get();
    $cart[$productId] = ($cart[$productId] ?? 0) + max(1, $qty);
    cart_set($cart);
}

function cart_set_qty(int $productId, int $qty): void {
    $cart = cart_get();
    if ($qty <= 0) { unset($cart[$productId]); }
    else { $cart[$productId] = $qty; }
    cart_set($cart);
}

function cart_remove(int $productId): void {
    $cart = cart_get();
    unset($cart[$productId]);
    cart_set($cart);
}

/** Sepet detayı - ürün bilgileriyle beraber döner */
function cart_details(PDO $pdo): array {
    $cart = cart_get();
    if (!$cart) return ['items' => [], 'total' => 0.0, 'count' => 0];
    $ids = array_map('intval', array_keys($cart));
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();
    $items = [];
    $total = 0.0;
    $count = 0;
    foreach ($rows as $r) {
        $qty = (int)$cart[$r['id']];
        $sub = (float)$r['price'] * $qty;
        $total += $sub;
        $count += $qty;
        $items[] = [
            'id'       => (int)$r['id'],
            'name'     => $r['name'],
            'barcode'  => $r['barcode'],
            'image'    => $r['image'],
            'price'    => (float)$r['price'],
            'purchase_price' => (float)$r['purchase_price'],
            'stock'    => (int)$r['stock'],
            'quantity' => $qty,
            'subtotal' => $sub,
        ];
    }
    return ['items' => $items, 'total' => $total, 'count' => $count];
}

/** Sepeti onayla - satışı işle, stok düş, hareket kaydet */
function cart_checkout(PDO $pdo, ?int $userId = null, ?string $note = null): array {
    $details = cart_details($pdo);
    if (!$details['items']) {
        return ['ok' => false, 'error' => 'Sepetiniz boş.'];
    }
    // Stok kontrolü
    foreach ($details['items'] as $it) {
        if ($it['quantity'] > $it['stock']) {
            return ['ok' => false, 'error' => 'Yetersiz stok: ' . $it['name'] . ' (stok: ' . $it['stock'] . ')'];
        }
    }
    $pdo->beginTransaction();
    try {
        $totalCost = 0.0;
        foreach ($details['items'] as $it) {
            $totalCost += $it['purchase_price'] * $it['quantity'];
        }
        $pdo->prepare('INSERT INTO sales (user_id,total_amount,total_cost,item_count,note) VALUES (?,?,?,?,?)')
            ->execute([$userId, $details['total'], $totalCost, $details['count'], $note]);
        $saleId = (int)$pdo->lastInsertId();

        $insItem = $pdo->prepare('INSERT INTO sale_items (sale_id,product_id,product_name,barcode,unit_price,unit_cost,quantity,subtotal) VALUES (?,?,?,?,?,?,?,?)');
        $updStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        $insMove  = $pdo->prepare('INSERT INTO stock_movements (product_id,product_name,previous_stock,new_stock,change_qty,movement_type,reference_id,note,user_id) VALUES (?,?,?,?,?,?,?,?,?)');

        foreach ($details['items'] as $it) {
            $insItem->execute([
                $saleId, $it['id'], $it['name'], $it['barcode'],
                $it['price'], $it['purchase_price'], $it['quantity'], $it['subtotal'],
            ]);
            $updStock->execute([$it['quantity'], $it['id']]);
            $newStock = $it['stock'] - $it['quantity'];
            $insMove->execute([
                $it['id'], $it['name'], $it['stock'], $newStock, -$it['quantity'],
                'sale', $saleId, 'Satış #' . $saleId, $userId,
            ]);
        }
        $pdo->commit();
        cart_clear();
        return ['ok' => true, 'sale_id' => $saleId, 'total' => $details['total']];
    } catch (Throwable $e) {
        $pdo->rollBack();
        return ['ok' => false, 'error' => 'Satış kaydedilemedi: ' . $e->getMessage()];
    }
}
