<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../db.php';
require __DIR__ . '/../app/controllers/StudentController.php';

use Jenssegers\Blade\Blade;

$blade = new Blade(
    __DIR__ . '/../app/views',
    __DIR__ . '/../cache/views'
);

$controller = new StudentController($pdo, $blade);

$page = $_GET['page'] ?? 'index';

if ($page == 'create') {
    $controller->create();
} elseif ($page == 'store') {
    $controller->store();
} elseif ($page == 'edit') {
    $controller->edit($_GET['id']);
} elseif ($page == 'update') {
    $controller->update($_GET['id']);
} elseif ($page == 'delete') {
    $controller->delete($_GET['id']);
} else {
    $controller->index();
}