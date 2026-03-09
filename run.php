<?php
require_once __DIR__ . '/vendor/autoload.php';

$port = getenv('PORT') ?: 5000;
$server = new OpenSwoole\HTTP\Server("127.0.0.1", $port);

$server->on("start", function (OpenSwoole\Http\Server $server) use ($port) {
    echo "OpenSwoole http server is started at http://127.0.0.1:{$port}\n";
});

$server->on("request", function (OpenSwoole\Http\Request $request, OpenSwoole\Http\Response $response) {
    $response->header("Content-Type", "text/plain");
    $response->end("Hello World\n");
});

$server->start();
