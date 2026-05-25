<?php
session_start();

require_once "conexao.php";

$base_url = dirname($_SERVER["SCRIPT_NAME"], 2);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $login = trim($_POST["login"] ?? "");
    $senha = trim($_POST["senha"] ?? "");

    if (empty($login) || empty($senha)) {
        header("Location: " . $base_url . "/login.php?erro=1");
        exit;
    }

    $sql = $conn->prepare(
        "SELECT id, nome, email, telefone, senha, foto, cargo
         FROM clientes
         WHERE email = ? OR telefone = ?"
    );

    $sql->bind_param("ss", $login, $login);
    $sql->execute();

    $resultado = $sql->get_result();

    if ($resultado->num_rows === 0) {
        header("Location: " . $base_url . "/login.php?erro=1");
        exit;
    }

    $cliente = $resultado->fetch_assoc();

    if (!password_verify($senha, $cliente["senha"])) {
        header("Location: " . $base_url . "/login.php?erro=1");
        exit;
    }

    $_SESSION["cliente_id"] = $cliente["id"];
    $_SESSION["cliente_nome"] = $cliente["nome"];
    $_SESSION["cliente_email"] = $cliente["email"];
    $_SESSION["cliente_telefone"] = $cliente["telefone"];
    $_SESSION["cliente_foto"] = $cliente["foto"];
    $_SESSION["cliente_cargo"] = $cliente["cargo"];

    header("Location: " . $base_url . "/index.php");
    exit;
}
?>