<?php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../db.php';

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function require_guest(): void {
    if (!empty($_SESSION['user_id'])) {
        redirect('dashboard.php');
    }
}
