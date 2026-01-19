<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Book Wise</title>
</head>

<body class="bg-stone-950 text-stone-200">
    <header class="bg-stone-900">
        <nav class="flex justify-between px-8 py-4 mx-auto max-w-screen-lg">
            <div class="font-bold text-xl tracking-wide">Book Wise</div>
            <ul class="flex space-x-4">
                <li><a href="./" class="text-lime-500">Explorar</a></li>
                <li><a href="/book-wise/meus-livros" class="hover:underline">Meus Livros</a></li>
            </ul>
            <ul>
                <?php if (isset($_SESSION["auth"])): ?>


                    <li><a href="/book-wise/logout" class="hover:underline">Oi, <?= $_SESSION["auth"]->nome; ?></a></li>
                <?php else: ?>
                    <li><a href="/book-wise/login" class="hover:underline">Fazer Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="mx-auto max-w-screen-lg space-y-6">
        <?php if ($mensagem = flash()->get("mensagem")): ?>
            <div class="border-green-800 bg-green-900 text-green-400 px-1 py-2 rounded-md border-2 text-sm font-bold">
                <?= $mensagem; ?>
            </div>
        <?php endif; ?>

        <?php require __DIR__ . "/../{$view}.view.php"; ?>
    </main>
</body>

</html>