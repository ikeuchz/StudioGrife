<?php
session_start();

require_once "conexao.php";

if (!isset($_SESSION["cliente_id"])) {
    header("Location: ../login.php?precisa_login=1");
    exit;
}

$id = $_SESSION["cliente_id"];

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$senha = trim($_POST["senha"] ?? "");

if (empty($nome) || empty($email) || empty($telefone)) {
    header("Location: ../perfil.php?erro=1");
    exit;
}

$fotoCaminho = $_SESSION["cliente_foto"] ?? "";

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === UPLOAD_ERR_OK) {

    $pastaServidor = __DIR__ . "/../assets/uploads/";

    if (!is_dir($pastaServidor)) {
        mkdir($pastaServidor, 0777, true);
    }

    $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    $permitidas = ["jpg", "jpeg", "png", "webp"];

    if (!in_array($extensao, $permitidas)) {
        header("Location: ../perfil.php?erro=1");
        exit;
    }

    $nomeArquivo = "perfil_" . $id . "_" . time() . "." . $extensao;
    $destinoServidor = $pastaServidor . $nomeArquivo;

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $destinoServidor)) {
        $fotoCaminho = "assets/uploads/" . $nomeArquivo;
    } else {
        header("Location: ../perfil.php?erro=1");
        exit;
    }
}

if (!empty($senha)) {

    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = $conn->prepare(
        "UPDATE clientes
         SET nome = ?, email = ?, telefone = ?, senha = ?, foto = ?
         WHERE id = ?"
    );

    $sql->bind_param("sssssi", $nome, $email, $telefone, $senhaHash, $fotoCaminho, $id);

} else {

    $sql = $conn->prepare(
        "UPDATE clientes
         SET nome = ?, email = ?, telefone = ?, foto = ?
         WHERE id = ?"
    );

    $sql->bind_param("ssssi", $nome, $email, $telefone, $fotoCaminho, $id);
}

if ($sql->execute()) {

    $_SESSION["cliente_nome"] = $nome;
    $_SESSION["cliente_email"] = $email;
    $_SESSION["cliente_telefone"] = $telefone;
    $_SESSION["cliente_foto"] = $fotoCaminho;

    header("Location: ../perfil.php?sucesso=1");
    exit;

} else {
    header("Location: ../perfil.php?erro=1");
    exit;
}
?>