<?php
include_once('config/url.php');
include_once('config/helpers.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= $BASE_URL ?>css/style.css">

    <title>Agenda em PHP</title>
</head>

<body>

    <header>
        <img src="<?= $BASE_URL ?>assets/img/logo.png" alt="Agenda de Contatos Logomarca">
        <h1>Agenda em PHP</h1>

        <nav id="navbar">
            <a href="<?= $BASE_URL ?>index.php"><img src="<?= $BASE_URL ?>/assets/img/icons/contact.png" alt="Meus Contatos" title="Meus Contatos"></a>
            <a href="<?= $BASE_URL ?>criar.php"><img src="<?= $BASE_URL ?>/assets/img/icons/add.png" alt="Adicionar Contato" title="Novo Contato"></a>
        </nav>

    </header>