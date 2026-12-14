<?php
session_start();
require_once "../sistema/conexao/bd.php";

$nome = trim($_POST["nome"] ?? "");
$email = mysqli_real_escape_string($conn, trim($_POST["email"] ?? ""));
$senha = $_POST["senha"] ?? "";

if ($nome === "" || $email === "" || strlen($senha) < 6) {
    header("Location: login.php?erro=" . urlencode("Preencha todos os campos corretamente."));
    exit();
}

mysqli_query($conn, "ALTER TABLE usuario MODIFY perfil ENUM('recepcao', 'profissional', 'gestor', 'cliente') DEFAULT 'recepcao'");

$consulta = mysqli_query($conn, "SELECT id FROM usuario WHERE email = '$email' LIMIT 1");
if ($consulta && mysqli_num_rows($consulta) > 0) {
    header("Location: login.php?erro=" . urlencode("Este e-mail já possui um cadastro."));
    exit();
}

$nomeBanco = mysqli_real_escape_string($conn, $nome);
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);
$senhaBanco = mysqli_real_escape_string($conn, $senhaHash);

if (!mysqli_query($conn, "INSERT INTO usuario (nome, email, senha, perfil) VALUES ('$nomeBanco', '$email', '$senhaBanco', 'cliente')")) {
    header("Location: login.php?erro=" . urlencode("Não foi possível criar o cadastro."));
    exit();
}

header("Location: login.php?sucesso=" . urlencode("Cadastro criado com sucesso. Agora faça login."));
exit();
