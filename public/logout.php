<?php
require_once __DIR__ . '/../includes/bootstrap.php';

// POST-only: prevents accidental logout via GET (e.g. prefetch, link crawlers)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('');
}

Auth::logout();
redirect('');
