<?php

http_response_code(410);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode([
    'status' => 0,
    'msg' => 'Newsletter sign-ups are not available yet.',
]);
