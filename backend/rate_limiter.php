<?php
/**
 * File-based Login Rate Limiter (5 failed attempts -> 5 minute lockout).
 */
function check_login_rate_limit(string $identifier): array {
    $maxAttempts = 5;
    $lockoutSeconds = 300;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = hash('sha256', strtolower(trim($identifier)) . '|' . $ip);
    $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'rl_jungle_' . $key . '.json';

    $data = ['attempts' => 0, 'lock_until' => 0];
    if (is_file($file)) {
        $raw = @file_get_contents($file);
        $decoded = $raw ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            $data = $decoded;
        }
    }

    $now = time();
    if (!empty($data['lock_until']) && $data['lock_until'] > $now) {
        return [
            'allowed' => false,
            'remaining_seconds' => $data['lock_until'] - $now,
            'attempts_left' => 0
        ];
    }

    if (!empty($data['lock_until']) && $data['lock_until'] <= $now) {
        $data = ['attempts' => 0, 'lock_until' => 0];
        @file_put_contents($file, json_encode($data));
    }

    return [
        'allowed' => true,
        'remaining_seconds' => 0,
        'attempts_left' => max(0, $maxAttempts - (int)$data['attempts'])
    ];
}

function record_failed_login(string $identifier): array {
    $maxAttempts = 5;
    $lockoutSeconds = 300;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = hash('sha256', strtolower(trim($identifier)) . '|' . $ip);
    $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'rl_jungle_' . $key . '.json';

    $data = ['attempts' => 0, 'lock_until' => 0];
    if (is_file($file)) {
        $raw = @file_get_contents($file);
        $decoded = $raw ? json_decode($raw, true) : null;
        if (is_array($decoded)) {
            $data = $decoded;
        }
    }

    $now = time();
    if (!empty($data['lock_until']) && $data['lock_until'] <= $now) {
        $data = ['attempts' => 0, 'lock_until' => 0];
    }

    $data['attempts'] = (int)($data['attempts'] ?? 0) + 1;
    if ($data['attempts'] >= $maxAttempts) {
        $data['lock_until'] = $now + $lockoutSeconds;
    }

    @file_put_contents($file, json_encode($data));

    return [
        'locked' => !empty($data['lock_until']) && $data['lock_until'] > $now,
        'attempts_left' => max(0, $maxAttempts - $data['attempts']),
        'remaining_seconds' => max(0, (int)$data['lock_until'] - $now)
    ];
}

function clear_login_rate_limit(string $identifier): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = hash('sha256', strtolower(trim($identifier)) . '|' . $ip);
    $file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'rl_jungle_' . $key . '.json';
    if (is_file($file)) {
        @unlink($file);
    }
}
?>
