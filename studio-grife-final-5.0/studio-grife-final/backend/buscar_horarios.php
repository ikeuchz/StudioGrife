<?php
ini_set('display_errors', 0);
error_reporting(0);

date_default_timezone_set("America/Sao_Paulo");

require_once "conexao.php";

header("Content-Type: application/json; charset=UTF-8");

$funcionario_id = $_GET["funcionario_id"] ?? "";
$data = $_GET["data"] ?? "";
$duracaoNova = (int) ($_GET["duracao"] ?? 30);

if (empty($funcionario_id) || empty($data)) {
    echo json_encode([]);
    exit;
}

$dias = [
    0 => "Domingo",
    1 => "Segunda",
    2 => "Terça",
    3 => "Quarta",
    4 => "Quinta",
    5 => "Sexta",
    6 => "Sábado"
];

$numeroDia = (int) date("w", strtotime($data));
$diaSemana = $dias[$numeroDia];

$sql = $conn->prepare(
    "SELECT hora_inicio, hora_fim
     FROM horarios_funcionarios
     WHERE funcionario_id = ?
     AND dia_semana = ?
     AND ativo = 1"
);

$sql->bind_param("is", $funcionario_id, $diaSemana);
$sql->execute();

$resultado = $sql->get_result();

$horariosDisponiveis = [];

while ($linha = $resultado->fetch_assoc()) {

    $inicioExpediente = strtotime($data . " " . $linha["hora_inicio"]);
    $fimExpediente = strtotime($data . " " . $linha["hora_fim"]);

    for ($inicioNovo = $inicioExpediente; $inicioNovo < $fimExpediente; $inicioNovo += 1800) {

        $fimNovo = $inicioNovo + ($duracaoNova * 60);

        if ($fimNovo > $fimExpediente) {
            continue;
        }

        if (date("Y-m-d", $inicioNovo) === date("Y-m-d") && $inicioNovo <= time()) {
            continue;
        }

        $ocupados = $conn->prepare(
            "SELECT a.id, a.horario, COALESCE(SUM(s.duracao_minutos), 30) AS duracao
             FROM agendamentos a
             LEFT JOIN agendamento_servicos ags ON ags.agendamento_id = a.id
             LEFT JOIN servicos s ON s.id = ags.servico_id
             WHERE a.funcionario_id = ?
             AND a.data_agendamento = ?
             AND a.status IN ('pendente', 'confirmado')
             GROUP BY a.id, a.horario"
        );

        $ocupados->bind_param("is", $funcionario_id, $data);
        $ocupados->execute();

        $resultadoOcupados = $ocupados->get_result();

        $temConflito = false;

        while ($o = $resultadoOcupados->fetch_assoc()) {
            $inicioExistente = strtotime($data . " " . $o["horario"]);
            $fimExistente = $inicioExistente + ((int)$o["duracao"] * 60);

            if ($inicioNovo < $fimExistente && $fimNovo > $inicioExistente) {
                $temConflito = true;
                break;
            }
        }

        if (!$temConflito) {
            $horariosDisponiveis[] = date("H:i", $inicioNovo);
        }
    }
}

echo json_encode($horariosDisponiveis);
exit;
?>