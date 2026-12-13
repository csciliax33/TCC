<?php
include_once "conexao/bd.php";
verificarSessao();

// Busca paciente atualmente em atendimento para exibir no Painel de Chamada
$sqlAtual = "SELECT a.*, p.nome AS pac_nome, p.prioridade_legal, pr.nome AS prof_nome, pr.especialidade
             FROM agendamento a
             INNER JOIN paciente p ON a.paciente_id = p.id
             INNER JOIN profissional pr ON a.profissional_id = pr.id
             WHERE a.status = 'em_atendimento'
             ORDER BY a.id DESC LIMIT 1";
$resAtual = mysqli_query($conn, $sqlAtual);
$chamadoAtual =
    $resAtual && mysqli_num_rows($resAtual) > 0
        ? mysqli_fetch_assoc($resAtual)
        : null;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Fila e Chamada - ClinFlow</title>
    <link rel="stylesheet" href="css/estilo.css">

</head>
<body>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <a href="inicio.php" class="btn">← Voltar ao Painel</a>
        <a href="agendamento.php" class="btn" style="background-color: var(--roxo-hover);">Ver Agenda Completa →</a>
    </div>

    <h1>Controle de Fila e Painel de Chamada</h1>

    <div class="painel-chamada">
        <h2>Painel de Chamada • Sala de Espera</h2>
        <?php if ($chamadoAtual): ?>
            <div class="paciente-atual"><?php echo htmlspecialchars(
                $chamadoAtual["pac_nome"],
            ); ?>
            </div>

            <p style="margin: 4px 0 16px 0; font-size: 17px; color: #f3e8ff;">
                Consultório / Profissional: <strong><?php echo htmlspecialchars(
                    $chamadoAtual["prof_nome"],
                ); ?></strong> (<?php echo htmlspecialchars(
                $chamadoAtual["especialidade"],
                ); ?>)
            </p>

            <a href="conexao/agendamentoStatus.php?id=<?php echo $chamadoAtual[
                "id"
            ]; ?>&status=concluido&origem=fila" 
                class="btn" 
                style="background-color: var(--sucesso-cor);">Concluir Atendimento
            </a>

        <?php else: ?>

            <div class="paciente-atual" 
                style="font-size: 24px; opacity: 0.9;">Nenhum paciente em chamada no momento
            </div>

            <p   style="margin: 4px 0 0 0; font-size: 14px; color: #e0aaff;"
                    >Clique em "Chamar Paciente" na fila abaixo para exibir na tela da recepção.
            </p>

        <?php endif; ?>

    </div>

    <h2>Fila de Espera (Ordenada por Prioridade Legal e Horário Marcado)</h2>
    <table>
        <tr>
            <th>Ordem</th>
            <th>Horário / Check-in</th>
            <th>Paciente</th>
            <th>Prioridade</th>
            <th>Profissional</th>
            <th>Procedimento</th>
            <th>Ação</th>
        </tr>
        <?php
        $sqlFila = "SELECT a.*, p.nome AS pac_nome, p.prioridade_legal, pr.nome AS prof_nome
                    FROM agendamento a
                    INNER JOIN paciente p ON a.paciente_id = p.id
                    INNER JOIN profissional pr ON a.profissional_id = pr.id
                    WHERE a.status = 'aguardando'
                    ORDER BY (CASE WHEN p.prioridade_legal != 'normal' THEN 0 ELSE 1 END) ASC,
                             a.hora_agendamento ASC, a.hora_checkin ASC";
        $resFila = mysqli_query($conn, $sqlFila);
        if ($resFila && mysqli_num_rows($resFila) > 0) {
            $pos = 1;
            while ($row = mysqli_fetch_assoc($resFila)) {
                $horaAg = substr($row["hora_agendamento"], 0, 5);
                $horaCk = $row["hora_checkin"]
                    ? substr($row["hora_checkin"], 0, 5)
                    : "--:--";
                $isPrio = $row["prioridade_legal"] !== "normal";
                $badgePrio = $isPrio
                    ? "<span class='badge badge-prioridade'>Prioritário (" .
                        strtoupper($row["prioridade_legal"]) .
                        ")</span>"
                    : "<span class='badge badge-concluido'>Regular</span>";

                echo "<tr>
                        <td><strong>#{$pos}</strong></td>
                        <td><strong>{$horaAg}</strong><br><small>Check-in: {$horaCk}</small></td>
                        <td><strong>" .
                    htmlspecialchars($row["pac_nome"]) .
                    "</strong></td>
                        <td>{$badgePrio}</td>
                        <td>" .
                    htmlspecialchars($row["prof_nome"]) .
                    "</td>
                        <td>" .
                    htmlspecialchars($row["procedimento"]) .
                    "</td>
                        <td>
                            <a href='conexao/agendamentoStatus.php?id={$row["id"]}&status=em_atendimento&origem=fila' 
                                class='btn btn-sm'>Chamar Paciente</a>
                        </td>
                      </tr>";
                $pos++;
            }
        } else {
            echo "<tr><td colspan='7' 
            style='text-align:center;'>Nenhum paciente aguardando na fila no momento. Faça o check-in na tela de Agendamentos.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
