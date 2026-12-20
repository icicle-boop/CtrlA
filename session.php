<?php
$lifetime = 60 * 60 * 24 * 2; //ito ay for 2 days only

ini_set('session.gc_maxlifetime', $lifetime);

session_set_cookie_params([
    'lifetime' => $lifetime,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();