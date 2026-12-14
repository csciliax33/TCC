<?php
session_start();
require_once "../sistema/conexao/bd.php";

$email = mysqli_real_escape_string($conn, trim($_POST["usuario"] ?? ""));
$senha = $_POST["senha"] ?? "";

$resultado = mysqli_query($conn, "SELECT * FROM usuario WHERE email = '$email' AND perfil = 'cliente' LIMIT 1");

if ($resultado && mysqli_num_rows($resultado) > 0) {
    $cliente = mysqli_fetch_assoc($resultado);
    if (password_verify($senha, $cliente["senha"]) || $senha === $cliente["senha"]) {
        session_regenerate_id(true);
        $_SESSION["usuario_cliente"] = $cliente["nome"];
        $_SESSION["cliente_id"] = $cliente["id"];
        $_SESSION["perfil"] = "cliente";
        $_SESSION["ultimo_acesso"] = time();
        header("Location: painel.php");
        exit();
    }
}

header("Location: login.php?erro=" . urlencode("E-mail ou senha incorretos."));
exit();
