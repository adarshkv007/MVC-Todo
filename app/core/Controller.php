<?php

class Controller {

    public function model($model) {

        $modelPath = '../app/models/' . $model . '.php';

        if(file_exists($modelPath)) {

            require_once $modelPath;

            return new $model();
        }
    }
    public function view($view, $data = []) {

        $viewPath = '../app/views/' . $view . '.php';

        if(file_exists($viewPath)) {

            extract($data);

            require_once $viewPath;
        }
        else {
            
            die('View does not exist: ' . $viewPath);
        }
    }
}