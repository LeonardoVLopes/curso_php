<?php

    include_once "globals.php";
    include_once "models/user.php";
    include_once "models/message.php";
    include_once "db.php";
    include_once "dao/UserDAO.php";

    $message = new Message($basePath);

    $useDao = new UserDAO($conn, $basePath);

    // resgata o tipo do formulario
    $type = filter_input(INPUT_POST, "type");

    // verificação do tipo de formulario
    if($type ==="register") {   
        $name = filter_input(INPUT_POST, "name");
        $lastname = filter_input(INPUT_POST, "lastname");
        $email = filter_input(INPUT_POST, "email");
        $password = filter_input(INPUT_POST, "password");
        $confirmpassword = filter_input(INPUT_POST, "confirmpassword");

        // verificação de dados minimos
        if($name && $lastname && $email && $password) {

            if($password === $confirmpassword) {
                // verificar se o email já está cadastrado no sistema
                if($useDao->findByEmail($email) === false) {

                    $user = new User();

                    // criação de token e senha
                    $userToken = $user->generateToken();
                    $finalPassword = $user->generatePassword($password);

                    $user->name = $name;
                    $user->lastname = $lastname;
                    $user->email = $email;
                    $user->password = $finalPassword;
                    $user->token = $userToken;

                    $auth = true;

                    $useDao->create($user, $auth);

                } else {

                    // enviar uma msg de erro, usuario já existe
                    $message->setMessage("Usuário já cadastrado, tente outro email.", "error", "back");
                }
            } else {

                // enviar uma msg de erro, de senhas não batem
                $message->setMessage("As senhas não são iguais.", "error", "back");
            }
        } else {

            // enviar uma msg de erro, de dados faltantes
            $message->setMessage("Por favor, preencha todos os campos.", "error", "back");
        }
    } else if($type == "login") {
          
        $email = filter_input(INPUT_POST, "email");
        $password = filter_input(INPUT_POST, "password");

        // tenta autnticar usuario
        if($useDao->authenticateUser($email, $password)) {

            $message->setMessage("Seja bem-vindo!", "success", "editprofile.php");

        // redireciona o usuario, caso não conseguir autenticar
        } else {
            $message->setMessage("Usuário e/ou senha incorretos.", "error", "back");
        }

    } else {
         $message->setMessage("Informações inválidas!", "error", "index.php");
    }
    