<?php

include_once('data/contatos.php');
include_once('templates/header.php');

$id = $_GET['id'];

$contato_encontrado = buscarContatoPorId($contatos, $id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $endereco = $_POST['endereco'];
    $descricao = $_POST['descricao'];

    header("Location: visualizar.php?id=" . $id . "&msg=atualizado");
    exit();
}

?>

<div class="container">

    <h2>Editar Contato</h2>

    <?php if (!$contato_encontrado): ?>
        <p>Contato não encontrado.</p>
    <?php else: ?>
        <form action="" method="post" class="editar-contato">
            <label for="nome">Nome: * </label>
            <input type="text" name="nome" value="<?= $contato_encontrado['nome'] ?>" required>

            <label for="sobrenome">Sobrenome: </label>
            <input type="text" name="sobrenome" value="<?= $contato_encontrado['sobrenome'] ?>">

            <label for="telefone">Telefone: * </label>
            <input type="text" name="telefone" value="<?= $contato_encontrado['telefone'] ?>" required>

            <label for="email">E-mail: * </label>
            <input type="text" name="email" value="<?= $contato_encontrado['email'] ?>" required>

            <label for="endereco">Endereço: </label>
            <input type="text" name="endereco" value="<?= $contato_encontrado['endereco'] ?>">

            <label for="descricao">Descrição: </label>
            <textarea name="descricao" id=""><?= $contato_encontrado['descricao'] ?></textarea>

            <small>* informações obrigatórias.</small>

            <button type="submit" class="btn-form">Atualizar</button>
        </form>
    <?php endif; ?>

    <a href="<?= $BASE_URL ?>index.php" class="btn-voltar">Voltar</a>

</div>

</body>

</html>