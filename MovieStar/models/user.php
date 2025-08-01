<?php

    // Classe que representa um usuário do sistema
    class User {

        public $id;         // ID do usuário
        public $name;       // Nome do usuário
        public $lastname;   // Sobrenome do usuário
        public $email;      // E-mail do usuário
        public $password;   // Senha do usuário
        public $image;      // Imagem de perfil do usuário
        public $bio;        // Biografia do usuário
        public $token;      // Token de autenticação do usuário
        

        public function getFullName($user) {
            return $user->name . ' ' . $user->lastname;
        }

        public function generateToken() {
            return bin2hex(random_bytes(50));
        }

        public function generatePassword($password) {
            return password_hash($password, PASSWORD_DEFAULT);
        }

        public function imageGenerateName() {
            return bin2hex(random_bytes(60));
        }
    }

    // Interface que define os métodos para manipulação de usuários no banco de dados
    interface UserDAOinterface {

        // Constrói um objeto User a partir de um array de dados
        public function buildUser($data);

        // Cria um novo usuário, podendo autenticar após a criação
        public function create(User $user, $authUser = false);

        // Atualiza os dados de um usuário existente
        public function update(User $user, $redirect = true);

        // Busca um usuário pelo token
        public function findByToken($token);

        // Verifica se o token é válido, podendo proteger rotas
        public function verifyToken($protected = false);

        // Define o token na sessão, podendo redirecionar após isso
        public function setTokenSession($token, $redirect = true);

        // Autentica um usuário pelo e-mail e senha
        public function authenticateUser($email, $password);

        // Busca um usuário pelo e-mail
        public function findByEmail($email);

        // Busca um usuário pelo ID
        public function findById($id);

        // Altera a senha de um usuário
        public function changePassword(User $user);

        public function destroyToken();

    }