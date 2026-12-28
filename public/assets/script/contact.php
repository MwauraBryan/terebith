<?php

http_response_code(410);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode([
    'status' => 0,
    'msg' => 'This form endpoint has been retired. Reload the contact page to use the current form.',
]);