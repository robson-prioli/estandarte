<?php
/**
 * @var string $house
 * @var \League\Plates\Template\Template $this
 * @var \Mvc\Entity\Character $character
 */
?>
<li data-type="<?= $this->e($character->tipo) ?>" data-name="<?= $this->e(mb_strtolower($character->name)) ?>">
    <a class="retrato" href="/character?id=<?= $this->e($character->id) ?>&h=<?= $house ?>">
        <span class="moldura" data-inicial="<?= $this->e(mb_substr($character->name, 0, 1)) ?>">
            <?php if ($character->hasImage()): ?>
                <img src="<?= $this->e($character->image) ?>" alt="">
            <?php endif ?>
        </span>
        <span class="retrato-nome"><?= $this->e($character->name) ?></span>
    </a>
</li>