<?php
 
session_start();
 
// Autoload simples por convenção de pastas
spl_autoload_register(function (string $class): void {
    $dirs = [
        __DIR__ . '/../app/models/',
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/middleware/',
    ];
 
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});
 
require_once __DIR__ . '/database.php';