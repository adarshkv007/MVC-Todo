<?php
    
class HomeController extends Controller {

    public function index() {

        $data = [
            'title' => 'Welcome to the Homepage!',
            'description' => 'You have successfully set up your Space here!'
        ];

        $this->view('home', $data);
    }
}