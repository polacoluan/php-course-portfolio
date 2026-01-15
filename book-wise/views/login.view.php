<div class="mt-6 grid grid-cols-2 gap-2">
    <div class="border border-stone-700 rounded">
        <h1 class="font-bold text-stone-400 border-b border-stone px-4 py-2">Login</h1>
        <form class="p-4 space-y-4" method="post" action="login">
            <?php if ($validacoes = flash()->get("validacoes_login")): ?>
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
                <span class="text-stone-400  mb-1">Email</span>
                <input
                    name="email"
                    id="email"
                    type="email"
                    placeholder="email@email.com"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Senha</span>
                <input
                    name="senha"
                    id="senha"
                    type="password"
                    placeholder="********"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-1 py-2 rounded-md border-2 hover:bg-stone-800">Logar</button>
        </form>
    </div>
    <div class="border border-stone-700 rounded">
        <h1 class="font-bold text-stone-400 border-b border-stone px-4 py-2">Registro</h1>
        <form class="p-4 space-y-4" method="post" action="registrar">
            <?php if ($validacoes = flash()->get("validacoes_registrar")): ?>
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
                <span class="text-stone-400  mb-1">Nome</span>
                <input
                    type="text"
                    name="nome"
                    id="nome"
                    placeholder="Luan de Carvalho..."
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Email</span>
                <input
                    name="email"
                    id="email"
                    type="email"
                    placeholder="email@email.com"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Confirme seu email</span>
                <input
                    name="email_confirmacao"
                    id="email_confirmacao"
                    type="email"
                    placeholder="email@email.com"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <div class="flex flex-col">
                <span class="text-stone-400  mb-1">Senha</span>
                <input
                    name="senha"
                    id="senha"
                    type="password"
                    placeholder="********"
                    class="border-stone-800 bg-stone-900 text-sm border-2 rounded-md focus:outline-none px-2 py-1 w-full" />
            </div>
            <button type="reset" class="border-stone-800 bg-stone-900 text-stone-400 px-1 py-2 rounded-md border-2 hover:bg-stone-800">Cancelar</button>
            <button type="submit" class="border-stone-800 bg-stone-900 text-stone-400 px-1 py-2 rounded-md border-2 hover:bg-stone-800">Registrar</button>
        </form>
    </div>

</div>