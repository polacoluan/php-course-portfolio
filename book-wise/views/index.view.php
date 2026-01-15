<h1 class="font-bold text-lg">Explorar</h1>
<form class="w-1/4 flex space-x-2">
    <input
        type="text"
        name="pesquisar"
        id="search"
        placeholder="Pesquisar..."
        class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
    <button type="submit">Procurar</button>
</form>
<section class="grid grid-cols-3 gap-4 ">
    <?php foreach ($livros as $livro): ?>
        <div class="border-4 border-stone-800 bg-stone-900 p-2 rounded">
            <div class="flex">
                <div class="w-1/3">imagem</div>
                <div class="space-y-1">
                    <a href="/book-wise/livro?id=<?= $livro->id ?>" class="font-semibold hover:underline"><?= $livro->titulo ?></a>
                    <div class="text-xs italic"><?= $livro->autor ?></div>
                    <div class="text-xs italic">avaliacao</div>
                </div>
            </div>
            <div class="text-sm mt-2">
                <?= $livro->descricao ?>
            </div>
        </div>
    <?php endforeach; ?>
</section>