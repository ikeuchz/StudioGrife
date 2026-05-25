<?php
session_start();
require_once "backend/conexao.php";

if (!isset($_SESSION["cliente_id"]) || $_SESSION["cliente_cargo"] !== "admin") {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"] ?? "";

if (empty($id)) {
    header("Location: servicos.php");
    exit;
}

$sql = $conn->prepare(
    "SELECT id, nome, preco, duracao_minutos
     FROM servicos
     WHERE id = ?
     AND ativo = 1"
);

$sql->bind_param("i", $id);
$sql->execute();

$servico = $sql->get_result()->fetch_assoc();

if (!$servico) {
    header("Location: servicos.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $preco = $_POST["preco"] ?? "";
    $duracao = $_POST["duracao_minutos"] ?? "";

    if (empty($nome) || empty($preco) || empty($duracao)) {
        $mensagem = "Preencha todos os campos.";
    } else {
        $update = $conn->prepare(
            "UPDATE servicos
             SET nome = ?,
                 preco = ?,
                 duracao_minutos = ?
             WHERE id = ?"
        );

        $update->bind_param("sdii", $nome, $preco, $duracao, $id);

        if ($update->execute()) {
            header("Location: servicos.php?editado=1");
            exit;
        } else {
            $mensagem = "Erro ao modificar serviço.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Modificar serviço | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">ADMINISTRAÇÃO</p>

    <h1>Modificar serviço</h1>

    <p class="login-text">
      Altere o nome, preço ou duração do serviço.
    </p>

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
          value="<?php echo htmlspecialchars($servico["nome"]); ?>"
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
          value="<?php echo htmlspecialchars($servico["preco"]); ?>"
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
          value="<?php echo htmlspecialchars($servico["duracao_minutos"]); ?>"
          required
        >
      </div>

      <button type="submit" class="btn-submit">
        Salvar alterações
      </button>

      <a class="mini-action" href="servicos.php">
        Voltar
      </a>

    </form>

  </section>
</main>

</body>
</html>