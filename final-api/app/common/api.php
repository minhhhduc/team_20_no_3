<?php

class ApiException extends RuntimeException
{
    public int $status;
    public array $errors;

    // Tạo lỗi API kèm mã trạng thái và lỗi theo trường.
    public function __construct(int $status, string $message, array $errors = [])
    {
        parent::__construct($message);
        $this->status = $status;
        $this->errors = $errors;
    }
}

// Thiết lập xử lý lỗi, múi giờ và CORS cho API.
function api_init(array $allowedOrigins): void
{
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('zend.exception_ignore_args', '1');
    error_reporting(E_ALL);
    date_default_timezone_set('Asia/Ho_Chi_Minh');

    // Chuyển ngoại lệ thành phản hồi lỗi API.
    set_exception_handler(function (Throwable $exception): void {
        if ($exception instanceof ApiException) {
            $data = isset($_SESSION['csrf_token']) ? ['csrf_token' => $_SESSION['csrf_token']] : null;
            json_response(false, $exception->getMessage(), $data, $exception->status, $exception->errors);
        }
        error_log((string) $exception);
        json_response(false, 'Không thực hiện được yêu cầu. Vui lòng thử lại sau.', null, 500);
    });

    handle_cors($allowedOrigins);
}

// Trả phản hồi JSON và kết thúc request.
function json_response($success, $message, $data = null, $status = 200, $errors = [])
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    echo json_encode([
        'success' => $success,
        'code' => $status,
        'message' => $message,
        'data' => $data,
        'errors' => (object) $errors,
    ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

// Kiểm tra nguồn gọi API và trả các header CORS.
function handle_cors(array $allowedOrigins): void
{
    header('Vary: Origin');
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if ($origin !== '') {
        if (!in_array($origin, $allowedOrigins, true)) {
            throw new ApiException(403, 'This origin is not allowed.');
        }
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Access-Control-Allow-Credentials: true');
    }

    header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
        http_response_code(204);
        exit;
    }
}

// Kiểm tra phương thức HTTP được phép.
function require_method(array $allowed): string
{
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (!in_array($method, $allowed, true)) {
        header('Allow: ' . implode(', ', $allowed));
        throw new ApiException(405, 'HTTP method not supported.');
    }
    return $method;
}

// Đọc và kiểm tra nội dung JSON từ request.
function read_json_body(): array
{
    $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
    if ($contentType !== 'application/json') {
        throw new ApiException(415, 'Send the request with Content-Type: application/json.');
    }

    // Giới hạn nội dung JSON tối đa 1MB.
    $raw = file_get_contents('php://input', false, null, 0, 1048577);
    if ($raw === false || strlen($raw) > 1048576) {
        throw new ApiException(413, 'The request body exceeds 1 MB.');
    }
    try {
        $body = json_decode($raw, false, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        throw new ApiException(400, 'Invalid JSON content.');
    }
    if (!$body instanceof stdClass) {
        throw new ApiException(400, 'The JSON body must be an object.');
    }
    return get_object_vars($body);
}
