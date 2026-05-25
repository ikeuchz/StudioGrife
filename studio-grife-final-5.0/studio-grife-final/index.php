<?php
session_start();

$clienteLogado = isset($_SESSION["cliente_id"]);
$clienteNome = $_SESSION["cliente_nome"] ?? "";
$clienteFoto = $_SESSION["cliente_foto"] ?? "";
$clienteCargo = $_SESSION["cliente_cargo"] ?? "cliente";
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Studio Grife</title>

  <meta
    name="description"
    content="Studio Grife - salão feminino especializado em cabelo, maquiagem, unhas e produções especiais."
  >

  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<?php include "includes/header.php"; ?>

<main>

  <!-- HERO -->

  <section id="inicio" class="hero">

    <div class="hero-content reveal">

      <p class="eyebrow">
        SALÃO PREMIUM EM BRAGANÇA PAULISTA
      </p>

      <h1>
        Studio<br>
        Grife
      </h1>

      <p class="hero-text">
        Cabelo, unhas, cílios e maquiagem em um ambiente moderno,
        elegante e preparado para um atendimento impecável.
      </p>

      <div class="hero-actions">

        <?php if ($clienteLogado && $clienteCargo === "cliente"): ?>

          <a class="btn btn-primary" href="agendar.php">
            Agendar horário
          </a>

        <?php elseif (!$clienteLogado): ?>

          <a class="btn btn-primary" href="login.php">
            Agendar horário
          </a>

        <?php endif; ?>

      </div>

      <div class="quick-info">

        <span>
          Terça a sábado · 08h às 20h
        </span>

        <span>
          Atendimento feminino
        </span>

        <span>
          Serviços personalizados
        </span>

      </div>

    </div>

    <div class="hero-panel reveal">

      <div class="panel-line"></div>

      <div class="panel-card">

        <p>
          Atendimento organizado
        </p>

        <h2>
          Profissionais preparados para cuidar do seu visual.
        </h2>

        <span>
          Experiência moderna, confortável e personalizada.
        </span>

      </div>

    </div>

  </section>

  <!-- APRESENTAÇÃO -->

  <section class="intro reveal">

    <p class="eyebrow">
      Apresentação
    </p>

    <h2>
      Beleza, autoestima e atendimento profissional.
    </h2>

    <p>
      O Studio Grife oferece serviços femininos especializados em cabelo,
      maquiagem, unhas e produções para ocasiões especiais, utilizando um
      sistema moderno de agendamento digital.
    </p>

  </section>

  <!-- SERVIÇOS -->

  <section id="servicos" class="section band">

    <div class="section-heading reveal">

      <p class="eyebrow">
        Serviços
      </p>

      <h2>
        Principais cuidados
      </h2>

    </div>

    <div class="cards-grid">

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Corte Feminino</h3>
        <p>Corte profissional feminino com acabamento sofisticado.</p>
        <strong>R$ 100</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Lavar</h3>
        <p>Lavagem profissional com produtos de qualidade.</p>
        <strong>R$ 35</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Escovar</h3>
        <p>Escova modelada com brilho e finalização elegante.</p>
        <strong>R$ 70</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Coloração</h3>
        <p>Coloração completa com técnica profissional.</p>
        <strong>R$ 250</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Luzes</h3>
        <p>Iluminação capilar personalizada para realçar o visual.</p>
        <strong>R$ 750</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Progressiva</h3>
        <p>Tratamento para alinhamento dos fios e redução de volume.</p>
        <strong>R$ 300</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Realinhamento</h3>
        <p>Alinhamento capilar para fios mais disciplinados.</p>
        <strong>R$ 300</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Penteado</h3>
        <p>Penteados para festas, eventos e ocasiões especiais.</p>
        <strong>R$ 200</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Noiva</h3>
        <p>Produção especial para noivas com acabamento premium.</p>
        <strong>R$ 900</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Maquiagem com cílios</h3>
        <p>Maquiagem profissional com aplicação de cílios.</p>
        <strong>R$ 250</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Maquiagem sem cílios</h3>
        <p>Maquiagem profissional para eventos especiais.</p>
        <strong>R$ 200</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Mão</h3>
        <p>Manicure com cuidado, higiene e acabamento refinado.</p>
        <strong>R$ 45</strong>
      </div>

      <div class="service-card reveal">
        <span>✦</span>
        <h3>Pé</h3>
        <p>Pedicure profissional com acabamento delicado.</p>
        <strong>R$ 40</strong>
      </div>

    </div>

  </section>

  <!-- EQUIPE -->

  <section id="equipe" class="section team-section reveal">

    <p class="eyebrow">
      Equipe
    </p>

    <h2>
      Profissionais disponíveis
    </h2>

    <div class="team-grid">

      <div>
        <strong>3 Cabeleireiros</strong>
        <span>
          Cortes, coloração, luzes e progressiva.
        </span>
      </div>

      <div>
        <strong>2 Manicures</strong>
        <span>
          Atendimento especializado para mãos e pés.
        </span>
      </div>

      <div>
        <strong>1 Maquiadora</strong>
        <span>
          Produções profissionais para eventos e noivas.
        </span>
      </div>

    </div>

  </section>

  <!-- CONTATO -->

  <section id="contato" class="section contact band">

    <div class="contact-info reveal">

      <p class="eyebrow">
        Contato
      </p>

      <h2>
        Fale com o Studio Grife
      </h2>

      <p>
        R. Vitório Panúncio, 988 -
        Jardim Sevilha,
        Bragança Paulista - SP
      </p>

      <p>
        Funcionamento:
        terça a sábado,
        das 08h às 20h
      </p>

      <p>
        Instagram:
        @studiogrifeoficial
      </p>

    </div>

    <iframe
      class="map reveal"
      title="Mapa do Studio Grife"
      loading="lazy"
      src="https://www.google.com/maps?q=R.%20Vit%C3%B3rio%20Pan%C3%BAncio%2C%20988%20-%20Jardim%20Sevilha%2C%20Bragan%C3%A7a%20Paulista%20-%20SP&output=embed"
    ></iframe>

  </section>

</main>

<footer class="footer">

  © 2026 Studio Grife ·
  Beleza feminina com atendimento profissional.

</footer>

<script src="assets/js/script.js"></script>

</body>
</html>