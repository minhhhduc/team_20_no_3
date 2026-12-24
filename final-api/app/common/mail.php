<?php

require_once __DIR__ . '/api.php';
require_once __DIR__ . '/../../config.php';

// Gửi email tài khoản qua Brevo.
function send_account_email(string $to, string $subject, string $body): void
{
    $env = parse_ini_file(dirname(__DIR__, 3) . '/.env');
    $from = $env['MAIL_FROM'] ?? '';
    $apiKey = $env['BREVO_API_KEY'] ?? '';
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL) || $apiKey === '') {
        error_log('Email tài khoản: thiếu hoặc sai cấu hình người gửi.');
        throw new ApiException(503, 'Không gửi được email, vui lòng thử lại sau.');
    }
    $request = curl_init('https://api.brevo.com/v3/smtp/email');
    curl_setopt_array($request, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'api-key: ' . $apiKey],
        CURLOPT_POSTFIELDS => json_encode([
            'sender' => ['email' => $from],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'textContent' => $body,
        ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
    ]);
    $response = curl_exec($request);
    $status = curl_getinfo($request, CURLINFO_HTTP_CODE);
    curl_close($request);
    if ($response === false || $status < 200 || $status >= 300) {
        error_log('Email tài khoản: máy chủ gửi thư không nhận yêu cầu.');
        throw new ApiException(503, 'Không gửi được email, vui lòng thử lại sau.');
    }
}

// Gửi liên kết kích hoạt tài khoản cho người đăng ký.
function send_activation_email(array $user, string $token): void
{
    global $config;
    $base = rtrim($config['app_url'], '/');
    if (!filter_var($base, FILTER_VALIDATE_URL) || !in_array(parse_url($base, PHP_URL_SCHEME), ['http', 'https'], true)) {
        error_log('Email kích hoạt: app_url trong config.php không hợp lệ.');
        throw new ApiException(503, 'Không gửi được email kích hoạt, vui lòng thử lại sau.');
    }
    $link = $base . '/#activate?token=' . rawurlencode($token);
    send_account_email($user['email'], '[Quản lý khách hàng (CRM)] Kích hoạt tài khoản',
        "Xin chào {$user['name']},\nBạn vừa đăng ký tài khoản bằng email này.\n"
        . "Bấm vào liên kết sau để kích hoạt (hiệu lực 24 giờ; quá hạn tài khoản sẽ bị xóa):\n$link\n"
        . 'Nếu bạn không đăng ký, hãy bỏ qua email này.');
}

// Gửi mật khẩu mới khi admin xử lý yêu cầu cấp lại.
function send_reset_email(array $user, string $password): void
{
    send_account_email($user['email'], '[Quản lý khách hàng (CRM)] Mật khẩu mới của bạn',
        "Xin chào {$user['name']},\nTheo yêu cầu của bạn, quản trị viên đã cấp lại mật khẩu.\n"
        . "Mật khẩu mới: $password\nHãy đăng nhập và đổi mật khẩu ngay tại màn hình Hồ sơ.\n"
        . 'Nếu bạn không yêu cầu, hãy liên hệ quản trị viên.');
}
