<?php
class Controller {
    // Load model
    public function model($model) {
        require_once "../app/models/" . $model . ".php";
        return new $model((new Database())->getConnection());
    }

    // Load view
    public function view($view, $data = []) {   
        extract($data);
        require_once "../app/views/" . $view . ".php";
    } 
}
