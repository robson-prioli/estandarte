<?php

/** @var \League\Plates\Template\Template $this */
/** @var string $retryUrl */

$this->layout('layout', ['class' => 'erro', 'title' => 'Os estandartes caíram']);
?>

<div class="varao-torto" aria-hidden="true">
    <span class="gryffindor"></span>
    <span class="slytherin"></span>
    <span class="ravenclaw"></span>
    <span class="hufflepuff"></span>
</div>

<main class="erro-texto">
    <h1>Os estandartes caíram</h1>
    <?php if (!empty($message)): ?>
        <p><?= $this->e($message) ?></p>
    <?php else: ?>
        <p>O serviço que traz os personagens não respondeu. Ele pode levar até um minuto para voltar. Espere um pouco e tente de novo.</p>
    <?php endif; ?>
    <div class="erro-acoes">
        <a class="botao" href="<?= $this->e($retryUrl ?? '/') ?>">Tentar de novo</a>
        <a href="/">Voltar ao início</a>
    </div>
</main>