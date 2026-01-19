<h2>Meus Livros</h2>
<div class="grid grid-cols-4 gap-4">
    <div class="col-span-3 flex flex-col gap-4">
        <?php foreach ($livros as $livro): ?>
            <?php require __DIR__ . "/partials/_livro.php" ?>
        <?php endforeach; ?>
    </div>
</div>
<?php if (auth()): ?>
    <div class="border border-stone-700 rounded">
        <h1 class="font-bold text-stone-400 border-b border-stone px-4 py-2">Criar Livro</h1>
        <form class="p-4 space-y-4" method="post" action="/book-wise/livro-criar" enctype="multipart/form-data">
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
                <span class="text-stone-400  mb-1">Titulo</span>
                <input
                    name="titulo"
                    id="titulo"
                    type="text"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Autor</span>
                <input
                    name="autor"
                    id="autor"
                    type="text"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Descricao</span>
                <textarea
                    name="descricao"
                    id="descricao"
                    type="test"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full"></textarea>
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Imagem</span>
                <input
                    name="imagem"
                    id="imagem"
                    type="file"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>

            <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-1 py-2 rounded-md border-2 hover:bg-stone-800">Salvar</button>
        </form>
    </div>
<?php endif; ?>
</div>