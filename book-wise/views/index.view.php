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
        <?php require __DIR__ . "/partials/_livro.php" ?>
    <?php endforeach; ?>
</section>