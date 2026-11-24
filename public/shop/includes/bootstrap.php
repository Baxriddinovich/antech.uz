<?php
ini_set('session.save_path', __DIR__ . '/../../../sessions');
session_name('antechshop_session');
session_set_cookie_params(['lifetime' => 2592000, 'httponly' => true, 'secure' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/db.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/csrf.php';
require __DIR__ . '/cart.php';
