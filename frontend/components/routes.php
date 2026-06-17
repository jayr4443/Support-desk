<?php
function minify_output($buffer)
{
    return preg_replace(['/\n\s*/', '/>\s+</'], ['', '><'], $buffer);
}

ob_start('minify_output');

$page = $_GET['page'] ?? 'dashboard';
$routes = [
    'announcement.view' => 'frontend/pages/announcement.php',
    'dashboard.view' => 'frontend/pages/dashboard.php',
    'tickets.view'   => 'frontend/pages/tickets.php',
    'knowledge_base.view'     => 'frontend/pages/knowledge_base.php',
    'history.view'  => 'frontend/pages/history.php',
    'downloadables.view' => 'frontend/pages/downloadables.php',
    'sla'       => 'frontend/pages/sla.php',
];

if (array_key_exists($page, $routes)) {
    require $routes[$page];
} else {
    require 'frontend/pages/404.php';
}



ob_end_flush();
