<?php require __DIR__ . "/partials/_livro.php" ?>
<h2>Avaliações</h2>
<div class="grid grid-cols-4 gap-4">
    <div class="col-span-3 grid gap-4">
        <?php foreach ($avaliacoes as $avaliacao): ?>
            <div class="border border-stone-700 rounded p-2">
                <?= $avaliacao->nota ?></br><?= $avaliacao->avaliacao ?>
            </div>

        <?php endforeach; ?>
    </div>

    <?php if (auth()): ?>
        <div class="border border-stone-700 rounded">
            <h1 class="font-bold text-stone-400 border-b border-stone px-4 py-2">Avaliar</h1>
            <form class="p-4 space-y-4" method="post" action="/book-wise/avaliacao-criar">
                <?php if ($validacoes = flash()->get("validacoes")): ?>
                    <div class="border-red-800 bg-red-900 text-red-400 px-1 py-2 rounded-md border-2 text-sm font-bold">
                        <ul>
                            <li>Erros de validações</li>
                            <?php foreach ($validacoes as $value): ?>
                                <li><?= $value ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <div class="flex flex-col">
                    <input name="livro_id" value="<?= $livro->id ?>" type="hidden" />
                    <span class="text-stone-400  mb-1">Avaliação</span>
                    <textarea
                        name="avaliacao"
                        id="avaliacao"
                        type="test"
                        class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full"></textarea>
                </div>
                <div class="flex flex-col">
                    <span class="text-stone-400  mb-1">Nota</span>
                    <select
                        name="nota"
                        id="nota"
                        class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </div>
                <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-1 py-2 rounded-md border-2 hover:bg-stone-800">Salvar</button>
            </form>
        </div>
    <?php endif; ?>
</div>