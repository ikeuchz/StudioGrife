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

$totalClientes = $conn->query(
    "SELECT COUNT(*) AS total
     FROM clientes
     WHERE cargo = 'cliente'"
)->fetch_assoc()["total"];

$totalFuncionarios = $conn->query(
    "SELECT COUNT(*) AS total
     FROM clientes
     WHERE cargo = 'funcionario'"
)->fetch_assoc()["total"];

$totalServicos = $conn->query(
    "SELECT COUNT(*) AS total
     FROM servicos
     WHERE ativo = 1"
)->fetch_assoc()["total"];

$totalAgendamentos = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos"
)->fetch_assoc()["total"];

$faturamentoConcluido = $conn->query(
    "SELECT SUM(valor_total) AS total
     FROM agendamentos
     WHERE status = 'concluido'"
)->fetch_assoc()["total"];

$servicosMaisFeitos = $conn->query(
    "SELECT servico, COUNT(*) AS total
     FROM agendamentos
     WHERE status = 'concluido'
     GROUP BY servico
     ORDER BY total DESC
     LIMIT 5"
);

$funcionariosMaisAtivos = $conn->query(
    "SELECT c.nome, COUNT(*) AS total
     FROM agendamentos a
     INNER JOIN clientes c ON c.id = a.funcionario_id
     WHERE a.status = 'concluido'
     GROUP BY c.nome
     ORDER BY total DESC
     LIMIT 5"
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Relatórios | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">

  <section class="login-card">

    <p class="eyebrow">RELATÓRIOS</p>

    <h1>Relatórios administrativos</h1>

    <p class="login-text">
      Acompanhe dados importantes sobre clientes, funcionários, serviços e faturamento.
    </p>

    <div class="dashboard-grid">

      <div class="dashboard-card">
        <span>Clientes cadastrados</span>
        <strong><?php echo $totalClientes; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Funcionários</span>
        <strong><?php echo $totalFuncionarios; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Serviços ativos</span>
        <strong><?php echo $totalServicos; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Total de agendamentos</span>
        <strong><?php echo $totalAgendamentos; ?></strong>
      </div>

      <div class="dashboard-card">
        <span>Faturamento concluído</span>
        <strong>
          R$ <?php echo number_format($faturamentoConcluido ?? 0, 2, ",", "."); ?>
        </strong>
      </div>

    </div>

    <h2>Serviços mais realizados</h2>

    <?php if ($servicosMaisFeitos->num_rows === 0): ?>
      <div class="login-error">
        Nenhum serviço concluído ainda.
      </div>
    <?php endif; ?>

    <?php while ($s = $servicosMaisFeitos->fetch_assoc()): ?>
      <div class="perfil-preview">
        <div>
          <strong><?php echo htmlspecialchars($s["servico"]); ?></strong>
          <p>Total realizado: <?php echo $s["total"]; ?></p>
        </div>
      </div>
    <?php endwhile; ?>

    <h2>Funcionários mais ativos</h2>

    <?php if ($funcionariosMaisAtivos->num_rows === 0): ?>
      <div class="login-error">
        Nenhum funcionário possui atendimentos concluídos ainda.
      </div>
    <?php endif; ?>

    <?php while ($f = $funcionariosMaisAtivos->fetch_assoc()): ?>
      <div class="perfil-preview">
        <div>
          <strong><?php echo htmlspecialchars($f["nome"]); ?></strong>
          <p>Atendimentos concluídos: <?php echo $f["total"]; ?></p>
        </div>
      </div>
    <?php endwhile; ?>

  </section>

</main>

</body>
</html>