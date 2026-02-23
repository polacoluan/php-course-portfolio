<?php
$validacoes = flash()->get("validacoes");
?>

<div class="grid grid-cols-2">
    <div class="hero min-h-screen flex ml-40">
        <div class="hero-content -mt-20">
            <div>
                <p class="py-2">
                    Bem vindo ao
                </p>
                <h1 class="text-5xl font-bold">LockBox!</h1>
                <p class="pt-2 pb-4 text-xl">
                    Onde você guarda tudo com segurança!
                </p>
            </div>
        </div>
    </div>
    <div class="bg-white hero mr-40 min-h-screen text-black">
        <div class="hero-content -mt-20">
            <form method="post" action="/login">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">Faça seu login</div>
                        <?php require base_path("views/partials/_mensagem.view.php"); ?>
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend text-black">Email</legend>
                            <input type="email" name="email" class="input bg-white" value="<?= old("email") ?>" />
                            <?php if (isset($validacoes["email"])): ?>
                                <div class="label text-xs text-error"><?= $validacoes["email"][0] ?></div>
                            <?php endif; ?>
                        </fieldset>
                        <fieldset class="fieldset">
                            <legend class="fieldset-legend text-black">Senha</legend>
                            <input type="password" name="password" class="input bg-white" />
                            <?php if (isset($validacoes["password"])): ?>
                                <div class="label text-xs text-error"><?= $validacoes["password"][0] ?></div>
                            <?php endif; ?>
                        </fieldset>
                        <div class="card-actions ">
                            <button class="btn btn-primary btn-block">Login</button>
                            <a href="/register" class="btn btn-link">Quero me registrar</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>