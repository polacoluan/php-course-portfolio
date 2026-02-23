<?php
$validacoes = flash()->get("validacoes");
?>

<div class="menu bg-base-300 rounded-l-box w-56">
    <div class="bg-base-200 p-4 w-full rounded-tl-box">+ Nova nota</div>
</div>
<div class="bg-base-200 rounded-r-box w-full p-10">
    <form action="/notes/store" method="post">
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Título</legend>
            <input name="title" type="text" class="input w-full" />
            <?php if (isset($validacoes["title"])): ?>
                <div class="label text-xs text-error"><?= $validacoes["title"][0] ?></div>
            <?php endif; ?>
        </fieldset>
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Sua nota</legend>
            <textarea name="note" class="textarea h-24 w-full"></textarea>
            <?php if (isset($validacoes["note"])): ?>
                <div class="label text-xs text-error"><?= $validacoes["note"][0] ?></div>
            <?php endif; ?>
        </fieldset>
        <div class="flex justify-end items-center">
            <button class="btn btn-primary">Salvar</button>
        </div>
    </form>
</div>