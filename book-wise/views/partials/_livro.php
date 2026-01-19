<div class="border-4 border-stone-800 bg-stone-900 p-2 rounded">
    <div class="flex gap-2">
        <div class="w-1/3">
            <img src="<?= str_replace("app/", "", $livro->imagem) ?>" class="w-40 rounded">
        </div>
        <div class="flex flex-col gap-1">
            <a href="/book-wise/livro?id=<?= $livro->id ?>" class="font-semibold hover:underline"><?= $livro->titulo ?></a>
            <div class="text-xs italic"><?= $livro->autor ?></div>
            <div class="text-xs italic"><?= $livro->nota_avaliacao ?> (<?= $livro->count_avaliacoes ?> Avaliações)</div>
        </div>
    </div>
    <div class="text-sm mt-2">
        <?= $livro->descricao ?>
    </div>
</div>