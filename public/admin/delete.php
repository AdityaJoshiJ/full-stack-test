<?php
require_once '../../app/config/config.php';
require_once '../../app/config/Database.php';
require_once '../../app/controllers/SlideController.php';

$database = new Database();
$db = $database->connect();
$controller = new SlideController($db);

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$slide = $controller->getById($id);

if (!$slide) {
    header("Location: index.php");
    exit;
}

$result = $controller->delete($id);

if ($result) {
    $imagePath = "../../uploads/" . $slide['image'];
    if (!empty($slide['image']) && file_exists($imagePath)) {
        unlink($imagePath);
    }

    header("Location: index.php");
    exit;
}

echo "Failed to delete record";
