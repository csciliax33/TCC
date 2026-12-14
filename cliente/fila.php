<?php
require_once __DIR__ . "/cliente.php";

$agendamentos = null;
if ($paciente) {
    $pacienteId = (int) $paciente["id"];
    $agendamentos = mysqli_query(
        $conn,
        "SELECT a.data_agendamento, a.hora_agendamento, a.procedimento, a.status,
                pr.nome AS profissional, pr.especialidade
         FROM agendamento a
         INNER JOIN profissional pr ON pr.id = a.profissional_id
         WHERE a.paciente_id = $pacienteId
           AND a.status IN ('pendente', 'confirmado', 'aguardando', 'em_atendimento')
         ORDER BY a.data_agendamento ASC, a.hora_agendamento ASC",
    );
    if (!$agendamentos) {
        error_log("Erro ao consultar a fila do cliente: " . mysqli_error($conn));
        http_response_code(500);
        exit("Não foi possível carregar sua fila de atendimento.");
    }
}

$statusLabels = [
    "pendente" => "Aguardando confirmação",
    "confirmado" => "Confirmado",
    "aguardando" => "Aguardando atendimento",
    "em_atendimento" => "Em atendimento",
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha fila - ClinFlow</title>
    <link rel="stylesheet" href="../sistema/css/estilo.css">
</head>
<body>
    <main class="cliente-home cliente-area-pagina">
        <header class="cliente-pagina-topo">
            <a href="painel.php" class="cliente-voltar">← Voltar ao início</a>
            <a href="sair_cliente.php" class="cliente-sair-link">Sair</a>
        </header>
        <h1>Minha fila de atendimento</h1>
        <p class="cliente-pagina-intro">Acompanhe o status dos seus atendimentos e consultas.</p>

        <?php if (!$paciente): ?>
            <section class="cliente-formulario-card">
                <h2>Complete seu cadastro</h2>
                <p>Para consultar seus atendimentos, primeiro complete seu cadastro de paciente.</p>
                <a class="btn" href="paciente.php">Completar cadastro</a>
            </section>
        <?php elseif (mysqli_num_rows($agendamentos) === 0): ?>
            <section class="cliente-formulario-card">
                <h2>Nenhum atendimento em andamento</h2>
                <p>Quando você tiver uma solicitação ou consulta ativa, ela aparecerá aqui.</p>
                <a class="btn" href="agendamento.php">Agendar atendimento</a>
            </section>
        <?php else: ?>
            <div class="cliente-lista-cards">
                <?php while ($agendamento = mysqli_fetch_assoc($agendamentos)): ?>
                    <article class="cliente-item-card">
                        <div>
                            <strong><?php echo htmlspecialchars($agendamento["especialidade"]); ?></strong>
                            <span><?php echo htmlspecialchars($agendamento["procedimento"]); ?></span>
                        </div>
                        <div class="cliente-item-detalhe">
                            <?php echo htmlspecialchars(date("d/m/Y", strtotime($agendamento["data_agendamento"]))); ?>
                            às <?php echo htmlspecialchars(substr($agendamento["hora_agendamento"], 0, 5)); ?>
                            <span><?php echo htmlspecialchars($agendamento["profissional"]); ?></span>
                        </div>
                        <span class="badge badge-<?php echo htmlspecialchars($agendamento["status"]); ?>">
                            <?php echo htmlspecialchars($statusLabels[$agendamento["status"]] ?? "Em andamento"); ?>
                        </span>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
