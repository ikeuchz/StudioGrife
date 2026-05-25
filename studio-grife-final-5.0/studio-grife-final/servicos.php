<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "admin") {
    header("Location: index.php");
    exit;
}

if (isset($_GET["excluir"])) {
    $id = $_GET["excluir"];

    $sql = $conn->prepare(
        "UPDATE servicos
         SET ativo = 0
         WHERE id = ?"
    );

    $sql->bind_param("i", $id);
    $sql->execute();

    header("Location: servicos.php?excluido=1");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $preco = $_POST["preco"] ?? "";
    $duracao = $_POST["duracao_minutos"] ?? 30;

    if (empty($nome) || empty($preco) || empty($duracao)) {
        $mensagem = "Preencha todos os campos.";
    } else {
        $sql = $conn->prepare(
            "INSERT INTO servicos
            (nome, preco, duracao_minutos, ativo)
            VALUES (?, ?, ?, 1)"
        );

        $sql->bind_param("sdi", $nome, $preco, $duracao);

        if ($sql->execute()) {
            header("Location: servicos.php?sucesso=1");
            exit;
        } else {
            $mensagem = "Erro ao cadastrar serviço.";
        }
    }
}

$servicos = $conn->query(
    "SELECT id, nome, preco, duracao_minutos, ativo
     FROM servicos
     WHERE ativo = 1
     ORDER BY nome"
);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Serviços | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">ADMINISTRAÇÃO</p>

    <h1>Serviços</h1>

    <p class="login-text">
      Cadastre, edite ou exclua os serviços disponíveis no Studio Grife.
    </p>

    <?php if (isset($_GET["sucesso"])): ?>
      <div class="login-success">
        Serviço cadastrado com sucesso.
      </div>
    <?php endif; ?>

    <?php if (isset($_GET["excluido"])): ?>
      <div class="login-success">
        Serviço excluído com sucesso.
      </div>
    <?php endif; ?>

    <?php if (!empty($mensagem)): ?>
      <div class="login-error">
        <?php echo htmlspecialchars($mensagem); ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="login-form">

      <div class="form-group">
        <label for="nome">Nome do serviço</label>

        <input
          type="text"
          name="nome"
          id="nome"
          placeholder="Ex: Corte Feminino"
          required
        >
      </div>

      <div class="form-group">
        <label for="preco">Preço</label>

        <input
          type="number"
          name="preco"
          id="preco"
          step="0.01"
          min="0"
          placeholder="Ex: 100.00"
          required
        >
      </div>

      <div class="form-group">
        <label for="duracao_minutos">Duração em minutos</label>

        <input
          type="number"
          name="duracao_minutos"
          id="duracao_minutos"
          min="1"
          value="30"
          required
        >
      </div>

      <button type="submit" class="btn-submit">
        Cadastrar serviço
      </button>

    </form>

    <h2>Serviços cadastrados</h2>

    <?php if ($servicos->num_rows === 0): ?>
      <div class="login-error">
        Nenhum serviço cadastrado.
      </div>
    <?php endif; ?>

    <?php while ($s = $servicos->fetch_assoc()): ?>

      <div class="perfil-preview">

        <div>
          <strong>
            <?php echo htmlspecialchars($s["nome"]); ?>
          </strong>

          <p>
            Preço:
            R$ <?php echo number_format($s["preco"], 2, ",", "."); ?>
          </p>

          <p>
            Duração:
            <?php echo htmlspecialchars($s["duracao_minutos"]); ?> minutos
          </p>
        </div>

        <div class="admin-actions">

          <a
            class="mini-action"
            href="editar_servico.php?id=<?php echo $s["id"]; ?>"
          >
            Modificar
          </a>

          <a
            class="mini-action danger"
            href="servicos.php?excluir=<?php echo $s["id"]; ?>"
            onclick="return confirm('Deseja excluir este serviço?')"
          >
            Excluir
          </a>

        </div>

      </div>

    <?php endwhile; ?>

  </section>
</main>

</body>
</html>