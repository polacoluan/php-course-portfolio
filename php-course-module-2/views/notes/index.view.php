<?php
$validacoes = flash()->get("validacoes");
?>

<div class="bg-base-300 rounded-l-box w-56 flex flex-col">
    <?php foreach ($notes as $key => $note): ?>
        <a
            href="/notes?id=<?= $note->id ?><?= isset($_GET["search"]) && "&search=" . request()->get("search", "")  ?>"
            class="block w-full p-4 hover:cursor-pointer hover:bg-base-200 border-b border-base-100
          <?= $key === 0 ? "rounded-tl-box" : "" ?>
          <?= $note->id === $selectedNote->id ? "bg-base-200" : "" ?>
          ">
            <?= $note->title ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="bg-base-200 rounded-r-box w-full p-10">
    <?php require base_path("views/partials/_mensagem.view.php"); ?>
    <form action="/notes/update" method="post" id="update-form">
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Título</legend>
            <input name="title" type="text" class="input w-full" value="<?= $selectedNote->title ?>" />
            <?php if (isset($validacoes["title"])): ?>
                <div class="label text-xs text-error"><?= $validacoes["title"][0] ?></div>
            <?php endif; ?>
        </fieldset>
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Sua nota</legend>
            <textarea name="note" class="textarea h-24 w-full" <?= !session()->get("show") ? "disabled" : "" ?>><?= $selectedNote->note()  ?></textarea>
            <?php if (isset($validacoes["note"])): ?>
                <div class="label text-xs text-error"><?= $validacoes["note"][0] ?></div>
            <?php endif; ?>
        </fieldset>
        <input name="id" type="hidden" value="<?= $selectedNote->id ?>" />
    </form>
    <div class="flex justify-between items-center">
        <form action="/notes/delete" method="post" id="delete-form">
            <input name="id" type="hidden" value="<?= $selectedNote->id ?>" />
            <button class="btn btn-error" type="submit" form="delete-form">Deletar</button>
        </form>
        <button class="btn btn-primary" type="submit" form="update-form" <?= !session()->get("show") ? "disabled" : "" ?>>Atualizar</button>
    </div>

</div>