<?php
require_once __DIR__ . "/../sistema/conexao/bd.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    empty($_SESSION["cliente_id"]) ||
    ($_SESSION["perfil"] ?? "") !== "cliente"
) {
    header("Location: login.php");
    exit();
}

if (
    isset($_SESSION["ultimo_acesso"]) &&
    time() - $_SESSION["ultimo_acesso"] > TEMPO_EXPIRACAO_SESSAO
) {
    session_unset();
    session_destroy();
    header("Location: login.php?erro=" . urlencode("Sua sessão expirou. Entre novamente."));
    exit();
}

$clienteId = (int) $_SESSION["cliente_id"];
$resultadoCliente = mysqli_query(
    $conn,
    "SELECT id, nome, email FROM usuario WHERE id = $clienteId AND perfil = 'cliente' LIMIT 1",
);

if (!$resultadoCliente) {
    error_log("Erro ao consultar a conta do cliente: " . mysqli_error($conn));
    http_response_code(500);
    exit("Não foi possível carregar sua conta.");
}

$cliente = mysqli_fetch_assoc($resultadoCliente);
if (!$cliente) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$_SESSION["usuario_cliente"] = $cliente["nome"];
$_SESSION["ultimo_acesso"] = time();

function clienteGarantirTabelaRelacionamento($conn)
{
    $tabela = mysqli_query(
        $conn,
        "SELECT 1 FROM information_schema.TABLES
         WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'cliente_paciente'
         LIMIT 1",
    );

    if (!$tabela) {
        error_log("Erro ao verificar a tabela de vínculo do cliente: " . mysqli_error($conn));
        http_response_code(500);
        exit("Não foi possível preparar o perfil do cliente.");
    }

    if (mysqli_num_rows($tabela) > 0) {
        return;
    }

    $criada = mysqli_query(
        $conn,
        "CREATE TABLE IF NOT EXISTS cliente_paciente (
            cliente_id INT NOT NULL PRIMARY KEY,
            paciente_id INT NOT NULL UNIQUE,
            criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_cliente_paciente_usuario
                FOREIGN KEY (cliente_id) REFERENCES usuario(id) ON DELETE CASCADE,
            CONSTRAINT fk_cliente_paciente_paciente
                FOREIGN KEY (paciente_id) REFERENCES paciente(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
    );

    if (!$criada) {
        error_log("Erro ao criar a tabela de vínculo do cliente: " . mysqli_error($conn));
        http_response_code(500);
        exit("Não foi possível preparar o perfil do cliente.");
    }
}

clienteGarantirTabelaRelacionamento($conn);

if (empty($_SESSION["cliente_csrf"])) {
    $_SESSION["cliente_csrf"] = bin2hex(random_bytes(32));
}

function clienteValidarCsrf()
{
    return isset($_POST["csrf_token"], $_SESSION["cliente_csrf"]) &&
        is_string($_POST["csrf_token"]) &&
        hash_equals($_SESSION["cliente_csrf"], $_POST["csrf_token"]);
}

function clienteBuscarPaciente($conn, $clienteId)
{
    $resultado = mysqli_query(
        $conn,
        "SELECT p.* FROM cliente_paciente cp
         INNER JOIN paciente p ON p.id = cp.paciente_id
         WHERE cp.cliente_id = $clienteId
         LIMIT 1",
    );

    if (!$resultado) {
        error_log("Erro ao consultar o perfil do paciente: " . mysqli_error($conn));
        http_response_code(500);
        exit("Não foi possível carregar seu perfil. Verifique se o banco de dados está atualizado.");
    }

    return mysqli_fetch_assoc($resultado) ?: null;
}

$paciente = clienteBuscarPaciente($conn, $clienteId);
