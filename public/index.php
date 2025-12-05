<?php
require_once(__DIR__ . '/../controllers/TodoController.php');

$controller = new TodoController();

$action = $_GET['action'] ?? null;

switch ($action) {
    case 'update-status':
        $controller->updateStatus();
        break;
    case 'delete':
        $controller->delete();
        break;
    case 'update-order':
        $controller->updateOrder();
        break;
    default:
        $controller->index();
}