<?php
require_once "conexao.php";

header("Content-Type: application/json; charset=UTF-8");

$funcionario_id = $_GET["funcionario_id"] ?? "";

if (empty($funcionario_id)) {
    echo json_encode([]);
    exit;
}

$sql = $conn->prepare(
    "SELECT s.id, s.nome, s.preco, s.duracao_minutos
     FROM funcionario_servicos fs
     INNER JOIN servicos s ON s.id = fs.servico_id
     WHERE fs.funcionario_id = ?
     AND s.ativo = 1
     ORDER BY s.nome"
);

$sql->bind_param("i", $funcionario_id);
$sql->execute();

$resultado = $sql->get_result();

$servicos = [];

while ($linha = $resultado->fetch_assoc()) {
    $servicos[] = [
        "id" => $linha["id"],
        "nome" => $linha["nome"],
        "preco" => number_format($linha["preco"], 2, ",", "."),
        "preco_numero" => (float) $linha["preco"],
        "duracao" => (int) $linha["duracao_minutos"]
    ];
}

echo json_encode($servicos);
exit;
?>