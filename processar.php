<?php
include 'config.php';

// AÇÃO DE INSERIR
if (isset($_POST['btn_salvar'])) {
    $nome  = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Segurança sempre!

    $stmt = $pdo->prepare("INSERT INTO cadastro_usuarios (NOME, EMAIL, SENHA) VALUES (:n, :e, :s)");//conta_tab
    $stmt->execute(['n' => $nome, 'e' => $email, 's' => $senha]);

    header("Location: index.php?sucesso=1");
    exit();
}


// AÇÃO DE EXCLUIR
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    $stmt = $pdo->prepare("DELETE FROM cadastro_usuarios WHERE ID = :id");//conta_db
    $stmt->execute(['id' => $id]);

    header("Location: index.php?excluido=1");
    exit();
}