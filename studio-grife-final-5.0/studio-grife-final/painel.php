<?php
session_start();
require_once "backend/conexao.php";

if (
    !isset($_SESSION["cliente_id"]) ||
    $_SESSION["cliente_cargo"] !== "admin"
) {
    header("Location: index.php");
    exit;
}

$hoje = date("Y-m-d");

$totalHoje = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos
     WHERE data_agendamento = '$hoje'"
)->fetch_assoc()["total"];

$pendentes = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos
     WHERE status = 'pendente'"
)->fetch_assoc()["total"];

$confirmados = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos
     WHERE status = 'confirmado'"
)->fetch_assoc()["total"];

$concluidos = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos
     WHERE status = 'concluido'"
)->fetch_assoc()["total"];

$cancelados = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos
     WHERE status = 'cancelado'"
)->fetch_assoc()["total"];

$faturamento = $conn->query(
    "SELECT SUM(valor_total) AS total
     FROM agendamentos
     WHERE status = 'concluido'"
)->fetch_assoc()["total"];

$topFuncionario = $conn->query(
    "SELECT c.nome, COUNT(*) AS total
     FROM agendamentos a
     INNER JOIN clientes c ON c.id = a.funcionario_id
     WHERE a.status = 'concluido'
     GROUP BY funcionario_id
     ORDER BY total DESC
     LIMIT 1"
);

$funcionarioTop = $topFuncionario->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Painel | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">

  <section class="login-card">

    <p class="eyebrow">ADMINISTRAÇÃO</p>

    <h1>Painel administrativo</h1>

    <p class="login-text">
      Resumo geral do funcionamento do Studio Grife.
    </p>

    <div class="dashboard-grid">

      <div class="dashboard-card">
        <span>Agendamentos hoje</span>
        <strong><?php echo $totalHoje; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Pendentes</span>
        <strong><?php echo $pendentes; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Confirmados</span>
        <strong><?php echo $confirmados; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Concluídos</span>
        <strong><?php echo $concluidos; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Cancelados</span>
        <strong><?php echo $cancelados; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Faturamento</span>

        <strong>
          R$ <?php echo number_format($faturamento ?? 0, 2, ",", "."); ?>
        </strong>
      </div>

    </div>

    <br><br>

    <div class="perfil-preview">

      <div>
        <strong>Funcionário destaque</strong>

        <?php if ($funcionarioTop): ?>

          <p>
            <?php echo htmlspecialchars($funcionarioTop["nome"]); ?>
          </p>

          <p>
            Atendimentos concluídos:
            <?php echo $funcionarioTop["total"]; ?>
          </p>

        <?php else: ?>

          <p>Nenhum atendimento concluído ainda.</p>

        <?php endif; ?>

      </div>

    </div>

  </section>

</main>

</body>
</html>