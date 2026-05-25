<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$clienteLogado = isset($_SESSION["cliente_id"]);
$clienteNome = $_SESSION["cliente_nome"] ?? "";
$clienteFoto = $_SESSION["cliente_foto"] ?? "";
$clienteCargo = $_SESSION["cliente_cargo"] ?? "";
?>

<header class="site-header">

  <nav class="navbar">

    <a class="brand" href="index.php">
      Studio <span>Grife</span>
    </a>

    <div class="nav-links">

      <?php if (!$clienteLogado || $clienteCargo === "cliente"): ?>

        <a href="index.php#servicos">Serviços</a>
        <a href="index.php#equipe">Equipe</a>
        <a href="index.php#contato">Contato</a>

      <?php endif; ?>

      <?php if ($clienteLogado && $clienteCargo === "cliente"): ?>

        <a href="agendar.php">Agendar</a>

        <a href="meus_agendamentos.php">
          Meus agendamentos
        </a>

      <?php endif; ?>

      <?php if ($clienteLogado && $clienteCargo === "funcionario"): ?>

        <a href="meus_horarios.php">
          Meus horários
        </a>

      <?php endif; ?>

      <?php if ($clienteLogado && $clienteCargo === "admin"): ?>

        <a href="painel.php">Painel</a>
        <a href="agendamentos_admin.php">Agendamentos</a>
        <a href="funcionarios.php">Funcionários</a>
        <a href="servicos.php">Serviços</a>
        <a href="horarios.php">Horários</a>
        <a href="funcionario_servicos.php">Serviços por funcionário</a>
        <a href="relatorios.php">Relatórios</a>
        <a href="financeiro.php">Financeiro</a>

      <?php endif; ?>

    </div>

    <div class="nav-actions">

      <?php if ($clienteLogado): ?>

        <div class="profile-menu">

          <a class="profile-button" href="perfil.php">

            <?php if (!empty($clienteFoto)): ?>

              <img
                src="<?php echo htmlspecialchars($clienteFoto); ?>"
                alt="Foto de perfil"
              >

            <?php else: ?>

              <div class="profile-icon">
                <?php echo strtoupper(substr($clienteNome, 0, 1)); ?>
              </div>

            <?php endif; ?>

            <span class="profile-name">
              <?php echo htmlspecialchars($clienteNome); ?>
            </span>

          </a>

          <div class="profile-dropdown">

            <a href="perfil.php">
              Meu perfil
            </a>

            <a href="backend/logout.php">
              Sair da conta
            </a>

          </div>

        </div>

      <?php else: ?>

        <a class="nav-cta" href="cadastro.html">
          Cadastrar
        </a>

        <a class="nav-cta nav-cta-outline" href="login.php">
          Logar
        </a>

      <?php endif; ?>

    </div>

  </nav>

</header>