<?php
require_once __DIR__ . "/cliente.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!clienteValidarCsrf()) {
        header("Location: paciente.php?erro=solicitacao");
        exit();
    }

    $nomeInput = $_POST["nome"] ?? "";
    $cpfInput = $_POST["cpf"] ?? "";
    $telefoneInput = $_POST["telefone"] ?? "";
    $prioridadeInput = $_POST["prioridade_legal"] ?? "";
    $historicoInput = $_POST["historico_medico"] ?? "";
    $nome = is_string($nomeInput) ? trim($nomeInput) : "";
    $cpf = is_string($cpfInput) ? preg_replace("/\D/", "", $cpfInput) : "";
    $telefone = is_string($telefoneInput) ? trim($telefoneInput) : "";
    $prioridade = is_string($prioridadeInput) ? $prioridadeInput : "";
    $historico = is_string($historicoInput) ? trim($historicoInput) : "";
    $prioridadesPermitidas = ["normal", "idoso", "gestante", "pcd", "lactante"];

    if (
        $nome === "" ||
        !preg_match("/\A.{1,120}\z/us", $nome) ||
        strlen($cpf) !== 11 ||
        $telefone === "" ||
        strlen($telefone) > 30 ||
        !preg_match("/\A.{0,5000}\z/us", $historico) ||
        !in_array($prioridade, $prioridadesPermitidas, true)
    ) {
        header("Location: paciente.php?erro=validacao");
        exit();
    }

    $nomeSql = mysqli_real_escape_string($conn, $nome);
    $emailSql = mysqli_real_escape_string($conn, $cliente["email"]);
    $telefoneSql = mysqli_real_escape_string($conn, $telefone);
    $cpfSql = mysqli_real_escape_string($conn, criptografarDado($cpf));
    $prioridadeSql = mysqli_real_escape_string($conn, $prioridade);
    $historicoSql = mysqli_real_escape_string($conn, criptografarDado($historico));

    if (!mysqli_begin_transaction($conn)) {
        error_log("Não foi possível iniciar a transação do perfil: " . mysqli_error($conn));
        http_response_code(500);
        exit("Não foi possível salvar seus dados.");
    }

    $vincularPaciente = true;
    if ($paciente) {
        $pacienteId = (int) $paciente["id"];
        $salvarPaciente = mysqli_query(
            $conn,
            "UPDATE paciente SET nome = '$nomeSql', cpf = '$cpfSql', telefone = '$telefoneSql',
                prioridade_legal = '$prioridadeSql', historico_medico = '$historicoSql'
             WHERE id = $pacienteId",
        );
    } else {
        $salvarPaciente = mysqli_query(
            $conn,
            "INSERT INTO paciente (nome, cpf, telefone, email, prioridade_legal, historico_medico)
             VALUES ('$nomeSql', '$cpfSql', '$telefoneSql', '$emailSql', '$prioridadeSql', '$historicoSql')",
        );
        if ($salvarPaciente) {
            $novoPacienteId = mysqli_insert_id($conn);
            $vincularPaciente = mysqli_query(
                $conn,
                "INSERT INTO cliente_paciente (cliente_id, paciente_id)
                 VALUES ($clienteId, $novoPacienteId)",
            );
        }
    }

    $atualizarConta = mysqli_query(
        $conn,
        "UPDATE usuario SET nome = '$nomeSql' WHERE id = $clienteId AND perfil = 'cliente'",
    );

    if (!$salvarPaciente || !$vincularPaciente || !$atualizarConta) {
        $erroBanco = mysqli_error($conn);
        mysqli_rollback($conn);
        error_log("Erro ao salvar o perfil do cliente: " . $erroBanco);
        header("Location: paciente.php?erro=salvar");
        exit();
    }

    if (!mysqli_commit($conn)) {
        error_log("Não foi possível concluir a transação do perfil: " . mysqli_error($conn));
        mysqli_rollback($conn);
        http_response_code(500);
        exit("Não foi possível salvar seus dados.");
    }

    $_SESSION["usuario_cliente"] = $nome;
    header("Location: paciente.php?sucesso=1");
    exit();
}

$erro = $_GET["erro"] ?? "";
$nomeForm = $paciente["nome"] ?? $cliente["nome"];
$cpfForm = $paciente ? descriptografarDado($paciente["cpf"]) : "";
$telefoneForm = $paciente["telefone"] ?? "";
$prioridadeForm = $paciente["prioridade_legal"] ?? "normal";
$historicoForm = $paciente ? descriptografarDado($paciente["historico_medico"]) : "";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu cadastro - ClinFlow</title>
    <link rel="stylesheet" href="../sistema/css/estilo.css">
</head>
<body>
    <main class="cliente-home cliente-area-pagina">
        <header class="cliente-pagina-topo">
            <a href="painel.php" class="cliente-voltar">← Voltar ao início</a>
            <a href="sair_cliente.php" class="cliente-sair-link">Sair</a>
        </header>
        <h1>Meu cadastro</h1>
        <p class="cliente-pagina-intro">Mantenha seus dados atualizados para facilitar seu atendimento.</p>

        <?php if (isset($_GET["sucesso"])): ?>
            <div class="alerta-sucesso">Seus dados foram salvos.</div>
        <?php elseif ($erro === "validacao"): ?>
            <div class="alerta-erro">Confira o nome, o CPF e o telefone informados.</div>
        <?php elseif ($erro === "solicitacao"): ?>
            <div class="alerta-erro">A página expirou. Atualize e tente novamente.</div>
        <?php elseif ($erro === "salvar"): ?>
            <div class="alerta-erro">Não foi possível salvar seus dados. Tente novamente.</div>
        <?php endif; ?>

        <section class="cliente-formulario-card">
            <h2>Dados pessoais</h2>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["cliente_csrf"]); ?>">

                <label for="nome">Nome completo</label>
                <input id="nome" type="text" name="nome" maxlength="120" value="<?php echo htmlspecialchars($nomeForm); ?>" required>

                <label for="email">E-mail da conta</label>
                <input id="email" type="email" value="<?php echo htmlspecialchars($cliente["email"]); ?>" disabled>

                <div class="grid-2">
                    <div>
                        <label for="cpf">CPF</label>
                        <input id="cpf" type="text" name="cpf" inputmode="numeric" maxlength="14" placeholder="000.000.000-00" value="<?php echo htmlspecialchars($cpfForm); ?>" required>
                    </div>
                    <div>
                        <label for="telefone">Telefone</label>
                        <input id="telefone" type="text" name="telefone" maxlength="30" value="<?php echo htmlspecialchars($telefoneForm); ?>" required>
                    </div>
                </div>

                <label for="prioridade">Prioridade de atendimento</label>
                <select id="prioridade" name="prioridade_legal">
                    <option value="normal" <?php echo $prioridadeForm === "normal" ? "selected" : ""; ?>>Regular</option>
                    <option value="idoso" <?php echo $prioridadeForm === "idoso" ? "selected" : ""; ?>>Idoso</option>
                    <option value="gestante" <?php echo $prioridadeForm === "gestante" ? "selected" : ""; ?>>Gestante</option>
                    <option value="pcd" <?php echo $prioridadeForm === "pcd" ? "selected" : ""; ?>>Pessoa com deficiência</option>
                    <option value="lactante" <?php echo $prioridadeForm === "lactante" ? "selected" : ""; ?>>Lactante</option>
                </select>

                <label for="historico">Informações de saúde (opcional)</label>
                <textarea id="historico" name="historico_medico" rows="4"><?php echo htmlspecialchars($historicoForm); ?></textarea>

                <p class="cliente-aviso-privacidade">O CPF e as informações de saúde são armazenados com criptografia.</p>
                <button type="submit">Salvar meus dados</button>
            </form>
        </section>
    </main>
</body>
</html>
