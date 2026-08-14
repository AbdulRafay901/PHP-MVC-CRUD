<?php

require_once __DIR__ . '/../core/Controller.php';

class ProductsControllers extends Controller {
    private $productModel;

    public function __construct() {
        $this->productModel = $this->model('Products');
    }

    // Display all products
    public function index() {
        // Fetch products from model

        $products = $this->productModel->read();


        $this->view('products/index', ['products' => $products]);
    }

    // Create product
    public function create($name, $email, $number) {
        $this->productModel->create($name, $email, $number);
        header("Location: /products");
        exit;
    }

    public function insertExample() {
    $this->productModel->create('Rafay', 'rafay@gmail.com', '12345');
    echo "Example product inserted successfully!";
}


}