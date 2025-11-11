<?php
// 직접 접근 차단
if (basename($_SERVER['PHP_SELF']) === basename(__FILE__)) {
    http_response_code(403);
    exit('Access denied.');
}

$DB_HOST = "localhost";
$DB_NAME = "pluto_universe";
$DB_USER = "root";
$DB_PASS = "1234";  // 실제 비밀번호로 변경
?>