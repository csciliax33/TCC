<?php
include_once "bd.php";
verificarSessao();

$data_agendamento = mysqli_real_escape_string(
    $conn,
    $_POST["data_agendamento"] ?? "",
);
$hora_agendamento = mysqli_real_escape_string(
    $conn,
    $_POST["hora_agendamento"] ?? "",
);
$hora_checkin = date("H:i:s");
$procedimento = mysqli_real_escape_string(
    $conn,
    trim($_POST["procedimento"] ?? ""),
);
$paciente_id = intval($_POST["paciente_id"] ?? 0);
$profissional_id = intval($_POST["profissional_id"] ?? 0);

// Bloqueio automático de conflito de horário para o mesmo profissional
$sqlConf = "SELECT id FROM agendamento 
            WHERE profissional_id = $profissional_id 
              AND data_agendamento = '$data_agendamento' 
              AND hora_agendamento = '$hora_agendamento' 
              AND status != 'cancelado' LIMIT 1";
$resConf = mysqli_query($conn, $sqlConf);

if ($resConf && mysqli_num_rows($resConf) > 0) {
    header("Location: ../agendamento.php?conflito=1");
    exit();
}

$sql = "INSERT INTO agendamento (data_agendamento, hora_agendamento, procedimento, 
        status, hora_checkin, paciente_id, profissional_id) 
        VALUES ('$data_agendamento', '$hora_agendamento', '$procedimento', 'aguardando', '$hora_checkin', $paciente_id, $profissional_id)";
$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: ../agendamento.php?sucesso=1");
    exit();
} else {
    echo "Erro ao cadastrar agendamento: " . mysqli_error($conn);
}
?>
