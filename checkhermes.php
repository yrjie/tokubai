<?php

// 只允许 GET 请求
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// 可选：简单的安全校验（建议加一个token）
// $token = $_GET['token'] ?? '';
// $secret = 'your_secret_key';

// if ($token !== $secret) {
//     http_response_code(403);
//     exit('Forbidden');
// }

// 要执行的 shell 脚本路径（必须写绝对路径）
$script = '/home/users/1/parallel.jp-nihonmap/web/tokubai/utils/monitor1.sh';

// 执行脚本
$output = [];
$return_var = 0;

exec($script . ' 2>&1', $output, $return_var);

// 返回结果
echo "Return Code: " . $return_var . "\n";
echo "Output:\n";
echo implode("\n", $output);
