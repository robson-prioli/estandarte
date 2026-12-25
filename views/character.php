<?php

/**
 * @var string $house
 * @var string $houseName
 * @var \League\Plates\Template\Template $this
 * @var \Mvc\Entity\Character $character
 */

$this->layout('layout', ['class' => 'ficha ' . $house]);
?>

<nav class="casas" aria-label="Navegação">
  <a class="voltar" href="/house?h=<?= $this->e($house) ?>">Voltar para <?= $this->e($houseName) ?></a>
</nav>

<main class="ficha-corpo">
  <div class="moldura moldura-grande" data-inicial="<?= $this->e(mb_substr($character->name, 0, 1)) ?>">
    <?php if ($character->hasImage()): ?>
      <img src="<?= $this->e($character->image) ?>" alt="<?= $this->e($character->name) ?>">
    <?php endif; ?>
  </div>

  <div class="ficha-texto">
    <h1><?= $this->e($character->name) ?></h1>

    <dl class="dados">
      <div>
        <dt>Situação</dt>
        <dd><?= $this->e($character->isAlive()) ?></dd>
      </div>
      <div>
        <dt>Nascimento</dt>
        <dd><?= $this->e($character->isDateOfBirth()) ?></dd>
      </div>
      <div>
        <dt>Ascendência</dt>
        <dd><?= $this->e($character->getSpecies()) ?></dd>
      </div>
      <div>
        <dt>Patrono</dt>
        <dd><?= $this->e($character->getPatronus()) ?></dd>
      </div>
      <div>
        <dt>Olhos</dt>
        <dd><?= $this->e($character->getEyeColour()) ?></dd>
      </div>
      <div>
        <dt>Interpretado por</dt>
        <dd><?= $this->e($character->actor) ?></dd>
      </div>
    </dl>

    <?php if ($character->hasWand()): ?>
      <section class="varinha" style="--tamanho: <?= $this->e($character->wandLength) ?>">
        <h2>Varinha <?= $this->e($character->getWandWood()) ?></h2>
        <div class="varinha-desenho" aria-hidden="true"></div>
        <p><?= $this->e($character->getWandCore()) ?>, <?= $this->e($character->wandLength) ?> polegadas</p>
      </section>
    <?php endif; ?>
  </div>