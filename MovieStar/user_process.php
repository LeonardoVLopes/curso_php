<?php

    include_once "globals.php";
    include_once "models/user.php";
    include_once "models/message.php";
    include_once "db.php";
    include_once "dao/UserDAO.php";

    $message = new Message($basePath);

    $useDao = new UserDAO($conn, $basePath);

    // resgata o tipo do formulario
    $type = filter_input(INPUT_POST, 'type');

    // atualizar usuário
    if($type === 'update') {

        // resgata dados do usuário
        $userData = $useDao->verifyToken();

        // receber dados do post
        $name = filter_input(INPUT_POST, 'name');
        $lastname = filter_input(INPUT_POST, 'lastname');
        $email = filter_input(INPUT_POST, 'email');
        $bio = filter_input(INPUT_POST, 'bio');

        // criar novo objeto de usuário
        $user = new User();

        // preencher os dados do usuário
        $userData->name = $name;
        $userData->lastname = $lastname;
        $userData->email = $email;
        $userData->bio = $bio;

        // upload da imagem
        if(isset($_FILES['image']) && !empty($_FILES['image']['tmp_name'])) {
            
            $image = $_FILES['image'];
            $imageTypes = ['image/jpg', 'image/jpeg', 'image/png'];
            $jpgArray = ['image/jpg', 'image/jpeg'];

            // checagem de tipo de imagem
            if(in_array($image['type'], $imageTypes)) {

                // checar se é jpg
                if(in_array($image, $jpgArray)) {

                    $imageFile = imagecreatefromjpeg($image['tmp_name']);

                } else {
                    $imageFile = imagecreatefrompng($image['tmp_name']);
                }

                $imageName = $user->imageGenerateName();

                imagejpeg($imageFile, './img/users/' . $imageName, 100);

                $userData->image = $imageName;

            } else {

                $message->setMessage('tipo invalido de imagem, insira png ou jpg!', 'error', 'back');
            }
        }

        $useDao->update($userData);

    // atualizar senha do usuário
    } else if($type === 'changepassword') {

        // receber dados do post
        $password = filter_input(INPUT_POST, 'password');
        $confirmpassword = filter_input(INPUT_POST, 'confirmpassword');
        $id = filter_input(INPUT_POST, 'id');


    } else {
        $message->setMessage('informações inválidas!', 'error', "index.php");
    }
