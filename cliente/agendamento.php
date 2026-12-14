<?php
require_once __DIR__ . "/cliente.php";

if (!$paciente) {
    header("Location: paciente.php?cadastro=necessario");
    exit();
}

$pacienteId = (int) $paciente["id"];
$erro = $_GET["erro"] ?? "";
$profissionais = [];
$areas = [];

$resultadoProfissionais = mysqli_query(
    $conn,
    "SELECT id, nome, especialidade FROM profissional ORDER BY nome ASC",
);
if (!$resultadoProfissionais) {
    error_log("Erro ao consultar profissionais: " . mysqli_error($conn));
    http_response_code(500);
    exit("Não foi possível carregar as opções de atendimento.");
}

while ($profissional = mysqli_fetch_assoc($resultadoProfissionais)) {
    $profissionais[] = $profissional;
    $especialidade = trim($profissional["especialidade"]);
    if ($especialidade !== "") {
        $areas[$profissional["especialidade"]] = true;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!clienteValidarCsrf()) {
        header("Location: agendamento.php?erro=solicitacao");
        exit();
    }

    $dataInput = $_POST["data_agendamento"] ?? "";
    $horaInput = $_POST["hora_agendamento"] ?? "";
    $areaInput = $_POST["area_consulta"] ?? "";
    $profissionalInput = $_POST["profissional_id"] ?? "";
    $data = is_string($dataInput) ? trim($dataInput) : "";
    $hora = is_string($horaInput) ? trim($horaInput) : "";
    $area = is_string($areaInput) ? trim($areaInput) : "";
    $profissionalId = is_string($profissionalInput)
        ? filter_var($profissionalInput, FILTER_VALIDATE_INT)
        : false;
    $profissionalId = $profissionalId === false ? 0 : $profissionalId;
    $dataValidada = DateTime::createFromFormat("!Y-m-d", $data);
    $horarioPassado =
        $data === date("Y-m-d") &&
        preg_match("/\A(?:[01]\d|2[0-3]):[0-5]\d\z/", $hora) &&
        $hora <= date("H:i");

    if (
        !$dataValidada ||
        $dataValidada->format("Y-m-d") !== $data ||
        $data < date("Y-m-d") ||
        !preg_match("/\A(?:[01]\d|2[0-3]):[0-5]\d\z/", $hora) ||
        $horarioPassado ||
        !array_key_exists($area, $areas) ||
        $profissionalId < 1
    ) {
        header("Location: agendamento.php?erro=validacao");
        exit();
    }

    $profissionalResult = mysqli_query(
        $conn,
        "SELECT especialidade FROM profissional WHERE id = $profissionalId LIMIT 1",
    );
    if (!$profissionalResult) {
        error_log(
            "Erro ao consultar profissional para agendamento: " .
                mysqli_error($conn),
        );
        http_response_code(500);
        exit("Não foi possível carregar as opções de atendimento.");
    }
    if (mysqli_num_rows($profissionalResult) === 0) {
        header("Location: agendamento.php?erro=profissional");
        exit();
    }
    $profissionalSelecionado = mysqli_fetch_assoc($profissionalResult);
    if ($profissionalSelecionado["especialidade"] !== $area) {
        header("Location: agendamento.php?erro=profissional");
        exit();
    }

    $dataSql = mysqli_real_escape_string($conn, $data);
    $horaSql = mysqli_real_escape_string($conn, $hora);
    $procedimentoSql = mysqli_real_escape_string($conn, $area);
    $conflito = mysqli_query(
        $conn,
        "SELECT id FROM agendamento
         WHERE profissional_id = $profissionalId
           AND data_agendamento = '$dataSql'
           AND hora_agendamento = '$horaSql'
           AND status != 'cancelado'
         LIMIT 1",
    );
    if (!$conflito) {
        error_log(
            "Erro ao verificar conflito de horário: " . mysqli_error($conn),
        );
        http_response_code(500);
        exit("Não foi possível verificar esse horário.");
    }
    if (mysqli_num_rows($conflito) > 0) {
        header("Location: agendamento.php?erro=conflito");
        exit();
    }

    $salvo = mysqli_query(
        $conn,
        "INSERT INTO agendamento
            (data_agendamento, hora_agendamento, procedimento, status, paciente_id, profissional_id)
         VALUES
            ('$dataSql', '$horaSql', '$procedimentoSql', 'pendente', $pacienteId, $profissionalId)",
    );
    if (!$salvo) {
        error_log(
            "Erro ao salvar agendamento do cliente: " . mysqli_error($conn),
        );
        http_response_code(500);
        exit("Não foi possível solicitar o agendamento.");
    }

    header("Location: agendamento.php?sucesso=1");
    exit();
}

$agendamentos = mysqli_query(
    $conn,
    "SELECT a.data_agendamento, a.hora_agendamento, a.procedimento, a.status,
            pr.nome AS profissional, pr.especialidade AS area
     FROM agendamento a
     INNER JOIN profissional pr ON pr.id = a.profissional_id
     WHERE a.paciente_id = $pacienteId
     ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC",
);
if (!$agendamentos) {
    error_log(
        "Erro ao consultar agendamentos do cliente: " . mysqli_error($conn),
    );
    http_response_code(500);
    exit("Não foi possível carregar seus agendamentos.");
}

$statusLabels = [
    "pendente" => "Aguardando confirmação",
    "confirmado" => "Confirmado",
    "aguardando" => "Na fila",
    "em_atendimento" => "Em atendimento",
    "concluido" => "Concluído",
    "cancelado" => "Cancelado",
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos - ClinFlow</title>
    <link rel="stylesheet" href="../sistema/css/estilo.css">
</head>
<body>
    <main class="cliente-home cliente-area-pagina">
        <header class="cliente-pagina-topo">
            <a href="painel.php" class="cliente-voltar">← Voltar ao início</a>
            <a href="sair_cliente.php" class="cliente-sair-link">Sair</a>
        </header>
        <h1>Agendar atendimento</h1>
        <p class="cliente-pagina-intro">Os dados pessoais vêm do seu cadastro. Informe apenas os dados da consulta.</p>

        <?php if (isset($_GET["sucesso"])): ?>
            <div class="alerta-sucesso">Solicitação enviada. Aguarde a confirmação da clínica.</div>
        <?php elseif ($erro === "conflito"): ?>
            <div class="alerta-erro">Esse horário acabou de ser reservado. Escolha outro.</div>
        <?php elseif ($erro === "validacao"): ?>
            <div class="alerta-erro">Confira a área, a data e o horário informados.</div>
        <?php elseif ($erro === "profissional"): ?>
            <div class="alerta-erro">Selecione um profissional disponível.</div>
        <?php elseif ($erro === "solicitacao"): ?>
            <div class="alerta-erro">A página expirou. Atualize e tente novamente.</div>
        <?php endif; ?>

        <section class="cliente-formulario-card">
            <h2>Nova solicitação</h2>
            <?php if (count($profissionais) === 0): ?>
                <p>Ainda não há profissionais cadastrados para agendamento.</p>
            <?php else: ?>
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(
                        $_SESSION["cliente_csrf"],
                    ); ?>">

                    <div class="cliente-paciente-selecionado" role="group" aria-labelledby="paciente-agendamento-label">
                        <strong id="paciente-agendamento-label">Paciente</strong>
                        <span class="cliente-paciente-nome">
                            <?php echo htmlspecialchars($paciente["nome"]); ?>
                        </span>
                        <span>Selecionado pelo seu cadastro</span>
                    </div>

                    <label for="area_consulta">Área da consulta</label>
                    <select id="area_consulta" name="area_consulta" required>
                        <option value="">Selecione uma área</option>
                        <?php foreach (array_keys($areas) as $area): ?>
                            <option value="<?php echo htmlspecialchars(
                                $area,
                            ); ?>">
                                <?php echo htmlspecialchars($area); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="profissional_id">Profissional</label>
                    <select id="profissional_id" name="profissional_id" required>
                        <option value="">Selecione um profissional</option>
                        <?php foreach ($profissionais as $profissional): ?>
                            <option
                                value="<?php echo (int) $profissional["id"]; ?>"
                                data-area="<?php echo htmlspecialchars(
                                    $profissional["especialidade"],
                                ); ?>"
                            >
                                <?php echo htmlspecialchars(
                                    $profissional["nome"],
                                ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <div class="grid-2">
                        <div>
                            <label for="data_agendamento">Data</label>
                            <input id="data_agendamento" type="date" name="data_agendamento" min="<?php echo date(
                                "Y-m-d",
                            ); ?>" required>
                        </div>
                        <div>
                            <label for="hora_agendamento">Horário</label>
                            <input id="hora_agendamento" type="time" name="hora_agendamento" required>
                        </div>
                    </div>
                    <button type="submit">Solicitar agendamento</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="cliente-lista-secao">
            <h2>Meus agendamentos</h2>
            <?php if (mysqli_num_rows($agendamentos) === 0): ?>
                <p>Você ainda não tem agendamentos.</p>
            <?php else: ?>
                <div class="cliente-lista-cards">
                    <?php while (
                        $agendamento = mysqli_fetch_assoc($agendamentos)
                    ): ?>
                        <article class="cliente-item-card">
                            <div>
                                <strong><?php echo htmlspecialchars(
                                    $agendamento["area"],
                                ); ?></strong>
                                <?php if (
                                    $agendamento["procedimento"] !==
                                    $agendamento["area"]
                                ): ?>
                                    <span><?php echo htmlspecialchars(
                                        $agendamento["procedimento"],
                                    ); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="cliente-item-detalhe">
                                <?php echo htmlspecialchars(
                                    date(
                                        "d/m/Y",
                                        strtotime(
                                            $agendamento["data_agendamento"],
                                        ),
                                    ),
                                ); ?>
                                às <?php echo htmlspecialchars(
                                    substr(
                                        $agendamento["hora_agendamento"],
                                        0,
                                        5,
                                    ),
                                ); ?>
                                <span><?php echo htmlspecialchars(
                                    $agendamento["profissional"],
                                ); ?></span>
                            </div>
                            <span class="badge badge-<?php echo htmlspecialchars(
                                $agendamento["status"],
                            ); ?>">
                                <?php echo htmlspecialchars(
                                    $statusLabels[$agendamento["status"]] ??
                                        "Em andamento",
                                ); ?>
                            </span>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
    <script>
        const areaConsulta = document.getElementById("area_consulta");
        const profissionalConsulta = document.getElementById("profissional_id");

        if (areaConsulta && profissionalConsulta) {
            areaConsulta.addEventListener("change", function () {
                Array.from(profissionalConsulta.options).forEach(function (opcao) {
                    if (!opcao.value) {
                        return;
                    }

                    const corresponde = opcao.dataset.area === areaConsulta.value;
                    opcao.hidden = !corresponde;
                    opcao.disabled = !corresponde;
                });

                if (
                    profissionalConsulta.selectedOptions.length &&
                    profissionalConsulta.selectedOptions[0].disabled
                ) {
                    profissionalConsulta.value = "";
                }
            });
        }
    </script>
</body>
</html>
