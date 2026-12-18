<?php
declare(strict_types=1);

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never {
    if (BASE_URL === '' && str_starts_with($path, '/PesisirCare/')) {
        $path = substr($path, strlen('/PesisirCare'));
    } elseif (BASE_URL !== '' && str_starts_with($path, '/PesisirCare/')) {
        // Keep alias URLs under /PesisirCare.
    }
    header('Location: ' . $path);
    exit;
}

function flash(string $key, ?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function report_number(PDO $pdo): string {
    $year = date('Y');
    $pdo->exec("UPDATE app_counters SET last_number = last_number + 1 WHERE name = 'report'");
    $counter = (int)$pdo->query("SELECT last_number FROM app_counters WHERE name = 'report'")->fetchColumn();
    return 'PC-' . $year . '-' . str_pad((string)$counter, 5, '0', STR_PAD_LEFT);
}
