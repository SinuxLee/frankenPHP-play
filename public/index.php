<?php

// 开启用户中断不中止脚本执行（推荐用于 long-running workers）
ignore_user_abort(true);

// 预初始化你的应用（如使用框架可放在这里）
# $myApp = new \App\Kernel();
# $myApp->boot();

// 定义一个请求处理器
$handler = static function () {
    // 获取请求路径和参数
    $path   = $_SERVER['REQUEST_URI'] ?? '/';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    parse_str($_SERVER['QUERY_STRING'] ?? '', $query);

    header('Content-Type: application/json; charset=utf-8');

    if ($path === '/echo' && $method === 'GET') {
        $msg = $query['message'] ?? '';
        echo json_encode([
            'echo' => $msg,
            'time' => date('Y-m-d H:i:s'),
        ]);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }

    // 返回 true 表示继续监听下一个请求
    return true;
};

// 循环处理请求
while (true) {
    $keepRunning = \frankenphp_handle_request($handler);
    if (!$keepRunning) {
        break;
    }

     // 发送 HTTP 响应后执行某些操作
    # $myApp->terminate();

    // 调用垃圾回收器以减少在页面生成过程中触发垃圾回收器的几率
    # gc_collect_cycles();
}

# $myApp->shutdown();

