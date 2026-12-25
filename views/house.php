<?php

/** 
 * @var string $class
 * @var string $houseName
 * @var string $currentHouse
 */

$this->layout('layout', [
  'class'        => $class,
  'currentHouse' => $currentHouse,
  'houseName'    => $houseName,
]);
?>

<nav class="casas" aria-label="Casas">
  <a class="voltar" href="/">Voltar</a>
  <a class="gryffindor" href="/house?h=gryffindor" <?= $currentHouse === 'gryffindor' ? 'aria-current="page"' : '' ?>>Grifinória</a>
  <a class="slytherin" href="/house?h=slytherin" <?= $currentHouse === 'slytherin' ? 'aria-current="page"' : '' ?>>Sonserina</a>
  <a class="ravenclaw" href="/house?h=ravenclaw" <?= $currentHouse === 'ravenclaw' ? 'aria-current="page"' : '' ?>>Corvinal</a>
  <a class="hufflepuff" href="/house?h=hufflepuff" <?= $currentHouse === 'hufflepuff' ? 'aria-current="page"' : '' ?>>Lufa-Lufa</a>
</nav>

<header class="casa-topo">
  <h1><?= $houseName ?></h1>
  <form class="filtros" method="get">
    <div class="opcoes" role="group" aria-label="Mostrar">
      <label><input type="radio" name="tipo" value="" checked> Todos</label>
      <label><input type="radio" name="tipo" value="alunos"> Alunos</label>
      <label><input type="radio" name="tipo" value="equipe"> Equipe</label>
    </div>
    <div class="busca">
      <label class="oculto" for="q">Buscar nesta casa</label>
      <input id="q" name="q" type="search" placeholder="Buscar nesta casa">
      <button>Buscar</button>
    </div>
  </form>
</header>

<main>
  <?php if (!empty($characters)): ?>
    <ul class="retratos">
      <?php
      foreach ($characters as $character):
        if ($character->hasImage()):
          $this->insert('partials/character-card', ['character' => $character, 'house' => $currentHouse]);
        endif;
      endforeach;
      ?>
    </ul>
  <?php else: ?>
    <p class="vazio">Nenhum personagem encontrado.</p>
  <?php endif ?>

  <?php if (!empty($characters)): ?>
    <ul class="nomes">
      <?php
      foreach ($characters as $character):
        if (!$character->hasImage()):
          $name = $this->e(mb_strtolower($character->name));
          echo "<li data-name=\"{$name}\" data-type=\"{$this->e($character->tipo)}\"><a href=\"/character?id={$this->e($character->id)}&h={$this->e($currentHouse)}\">{$this->e($character->name)}</a></li>";
        endif;
      endforeach;
      ?>
    </ul>
  <?php endif ?>

  <p class="vazio" id="sem-resultado" hidden="true">Ninguém com esse nome por aqui. Tente só o primeiro nome.</p>
</main>