<?php
include_once "conexao/bd.php";
verificarSessao();

$statusLabels = [
    "pendente" => "Aguardando Confirmação",
    "confirmado" => "Confirmado",
    "aguardando" => "Na Fila (Check-in)",
    "em_atendimento" => "Em Atendimento",
    "concluido" => "Concluído",
    "cancelado" => "Cancelado (Liberado)",
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos - ClinFlow</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <a href="inicio.php" class="btn">← Voltar ao Painel</a>
        <a href="fila.php" class="btn" style="background-color: var(--roxo-hover);">Ir para Controle de Fila →</a>
    </div>

    <h1>Gerenciamento de Agendamentos</h1>

    <?php if (isset($_GET["conflito"])): ?>
        <div class="alerta-erro">
            Conflito de horário bloqueado! Já existe um agendamento ativo para este profissional na mesma data e hora.
        </div>
    <?php elseif (isset($_GET["sucesso"])): ?>
        <div class="alerta-sucesso">Consulta agendada e adicionada à fila com sucesso!</div>
    <?php endif; ?>

    <div class="card-form">
        <h2>Novo Agendamento (Entrada automática na fila e bloqueio de conflitos)</h2>
        <form action="conexao/agendamentoCadastrar.php" method="POST">
            <div class="grid-2">
                <div>
                    <label>Data da Consulta:</label>
                    <input type="date" name="data_agendamento" value="<?php echo date(
                        "Y-m-d",
                    ); ?>" required>
                </div>
                <div>
                    <label>Hora:</label>
                    <input type="time" name="hora_agendamento" required>
                </div>
            </div>

            <label>Procedimento / Tipo de Atendimento:</label>
            <input type="text" name="procedimento" placeholder="Consulta de Rotina, Avaliação, Retorno, Exame..." required>

            <div class="grid-2">
                <div>
                    <label>Paciente:</label>
                    <select name="paciente_id" required>
                        <option value="">-- Selecione o Paciente --</option>
                        <?php
                        $resPac = mysqli_query(
                            $conn,
                            "SELECT id, nome FROM paciente ORDER BY nome ASC",
                        );
                        if ($resPac) {
                            while ($pac = mysqli_fetch_assoc($resPac)) {
                                echo "<option value='{$pac["id"]}'>{$pac["id"]} - " .
                                    htmlspecialchars($pac["nome"]) .
                                    "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label>Profissional de Saúde:</label>
                    <select name="profissional_id" required>
                        <option value="">-- Selecione o Profissional --</option>
                        <?php
                        $resProf = mysqli_query(
                            $conn,
                            "SELECT id, nome, especialidade FROM profissional ORDER BY nome ASC",
                        );
                        if ($resProf) {
                            while ($prof = mysqli_fetch_assoc($resProf)) {
                                echo "<option value='{$prof["id"]}'>{$prof["id"]} - " .
                                    htmlspecialchars($prof["nome"]) .
                                    " (" .
                                    htmlspecialchars($prof["especialidade"]) .
                                    ")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>

            <input type="submit" value="Agendar Consulta">
        </form>
    </div>

    <h2>Agenda de Consultas (Ordenada por Dia e Horário)</h2>
    <table>
        <tr>
            <th>Data / Hora</th>
            <th>Procedimento</th>
            <th>Paciente</th>
            <th>Profissional</th>
            <th>Status</th>
            <th>Fluxo & Ações</th>
        </tr>
        <?php
        $sqlAg = "SELECT a.*, p.nome AS pac_nome, p.telefone AS pac_tel, p.prioridade_legal,
                         pr.nome AS prof_nome, pr.especialidade AS prof_esp
                  FROM agendamento a
                  INNER JOIN paciente p ON a.paciente_id = p.id
                  INNER JOIN profissional pr ON a.profissional_id = pr.id
                  ORDER BY a.data_agendamento ASC, a.hora_agendamento ASC";
        $res = mysqli_query($conn, $sqlAg);
        if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
                $dataFormatada = date(
                    "d/m/Y",
                    strtotime($row["data_agendamento"]),
                );
                $horaFormatada = substr($row["hora_agendamento"], 0, 5);
                $st = $row["status"];
                $stLabel = $statusLabels[$st] ?? $st;
                $prioTag =
                    $row["prioridade_legal"] !== "normal"
                        ? "<span class='badge badge-prioridade'>Prioritário</span>"
                        : "";

                echo "<tr>
                        <td><strong>{$dataFormatada}</strong><br>{$horaFormatada}</td>
                        <td>" .
                    htmlspecialchars($row["procedimento"]) .
                    "</td>
                        <td><strong>" .
                    htmlspecialchars($row["pac_nome"]) .
                    "</strong> {$prioTag}<br><small>Tel: " .
                    htmlspecialchars($row["pac_tel"]) .
                    "</small></td>
                        <td><strong>" .
                    htmlspecialchars($row["prof_nome"]) .
                    "</strong><br><small>" .
                    htmlspecialchars($row["prof_esp"]) .
                    "</small></td>
                        <td><span class='badge badge-{$st}'>{$stLabel}</span></td>
                        <td>";

                if ($st === "pendente") {
                    echo "<a href='conexao/agendamentoStatus.php?id={$row["id"]}&status=confirmado'
                            class='btn-sucesso'>Confirmar</a> ";
                }
                if ($st === "pendente" || $st === "confirmado") {
                    echo "<a href='conexao/agendamentoStatus.php?id={$row["id"]}&status=aguardando' 
                            class='btn-editar'>Check-in Fila</a> ";
                }
                if ($st !== "cancelado" && $st !== "concluido") {
                    echo "<a href='conexao/agendamentoStatus.php?id={$row["id"]}&status=cancelado' 
                            class='btn-excluir' style='margin-right:4px;'>Liberar Horário</a> ";
                }
                echo "<a href='conexao/agendamentoExcluir.php?id={$row["id"]}' 
                        class='btn-excluir' onclick=\"return confirm('Deseja excluir permanentemente este registro?')\">Excluir</a>";
                echo "</td></tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>Nenhum agendamento cadastrado.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
