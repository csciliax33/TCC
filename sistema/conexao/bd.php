<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$dbname = "clinflow_db";

$conn = mysqli_connect($servidor, $usuario, $senha, $dbname);

if (!$conn) {
    die("Falha na conexão com o banco de dados ClinFlow: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// Chave e IV para criptografia de dados pessoais sensíveis (LGPD - Lei nº 13.709/2018)
define('CHAVE_CRIPTO', 'ClinFlowLGPD2026ChaveSeguraAES256');
define('IV_CRIPTO', '1234567890123456');

function criptografarDado($dado) {
    if (empty($dado)) return '';
    return base64_encode(openssl_encrypt($dado, 'AES-256-CBC', CHAVE_CRIPTO, 0, IV_CRIPTO));
}

function descriptografarDado($dadoCriptografado) {
    if (empty($dadoCriptografado)) return '';
    $dec = openssl_decrypt(base64_decode($dadoCriptografado), 'AES-256-CBC', CHAVE_CRIPTO, 0, IV_CRIPTO);
    return $dec !== false ? $dec : $dadoCriptografado;
}

// Expiração automática de sessão após 10 minutos de inatividade
define('TEMPO_EXPIRACAO_SESSAO', 600);

function verificarSessao() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION['usuario'])) {
        header("Location: index.php");
        exit();
    }
    if (isset($_SESSION['ultimo_acesso']) && (time() - $_SESSION['ultimo_acesso']) > TEMPO_EXPIRACAO_SESSAO) {
        session_unset();
        session_destroy();
        header("Location: index.php?expirado=1");
        exit();
    }
    $_SESSION['ultimo_acesso'] = time();
}
?>
