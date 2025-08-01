<?php

    include_once 'templates/header.php';

?>


    <div id="main-container" class="container-fluid">
        <div class="col-md-12">
            <div class="row" id="auth-row">
                <div class="col-md-4" id="login-container">
                    <h2>Entrar</h2>
                    <form action="<?= $basePath ?>auth_process.php" method="post">
                        <input type="hidden" name="type" value="login">
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Digite seu email">
                        </div>
                        <div class="form-group">
                            <label for="password">Senha</label>
                            <input type="text" class="form-control" id="password" name="password" placeholder="Digite sua Senha">
                        </div>
                        <input type="submit" class="btn btn-warning" value="Entrar">
                    </form>
                </div>
                <div class="col-md-4" id="register-container">
                    <h2>Criar Conta</h2>
                    <form action="<?= $basePath ?>auth_process.php" method="post">
                        <input type="hidden" value="register" name="type">
                        <div class="form-group">
                            <label for="email">E-mail</label>
                            <input type="text" class="form-control" id="cadastro-email" name="email" placeholder="Digite seu email">
                        </div>
                        <div class="form-group">
                            <label for="nome">Nome</label>
                            <input type="text" class="form-control" id="nome" name="name" placeholder="Digite seu Nome">
                        </div>
                        <div class="form-group">
                            <label for="lastname">Sobrenome</label>
                            <input type="text" class="form-control" id="lastname" name="lastname" placeholder="Digite seu Sobrenome">
                        </div>
                        <div class="form-group">
                            <label for="password">Senha</label>
                            <input type="text" class="form-control" id="cadastro-password" name="password" placeholder="Digite sua Senha">
                        </div>
                        <div class="form-group">
                            <label for="confirmpassword">Confirmação de Senha</label>
                            <input type="text" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirme sua Senha">
                        </div>
                        <input type="submit" class="btn btn-warning" value="Registrar">
                    </form>
                </div>
            </div>
        </div>
    </div>


<?php

    include_once 'templates/footer.php';

?>