<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controllers/ContactController.php';
require_once __DIR__ . '/controllers/AuthController.php';

$database = new Database();
$db = $database->getConnection();

$action = $_GET['action'] ?? 'index';

$contactController = new ContactController($db);
$authController    = new AuthController($db);

switch ($action) {
    case 'login':
        $authController->login();
        break;
    case 'logout':
        $authController->logout();
        break;
    case 'create':
        $contactController->create();
        break;
    case 'edit':
        $contactController->edit();
        break;
    case 'delete':
        $contactController->delete();
        break;
    case 'index':
    default:
        $contactController->index();
        break;
}
