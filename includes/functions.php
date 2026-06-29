<?php

function has_column($conn, $table, $column) {
    static $cache = [];
    $key = $table . '.' . $column;
    if (isset($cache[$key])) return $cache[$key];
    $table = $conn->real_escape_string($table);
    $column = $conn->real_escape_string($column);
    $result = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    return $cache[$key] = ($result && $result->num_rows > 0);
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function csrf_field() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

function verify_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}

function redirect_to($path) {
    header('Location: ' . $path);
    exit();
}

function add_notification($conn, $message, $type) {
    $stmt = $conn->prepare("INSERT INTO notifications (message, type) VALUES (?, ?)");
    if ($stmt) {
        $stmt->bind_param('ss', $message, $type);
        $stmt->execute();
    }
}

function bind_statement($stmt, $types, array $values) {
    $params = [$types];
    foreach ($values as $key => $value) {
        $params[] = &$values[$key];
    }
    call_user_func_array([$stmt, 'bind_param'], $params);
}

function project_statuses() {
    return [
        'active'    => 'Active',
        'pending'   => 'Pending',
        'completed' => 'Completed',
    ];
}

function project_progress($status) {
    $map = ['pending' => 10, 'active' => 50, 'completed' => 100];
    return $map[$status] ?? 0;
}