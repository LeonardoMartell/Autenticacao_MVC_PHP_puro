<?php

namespace App\controllers;

use App\core\Controller;
use App\core\Validator;
use App\models\User;
use App\core\Auth;

class AuthController extends Controller
{
    private Validator $validator;
    private User $user;

    public function __construct(Validator $validator, User $user){
        $this->validator = $validator;
        $this->user = $user;
    }

    public function create(){
        $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['senha'] ?? null;

        if(!$nome||!$email||!$senha){
            $this->redirectWithMessage('flash_error', 'Preencha todos os dados', 'user/criar');
        }

        $errors = $this->validator->validate($nome, $email, $senha);
        if(!empty($errors)){
            $this->redirectWithMessage('flash_error', $errors, 'user/criar');
        }

        if($this->user->getUserByEmail($email)){
            $this->redirectWithMessage('flash_error', 'email já cadastrado', 'user/criar');
        }

        $this->validateCsrf();
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $this->user->createUser($nome, $email, $hash);

        $logged = $this->user->getUserByEmail($email);
        Auth::generateToken([
            'id' => $logged['id'],
            'email' => $logged['email']
        ]);

        $this->validateCsrf();
        $this->redirect('user/home');
    }

    public function login(){
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['password'] ?? '';

        if($this->validator->validateEmail($email) === false){
            $this->redirectWithMessage('flash_error', 'Email inválido', 'user/login');
        }

        if(!$this->user->getUserByEmail($email)){
            $this->redirectWithMessage('flash_error', 'Email incorreto', 'user/login');
        }

        $logged = $this->user->getUserByEmail($email);

        if(!$this->validator->validatePass($senha, $logged['senha'])){
            $this->redirectWithMessage('flash_error', 'Senha incorreta', 'user/login');
        }

        Auth::generateToken([
            'id' => $logged['id'],
            'email' => $logged['email']
        ]);

        $this->validateCsrf();
        $this->redirect('user/home');
    }

    public function edit($id){
        $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $senha = $_POST['senha'] ?? '';

        if(!$nome||!$email){
            $this->redirectWithMessage('flash_error', 'Os campos nome e email são obrigatórios', "user/criar");
        }

        if(empty($_POST['senha'])){
            $senha = $hash = $this->user->getUser($id)['senha'];
        }else{
            $hash = password_hash($senha, PASSWORD_DEFAULT);
        }

        $errors = $this->validator->validate($nome, $email, $senha);
        if(!empty($errors)){
            $this->redirectWithMessage('flash_error', $errors, "user/criar");
        }

        $this->validateCsrf();
        $this->user->updUser($id, $nome, $email, $hash);
        $this->redirect('user/users');

    }

    public function delete($id){
        if(!$this->user->getUser($id)){
            $this->redirectWithMessage('flash_error', 'Usuário inexistente', 'user/users');
        }

        $this->validateCsrf();
        $this->user->delUser($id);
        $this->redirect('user/users');
    }

    public function logout(){
        if(!empty($_COOKIE['auth_token'])){
            Auth::logout();
            $this->redirect('user/login');
        }else{
            die('Sem usuário logado');
        }
    }
}