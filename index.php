<?php
require_once 'config/database.php';
require_once 'models/Karyawan.php';
require_once 'controllers/KaryawanController.php';

$controller = new KaryawanController();
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch($action) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->deleteData();
        break;
    default:
        $controller->index();
        break;
}
?>