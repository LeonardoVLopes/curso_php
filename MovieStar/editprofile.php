<?php


include_once 'templates/header.php';

include_once "models/user.php";
include_once "dao/UserDAO.php";

$user = new User();
$userDao = new UserDAO($conn, $basePath);

$userData = $userDao->verifyToken(true);

$fullName = $user->getFullName($userData);

if($userData->image == "") {
    $userData->image = "user.png";
}

?>


    <div id="main-container" class="container-fluid edit-profile-page">
        <div class="col-md-12">
            <form action="<?= $basePath ?>user_process.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="type" value="update">
                <div class="row">
                    <div class="col-md-4">
                        <h1><?= $fullName ?></h1>
                        <p class="page-description">altere seus dados no formulário abaixo</p>
                        <div class="form-group">
                            <label for="name">Nome:</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= $userData->name ?>" placeholder="Digite seu nome">
                        </div>
                        <div class="form-group">
                            <label for="lastname">Sobrenome:</label>
                            <input type="text" class="form-control" id="lastname" name="lastname" value="<?= $userData->lastname ?>" placeholder="Digite seu sobrenome">
                        </div>
                        <div class="form-group">
                            <label for="email">E-mail:</label>
                            <input type="text" readonly class="form-control disabled" id="email" name="email" value="<?= $userData->email ?>" placeholder="Digite seu email">
                        </div>
                        <input type="submit" class="btn btn-outline-warning" value="Alterar">
                    </div>
                    <div class="col-md-4">
                        <div id="profile-image-container" style="background-image: url('<?= $basePath ?>img/users/<?= $userData->image ?>');"></div>
                        <div class="form-group">
                            <label for="image">Foto:</label>
                            <input type="file" class="form-control-file" id="image" name="image">
                        </div>
                        <div class="form-group">
                            <label for="bio">Sobre você</label>
                            <textarea class="form-control" type="bio" id="bio" rows="5" placeholder="Conte um pouco quem você é"><?= $userData->bio ?></textarea>
                        </div>
                    </div>
                </div>

            </form>
            <div class="row" id="change-password-container">
                <h2>Alterar senha</h2>
                <p class="page-description">Digite a nova senha e confirme, para alterar sua senha:</p>
                <form action="<?= $basePath ?>user_process.php" method="post">
                    <input type="hidden" name="type" value="changepassword">
                    <input type="hidden" name="id" value="<?= $userData->id ?>">
                    <div class="form-group">
                        <label for="password">senha:</label>
                        <input type="password" class="form-control" id="password-edit" name="password" placeholder="Digite sua nova senha">
                    </div>
                    <div class="form-group">
                        <label for="confirmpassword">Confirmar senha:</label>
                        <input type="password" class="form-control" id="confirmpassword-edit" name="confirmpassword" placeholder="Confirme sua nova senha">
                    </div>
                    <input type="submit" class="btn btn-outline-warning" id="confirmpassword" value="Alterar senha">
                </form>
                
            </div>
        </div>
    </div>


<?php

    include_once 'templates/footer.php';

?>