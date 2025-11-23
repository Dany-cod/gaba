<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

/**
 * DEBUG: registrar peticiones entrantes para diagnosticar MethodNotAllowed
 * - Registra method y path en storage/logs/request-methods.log
 * - Esta línea es temporal: elimina después de depurar
 */
$req = Request::capture();
try {
    $logFile = __DIR__.'/../storage/logs/request-methods.log';
    $line = date('Y-m-d H:i:s') . ' ' . $req->getMethod() . ' ' . $req->getPathInfo() . "\n";
    file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
} catch (\Throwable $e) {
    // no romper la app si falla el logging
}

try {
    $app->handleRequest($req);
} catch (MethodNotAllowedHttpException $e) {
    // Log allowed methods and path for debugging
    try {
        $logFile = __DIR__.'/../storage/logs/request-methods.log';
        $allowHeader = $e->getHeaders()['Allow'] ?? null;
        $allowed = is_array($allowHeader) ? implode(',', $allowHeader) : (string) $allowHeader;
        $line = date('Y-m-d H:i:s') . ' MethodNotAllowed: ' . $req->getMethod() . ' ' . $req->getPathInfo() . ' Allowed: ' . $allowed . "\n";
        file_put_contents($logFile, $line, FILE_APPEND | LOCK_EX);
    } catch (\Throwable $ex) {
        // ignore logging errors
    }

    throw $e;
}
