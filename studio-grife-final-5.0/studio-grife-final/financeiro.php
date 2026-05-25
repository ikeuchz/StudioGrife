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

$faturamentoTotal = $conn->query(
    "SELECT SUM(valor_total) AS total
     FROM agendamentos
     WHERE status = 'concluido'"
)->fetch_assoc()["total"];

$totalServicos = $conn->query(
    "SELECT COUNT(*) AS total
     FROM agendamentos
     WHERE status = 'concluido'"
)->fetch_assoc()["total"];

$ticketMedio = 0;

if ($totalServicos > 0) {
    $ticketMedio = $faturamentoTotal / $totalServicos;
}

$faturamentoFuncionarios = $conn->query(
    "SELECT 
        c.nome,
        COUNT(*) AS atendimentos,
        SUM(a.valor_total) AS faturamento
     FROM agendamentos a
     INNER JOIN clientes c ON c.id = a.funcionario_id
     WHERE a.status = 'concluido'
     GROUP BY c.nome
     ORDER BY faturamento DESC"
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Financeiro | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">

  <section class="login-card">

    <p class="eyebrow">FINANCEIRO</p>

    <h1>Controle financeiro</h1>

    <p class="login-text">
      Acompanhe o faturamento do salão e desempenho dos profissionais.
    </p>

    <div class="dashboard-grid">

      <div class="dashboard-card">
        <span>Faturamento total</span>

        <strong>
          R$ <?php echo number_format($faturamentoTotal ?? 0, 2, ",", "."); ?>
        </strong>
      </div>

      <div class="dashboard-card">
        <span>Atendimentos concluídos</span>

        <strong>
          <?php echo $totalServicos; ?>
        </strong>
      </div>

      <div class="dashboard-card">
        <span>Ticket médio</span>

        <strong>
          R$ <?php echo number_format($ticketMedio ?? 0, 2, ",", "."); ?>
        </strong>
      </div>

    </div>

    <h2>Faturamento por funcionário</h2>

    <?php if ($faturamentoFuncionarios->num_rows === 0): ?>

      <div class="login-error">
        Nenhum faturamento encontrado.
      </div>

    <?php endif; ?>

    <?php while ($f = $faturamentoFuncionarios->fetch_assoc()): ?>

      <div class="perfil-preview">

        <div>

          <strong>
            <?php echo htmlspecialchars($f["nome"]); ?>
          </strong>

          <p>
            Atendimentos:
            <?php echo $f["atendimentos"]; ?>
          </p>

          <p>
            Faturamento:
            R$ <?php echo number_format($f["faturamento"], 2, ",", "."); ?>
          </p>

        </div>

      </div>

    <?php endwhile; ?>

  </section>

</main>

</body>
</html>