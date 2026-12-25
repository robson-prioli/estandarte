<?php $this->layout('layout'); ?>

<header class="topo">
    <h1>Escolha uma casa</h1>
    <form class="busca" action="/character" method="get" role="search">
        <label class="oculto" for="search">Buscar personagem</label>
        <input id="search" name="search" type="search" placeholder="Buscar personagem">
        <button>Buscar</button>
    </form>
</header>

<main class="estandartes">
    <a class="estandarte gryffindor" href="/house?h=gryffindor">
        <span class="estandarte-nome">Grifinória</span>
    </a>
    <a class="estandarte slytherin" href="/house?h=slytherin">
        <span class="estandarte-nome">Sonserina</span>
    </a>
    <a class="estandarte ravenclaw" href="/house?h=ravenclaw">
        <span class="estandarte-nome">Corvinal</span>
    </a>
    <a class="estandarte hufflepuff" href="/house?h=hufflepuff">
        <span class="estandarte-nome">Lufa-Lufa</span>
    </a>
</main>

<footer class="rodape">
    <a href="/house?h=sem-casa">Personagens sem casa</a>
    <span>Projeto de fã, sem vínculo oficial</span>
</footer>