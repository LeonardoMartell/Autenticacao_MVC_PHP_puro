<?php
namespace App\models;
use App\core\Model;
use App\core\Auth;

class User extends Model
{
    public function createUser($nome, $email, $senha){
        $params = [
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $senha
        ];

        $resultado = $this->db->execute('INSERT INTO login (nome, email, senha) VALUES (:nome, :email, :senha)', $params);
        return $resultado;
    }

    public function getUsers(){
        return $this->db->fetchAll('SELECT * FROM login');
    }

    public function getUser($id){
        $params = [':id' => $id];
        $resultado = $this->db->fetch('SELECT * FROM login WHERE id = :id', $params);
        return $resultado;
    }

    public function getUserByEmail($email){
        $params = [':email' => $email];
        $resultado = $this->db->fetch('SELECT * FROM login WHERE email = :email', $params);
        return $resultado;
    }

    public function updUser($id, $nome, $email, $senha){
        $params = [
            ':id' => $id,
            ':nome' => $nome,
            ':email' => $email,
            ':senha' => $senha
        ];

        $resultado = $this->db->execute('UPDATE login SET nome = :nome, email = :email, senha = :senha WHERE id = :id', $params);
        return $resultado;
    }

    public function delUser($id){
        $params = [':id' => $id];
        $resultado = $this->db->execute('DELETE FROM login WHERE id = :id', $params);
        return $resultado;
    }
}