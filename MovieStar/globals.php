<?php

    session_start();

    // $BASE_URL = 'http://localhost/curso_php/' . $_SERVER['SERVER_NAME'] . dirname($_SERVER['REQUEST_URI'] . '?') . '/';

    
    
    
    // Detecta o protocolo (http ou https)
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';

    // Detecta o domínio (ex: localhost ou 127.0.0.1)
    $host = $_SERVER['HTTP_HOST'];

    // Caminho fixo até a raiz do projeto manualmente (melhor controle)
    $basePath = '/curso_php/MovieStar/';

    // Define constante global
    define('BASE_URL', $protocol . $host . $basePath);



    


