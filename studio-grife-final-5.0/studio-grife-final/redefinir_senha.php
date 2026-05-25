<?php
$token = $_GET["token"] ?? "";

if (empty($token)) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Redefinir senha | Studio Grife</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main class="login-page">
  <section class="login-card">

    <p class="eyebrow">NOVA SENHA</p>

    <h1>Redefinir senha</h1>

    <?php if (isset($_GET["erro"])): ?>
      <div class="login-error">
        Link inválido ou expirado.
      </div>
    <?php endif; ?>

    <form action="backend/salvar_nova_senha.php" method="POST" class="login-form">

      <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

      <div class="form-group">
        <label for="senha">Nova senha</label>
        <input
          type="password"
          id="senha"
          name="senha"
          placeholder="Digite a nova senha"
          required
        >
      </div>

      <button type="submit" class="btn-submit">
        Salvar nova senha
      </button>

    </form>

  </section>
</main>

</body>
</html>