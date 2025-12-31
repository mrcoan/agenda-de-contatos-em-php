<?php

include_once('data/contatos.php');
include_once('templates/header.php');

$msg = $_GET['msg'] ?? null;

?>

<div class="container">

    <?php if($msg === 'sucesso'): ?>
        <p class="msg-sucesso">Contato salvo com sucesso!</p>
    <?php endif; ?>

    <h2>Meus Contatos</h2>
    <hr>

    <section class="cards">

        <?php if (empty($contatos)): ?>
            <p>Não há contatos na agenda.</p>
        <?php else: ?>
            <?php foreach ($contatos as $contato): ?>
                <a href="<?= $BASE_URL ?>visualizar.php?id=<?= $contato['id'] ?>">
                    <article class="card">
                        <h3><?= $contato['nome'] ?> <?= $contato['sobrenome'] ?></h3>
                        <small><?= $contato['descricao'] ?></small>
                    </article>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>

    </section>

    <br>
    <small>Contatos salvos: <?= count($contatos) ?>.</small>

</div>

</body>

</html>