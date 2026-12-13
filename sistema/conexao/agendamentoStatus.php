<?php
include_once("bd.php");
verificarSessao();

$id = intval($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';
$origem = $_GET['origem'] ?? 'agendamento';

$permitidos = ['pendente', 'confirmado', 'aguardando', 'em_atendimento', 'concluido', 'cancelado'];

if ($id > 0 && in_array($status, $permitidos)) {
    if ($status === 'em_atendimento') {
        // Finaliza eventual atendimento anterior do mesmo profissional
        $resProf = mysqli_query($conn, "SELECT profissional_id FROM agendamento WHERE id = $id LIMIT 1");
        if ($resProf && $rowP = mysqli_fetch_assoc($resProf)) {
            $profId = intval($rowP['profissional_id']);
            mysqli_query($conn, "UPDATE agendamento SET status = 'concluido' WHERE profissional_id = $profId AND status = 'em_atendimento'");
        }
    }

    $extraSql = "";
    if ($status === 'aguardando') {
        $agora = date('H:i:s');
        $extraSql = ", hora_checkin = '$agora'";
    }

    $sql = "UPDATE agendamento SET status = '$status' $extraSql WHERE id = $id";
    mysqli_query($conn, $sql);
}

if ($origem === 'fila') {
    header("Location: ../fila.php");
} else {
    header("Location: ../agendamento.php");
}
exit();
?>
