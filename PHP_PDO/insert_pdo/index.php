<?php

    $host = 'localhost';
    $db = 'curso_php';
    $user = 'root';
    $pass = '';

    $conn = new PDO("mysql:host=$host;dbname=$db", $user, $pass);

    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email) VALUES (:nome, :email)");

    $nome = 'João da Silva';
    $email = 'joao@example.com';

    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);

    $stmt->execute();