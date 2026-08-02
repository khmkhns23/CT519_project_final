<?php
// รับค่า URI ปัจจุบัน
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($request_uri, '/');
if ($path === '') {
    $path = '/';
}

// ระบบ Routing อย่างง่าย
switch ($path) {
    case '/':
        require 'home.php';
        break;
    case '/about':
        require 'about.php';
        break;
    case '/myresearch':
        require 'myresearch.php';
        break;
    default:
        http_response_code(404);
        echo "<h1>404 Not Found</h1><p>ไม่พบหน้าที่คุณต้องการ</p>";
        break;
}
?>