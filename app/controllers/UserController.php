<?php

class UserController extends Controller {

    public function __construct() {

    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Please enter your name';
            }
            if (empty($data['email'])) {
                $data['email_err'] = 'Please enter your email';
            }
            else {
                if ($this->userModel->findUserByEmail($data['email'])) {

                    $data['password_err'] = 'Email is already taken';
                }
            }

            if(empty($data['password'])){
                $data['password_err'] = 'Please enter password';
            } elseif(strlen($data['password']) < 6){
                $data['password_err'] = 'Password must be at least 6 characters';
            }

            if(empty($data['confirm_password'])){
                $data['confirm_password_err'] = 'Please confirm password';
            } else {
                if($data['password'] != $data['confirm_password']){
                    $data['confirm_password_err'] = 'Passwords do not match';
                }
            }

            if (empty($data['name_err'] && empty($data['email_err']) && empty($data['password_err']) && empty($data['confirm_password_err']))) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                // die('SUCCESS! User can be registered.');

                if ($this->userModel->register($data)) {
                    header('Location: ' . URLROOT . '/user/login');
                }
                else {
                    die ('Something went wrong');
                }
            }
            else {
                $this->view('register', $data);
            }

        }
    else {
        $data = [
            'name' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'name_err' => '',
            'email_err' => '',
            'password_err' => '',
            'confirm_password_err' => ''
        ];

        $this->view('register', $data);

        }
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => ''
            ];

            if(empty($data['email'])) $data['email_err'] = 'Please enter email';
            if(empty($data['password'])) $data['password_err'] = 'Please enter password';

            if ($this->userModel->findUserByEmail($data['email'])) {
                // User found
            }
            else {
                $data['email_err'] = 'No user found with that email';
            }

            if(empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if($loggedInUser) {
                    $this->createUserSession($loggedInUser);
                }
                else {
                    $data['password_err'] = 'Password incorrect';
                    $this->view('login', $data);
                }
            }
            else {
                $this->view('login', $data);
            }
        }
        else {
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => ''
            ];
            $this->view('login', $data);
        }
    }

    public function createUserSession($user) {
        Session::set('user_id', $user->id);
        Session::set('user_email', $user->email);
        Session::set('user_name', $user->name);
        header('Location:' . URLROOT . '/task/index');
    }

    public function logout() {
        Session::remove('user_id');
        Session::remove('user_email');
        Session::remove('user_name');
        Session::destroy();
        header('Location:' . URLROOT . '/user/login');
    }
}