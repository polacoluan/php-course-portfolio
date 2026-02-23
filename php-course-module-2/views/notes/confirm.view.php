<?php
$validacoes = flash()->get("validacoes");
?>


<div class="bg-base-300 rounded-box w-full flex flex-col items-center text-3xl font-bold pt-20">
    <form action="/show" method="post" class="max-w-md flex flex-col gap-4">
        <div class="text-center">Digite sua senha novamente para começar a ver todas as suas notas descriptografadas.</div>
        <fieldset class="fieldset">
            <legend class="fieldset-legend">Senha</legend>
            <input type="password" name="password" class="input bg-white text-black" />
            <?php if (isset($validacoes["password"])): ?>
                <div class="label text-xs text-error"><?= $validacoes["password"][0] ?></div>
            <?php endif; ?>
        </fieldset>
        <button class="btn btn-primary">Abrir Minhas Notas</button>
    </form>
</div>