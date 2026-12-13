<?php
include_once "bd.php";
verificarSessao();

$nome = mysqli_real_escape_string($conn, trim($_POST["nome"] ?? ""));
$cpf = trim($_POST["cpf"] ?? "");
$telefone = mysqli_real_escape_string($conn, trim($_POST["telefone"] ?? ""));
$email = mysqli_real_escape_string($conn, trim($_POST["email"] ?? ""));
$prioridade = mysqli_real_escape_string(
    $conn,
    $_POST["prioridade_legal"] ?? "normal",
);
$historico_medico = trim($_POST["historico_medico"] ?? "");

$cpfCripto = mysqli_real_escape_string($conn, criptografarDado($cpf));
$histCripto = mysqli_real_escape_string(
    $conn,
    criptografarDado($historico_medico),
);

$sql = "INSERT INTO paciente (nome, cpf, telefone, email, prioridade_legal, historico_medico) 
        VALUES ('$nome', '$cpfCripto', '$telefone', '$email', '$prioridade', '$histCripto')";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: ../paciente.php?sucesso=1");
    exit();
} else {
    echo "Erro ao cadastrar paciente: " . mysqli_error($conn);
}
?>
