<?php


require_once __DIR__. "/../config/config.php";
require_once __DIR__. "/../app/core/Database.php";
require_once __DIR__. "/../app/controllers/ProductsControllers.php";

$controller = new ProductsControllers();

// Example data insert route
if ($_SERVER['REQUEST_URI'] == '/products') {
    $controller->insertExample();  // call example insert
}

// Products list route
elseif ($_SERVER['REQUEST_URI'] == '/products') {
    $controller->index();
}

// Optional: default
else {
    $controller->index();
}


?>