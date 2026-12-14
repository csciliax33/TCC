<?php
session_start();
include_once "bd.php";

$usuario = mysqli_real_escape_string($conn, trim($_POST["usuario"] ?? ""));
$senha = $_POST["senha"] ?? "";
$tipoAcesso = $_POST["tipo_acesso"] ?? "administrador";

// Usuário administrador padrão do projeto
if (
    $tipoAcesso === "administrador" &&
    ($usuario === "admin" || $usuario === "admin@clinflow.com.br") &&
    $senha === "0307"
) {
    $_SESSION["usuario"] = "Administrador ClinFlow";
    $_SESSION["perfil"] = "gestor";
    $_SESSION["ultimo_acesso"] = time();
    header("Location: ../inicio.php");
    exit();
}

$sql = "SELECT * FROM usuario WHERE email = '$usuario' LIMIT 1";
$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    if (password_verify($senha, $row["senha"]) || $senha === $row["senha"]) {
        $perfil = $row["perfil"] ?? "recepcao";
        $acessoPermitido =
            ($tipoAcesso === "administrador" && $perfil === "gestor") ||
            ($tipoAcesso === "cliente" && $perfil === "cliente");

        if (!$acessoPermitido) {
            header("Location: ../index.php?erro=1");
            exit();
        }

        $_SESSION["usuario"] = $row["nome"] ?? $row["email"];
        $_SESSION["perfil"] = $perfil;
        $_SESSION["ultimo_acesso"] = time();
        header("Location: ../inicio.php");
        exit();
    }
}

header("Location: ../index.php?erro=1");
exit();
?>
