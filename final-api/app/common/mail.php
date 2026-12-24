<?php

require_once __DIR__ . '/api.php';
require_once __DIR__ . '/../../config.php';

// Gửi email tài khoản bằng hàm mail của PHP.
function send_account_email(string $to, string $subject, string $body): void
{
    global $config;
    $from = $config['mail_from'];
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL)) {
        error_log('Email tài khoản: thiếu hoặc sai cấu hình người gửi.');
        throw new ApiException(503, 'Không gửi được email, vui lòng thử lại sau.');
    }
    $sent = @mail($to, mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n"), $body, [
        'From' => $from,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
    if (!$sent) {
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
