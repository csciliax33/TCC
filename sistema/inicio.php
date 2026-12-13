<?php
include_once "conexao/bd.php";
verificarSessao();

$hoje = date("Y-m-d");
$totalPacientes =
    mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM paciente"),
    )["total"] ?? 0;

$totalProfissionais =
    mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM profissional"),
    )["total"] ?? 0;

$agendamentosHoje =
    mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT COUNT(*) AS total FROM agendamento WHERE data_agendamento = '$hoje' AND status != 'cancelado'",
        ),
    )["total"] ?? 0;

$naFila =
    mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT COUNT(*) AS total FROM agendamento WHERE status = 'aguardando'",
        ),
    )["total"] ?? 0;

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Principal - ClinFlow</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="topo-painel">
        <div>
            <h1 style="margin: 0; color: var(--roxo-principal);">ClinFlow • Painel de Gestão</h1>
            <p style="margin: 4px 0 0 0; color: var(--texto-mutado); font-size: 14px;">Fluxo integrado de agendamentos, recepção e atendimento clínico</p>
        </div>
        <div style="display: flex; align-items: center; gap: 14px;">
            <span style="color: var(--roxo-hover); font-weight: bold; font-size: 15px;">
                Olá, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>!
            </span>
            <a href="sair.php" class="btn btn-sm" style="background-color: var(--roxo-perigo);">Sair</a>
        </div>
    </div>

    <div class="kpi-grid">
        <div class="kpi-card">
            <span>Consultas Hoje</span>
            <strong><?php echo $agendamentosHoje; ?></strong>
        </div>
        <div class="kpi-card">
            <span>Aguardando na Fila</span>
            <strong><?php echo $naFila; ?></strong>
        </div>
        <div class="kpi-card">
            <span>Pacientes Cadastrados</span>
            <strong><?php echo $totalPacientes; ?></strong>
        </div>
        <div class="kpi-card">
            <span>Equipe Clínica</span>
            <strong><?php echo $totalProfissionais; ?></strong>
        </div>
    </div>
    
    <div class="menu-cards">
        <div class="menu-card-item">
            <div>
                <h2>Pacientes</h2>
                <p>Cadastro único, busca rápida e proteção de dados sensíveis (LGPD).</p>
            </div>
            <a href="paciente.php" class="btn" style="width: 100%;">Gerenciar Pacientes</a>
        </div>

        <div class="menu-card-item">
            <div>
                <h2>Profissionais</h2>
                <p>Cadastro e edição da equipe médica, odontológica e multidisciplinar.</p>
            </div>
            <a href="profissional.php" class="btn" style="width: 100%;">Gerenciar Profissionais</a>
        </div>

        <div class="menu-card-item">
            <div>
                <h2>Agendamentos</h2>
                <p>Marcação com bloqueio de conflitos e confirmação de presença.</p>
            </div>
            <a href="agendamento.php" class="btn" style="width: 100%;">Gerenciar Agendamentos</a>
        </div>

        <div class="menu-card-item">
            <div>
                <h2>Controle de Fila & Painel</h2>
                <p>Ordem de chamada por horário e prioridade legal (Lei nº 10.048/2000).</p>
            </div>
            <a href="fila.php" class="btn" style="width: 100%;">Abrir Fila & Chamada</a>
        </div>
    </div>
</body>
</html>
