<?php
require_once './autoload.php';

$controller = new Controllers\MemberController();

$controller->postPermission();