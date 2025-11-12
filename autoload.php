<?php
spl_autoload_register(function ($class_namespace) {
    $class_namespace = str_replace('\\', '/', $class_namespace);
    require_once $class_namespace . '.php';
});