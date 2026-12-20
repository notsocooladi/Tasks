<?php
declare(strict_types=1);
const PAGES = ['home' => 'pages/home.php', 'about' => 'pages/about.php', 'faq' => 'pages/faq.php'];
$requested = basename((string)($_GET['page'] ?? 'home'));
$requested = pathinfo($requested, PATHINFO_FILENAME);
if (!array_key_exists($requested, PAGES)) { http_response_code(404); exit('nope'); }
require __DIR__ . '/' . PAGES[$requested];
