<?php

namespace App\core;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;
use App\models\User;

class Auth
{
    private static string $key;
    private static string $alg = 'HS256';
    private static User $user;

    public function __construct(User $user){
        self::$user = $user;
    }

    public static function init(){
        self::$key = $_ENV['JWT_KEY'];
    }

    public static function generateToken(array $user){
        $payload = [
            'sub' => $user['id'],
            'email' => $user['email'],
            'iat' => time(),
            'exp' => (time() + 3600)
        ];

        $token = JWT::encode($payload, self::$key, self::$alg);

        setcookie(
            'auth_token',
            $token,
            [
                'expires' => (time() + 3600),
                'path' => '/',
                'httponly' => 'true',
                'secure' => 'false',
                'samesite' => 'Lax'
            ]
        );

        return $token;
    }

    public static function isLogged():bool
    {
        $resultado = True;

        if(!isset($_COOKIE['auth_token'])){
            $resultado = False;
        }

        $id = self::user()->sub;

        if(!self::$user->getUser($id)){
            $resultado = False;
        }

        return $resultado;
    }

    public static function user(){
        if(!isset($_COOKIE['auth_token'])){
            return null;
        }

        try{
            return JWT::decode(
                $_COOKIE['auth_token'],
                new Key(self::$key, self::$alg)
            );
        }catch(Exception $e){
            return null;
        }
    }

    public static function logout(){
        setcookie('auth_token', '', (time() - 3600), '/');
    }
}