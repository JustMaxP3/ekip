<?php
/** Genel yardımcı fonksiyonlar */

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string {
    return BASE_URL . ltrim($path, '/');
}

function redirect(string $path): void {
    header('Location: ' . url($path));
    exit;
}

function flash_set(string $type, string $message): void {
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_get(): array {
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flash;
}

function render_flash(): string {
    $html = '';
    foreach (flash_get() as $f) {
        $type = in_array($f['type'], ['success','danger','warning','info'], true) ? $f['type'] : 'info';
        $html .= '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">'
              . e($f['message'])
              . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>'
              . '</div>';
    }
    return $html;
}

function format_price(float $price): string {
    return number_format($price, 2, ',', '.') . ' ₺';
}

/** Basit pagination hesabı */
function paginate(int $total, int $perPage, int $page): array {
    $totalPages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    return compact('total', 'perPage', 'page', 'totalPages', 'offset');
}
