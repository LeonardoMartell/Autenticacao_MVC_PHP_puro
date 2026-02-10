<?php

namespace App\controllers;

use App\models\User;
use App\core\Controller;
use App\core\Auth;
class UserController extends Controller
{
    private User $user;
    private Auth $auth;

    public function __construct(User $user, Auth $auth){
        $this->user = $user;
        $this->auth = $auth;
    }

    public function login(){
        if(!empty($_SESSION['flash_error'])){
            $viewData = ['Error' => $_SESSION['flash_error']];
            unset($_SESSION['flash_error']);
        }else{
            $viewData = ['Error' => ''];
        }
        $this->template('user/login', $viewData);
    }

    public function criar(){
        if(!empty($_SESSION['flash_error'])){
            $viewData = ['Error' => $_SESSION['flash_error']];
            unset($_SESSION['flash_error']);
        }else{
            $viewData = ['Error' => ''];
        }

        $this->template('user/criar', $viewData);
    }

    public function home(){
        if(!$this->auth::isLogged()){
            $this->redirectWithMessage('flash_error', 'Usuário inválido/não logado', 'user/login');
        }

        $userId = $this->auth::user()->sub;

        $viewData = $this->user->getUser($userId);

        $this->template('user/home', $viewData);
    }

    public function edit($id){
        if(!$this->auth::isLogged()){
            $this->redirectWithMessage('flash_error', 'Usuário inválido/não logado', 'user/login');
        }
        if(!$this->user->getUser($id)){
            $this->redirectWithMessage('flash_error', 'Usuário inválido', 'user/users');
        }

        $viewData = $this->user->getUser($id);
        $this->template('user/editar', $viewData);
    }

    public function users(){
        if(!$this->auth::isLogged()){
            $this->redirectWithMessage('flash_error', 'Usuário inválido/não logado', 'user/login');
        }
        $viewData = $this->user->getUsers();
        $this->template('user/users', $viewData);
    }
}