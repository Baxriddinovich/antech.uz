<?php
require __DIR__ . '/auth.php';
session_destroy();
header('Location: /shop/admin/login.php');
