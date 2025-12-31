<?php

include_once('data/contatos.php');
include_once('templates/header.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];
    $descricao = $_POST['descricao'];

    header("Location: index.php?msg=sucesso");
    exit();    
}

?>

<div class="container">

    <h2>Novo Contato</h2>

    <form action="" method="post" class="criar-contato">
        <label for="nome">Nome: * </label>
        <input type="text" name="nome" placeholder="Nome" required>
        
        <label for="sobrenome">Sobrenome: </label>
        <input type="text" name="sobrenome" placeholder="Sobrenome">
        
        <label for="telefone">Telefone: * </label>
        <input type="tel" name="telefone" placeholder="Telefone" required>
        
        <label for="email">E-mail: * </label>
        <input type="mail" name="email" placeholder="E-mail" required>
        
        <label for="endereco">Endereço: </label>
        <input type="text" name="endereco" placeholder="Endereço completo">
        
        <label for="descricao">Descrição: </label>
        <textarea name="descricao" id="" placeholder="Breve descrição"></textarea>

        <small>* informações obrigatórias.</small>

        <button type="submit" class="btn-form">Salvar</button>
    </form>

    <a href="<?= $BASE_URL ?>index.php" class="btn-voltar">Voltar</a>

</div>

</body>

</html>