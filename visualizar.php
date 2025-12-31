<?php

include_once('data/contatos.php');
include_once('templates/header.php');

$id = $_GET['id'];
$contato_encontrado = buscarContatoPorId($contatos, $id);

$msg = $_GET['msg'] ?? null;

?>

<div class="container">

    <?php if ($msg === 'atualizado'): ?>
        <p class="msg-sucesso">Contato atualizado com sucesso!</p>
    <?php endif; ?>

    <h2>Visualizar Contato</h2>
    <hr>

    <?php if (!$contato_encontrado): ?>
        <p class="">Contato não encontrado.</p>
    <?php else: ?>
        <section class="card-info">

            <h3><?= $contato_encontrado['nome'] ?> <?= $contato_encontrado['sobrenome'] ?></h3>

            <div>
                <small><strong>ID:</strong> <?= $contato_encontrado['id'] ?></small>
                <small><strong>Descrição:</strong> <?= $contato_encontrado['descricao'] ?></small>
            </div>

            <div>
                <p><strong>Telefone:</strong> <?= $contato_encontrado['telefone'] ?></p>
                <p><strong>E-mail:</strong> <?= $contato_encontrado['email'] ?></p>
                <p><strong>Endereço:</strong> <?= $contato_encontrado['endereco'] ?></p>
            </div>

            <div class="acoes">
                <a href="<?= $BASE_URL ?>editar.php?id=<?= $contato_encontrado['id'] ?>" class="btn-editar">Editar</a>
                <a href="<?= $BASE_URL ?>excluir.php?id=<?= $contato_encontrado['id'] ?>"
                onclick="return confirm('Tem certeza que deseja excluir este contato?')"
                class="btn-excluir">Exluir</a>
            </div>

        </section>
    <?php endif; ?>

    <a href="<?= $BASE_URL ?>index.php" class="btn-voltar">Voltar</a>

</div>

</body>

</html>