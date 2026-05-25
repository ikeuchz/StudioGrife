<?php
require_once "conexao.php";

header("Content-Type: application/json; charset=UTF-8");

$funcionario_id = $_GET["funcionario_id"] ?? "";

if (empty($funcionario_id)) {
    echo json_encode([]);
    exit;
}

$diasMapa = [
    "Domingo" => 0,
    "Segunda" => 1,
    "Terça" => 2,
    "Quarta" => 3,
    "Quinta" => 4,
    "Sexta" => 5,
    "Sábado" => 6
];

$sql = $conn->prepare(
    "SELECT DISTINCT dia_semana
     FROM horarios_funcionarios
     WHERE funcionario_id = ?
     AND ativo = 1"
);

$sql->bind_param("i", $funcionario_id);
$sql->execute();

$resultado = $sql->get_result();

$diasPermitidos = [];

while ($linha = $resultado->fetch_assoc()) {
    if (isset($diasMapa[$linha["dia_semana"]])) {
        $diasPermitidos[] = $diasMapa[$linha["dia_semana"]];
    }
}

$datas = [];
$hoje = new DateTime();

for ($i = 0; $i < 30; $i++) {
    $data = clone $hoje;
    $data->modify("+$i days");

    $numeroDia = (int) $data->format("w");

    if (in_array($numeroDia, $diasPermitidos)) {
        $datas[] = [
            "valor" => $data->format("Y-m-d"),
            "texto" => $data->format("d/m/Y")
        ];
    }
}

echo json_encode($datas);
exit;
?>