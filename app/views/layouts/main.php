<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Projeto MVC') ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/estilo.css')) ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    
</head>
<body class="body">
    <header class="topo">
        <img src="<?= e(asset('img/Logo-texto.png')) ?>" alt="Logo do projeto"
             width="40" height="40">
        <nav>
            <a href="<?= e(url('user/conteudo')) ?>">Inicio</a>
            <?php if (is_admin()): ?>
                <a href="<?= e(url('user/index')) ?>">Usuários</a>
                <a href="<?= e(url('user/create')) ?>">Novo usuário</a>
                <a href="<?= e(url('admin/index')) ?>">Painel admin</a>
            <?php endif; ?>
            <?php if (current_user()): ?>
                <a href="<?= e(url('user/perfil')) ?>">Minha conta</a>
                <form method="post" action="<?= e(url('auth/logout')) ?>" style="display:inline">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <button type="submit">Sair</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('auth/login')) ?>">Entrar</a>
                <a href="<?= e(url('user/create')) ?>">Cadastrar-se</a>
            <?php endif; ?>
        </nav>
    </header>
    <div class="acessibilidade">
        <span>Acessibilidade:</span>
        <button type="button" id="diminuirFonte" aria-label="Diminuir fonte"> A-</button>
        <button type="button" id="fonteNormal" aria-label="Fonte normal"> A </button>
        <button type="button" id="aumentarFonte" aria-label="Aumentar fonte"> A+ </button>
        <button type="button" id="altoContraste"aria-pressed="false"> Alto contraste </button>
    </div>

    <main>
        <?php if ($msg = flash()): ?><p class="aviso"><?= e($msg) ?></p><?php endif; ?>
        <?= $content ?>
    </main>

<footer>
    <div class="rodape">
        <div>
            <img src="<?= e(asset('img/Logo-texto.png')) ?>" alt="">
        </div>
        <div>
            <p><strong>Desenvolvido por:</strong> Kaique, Kellvin, Matheus, Renan</p>
        </div>
        <div class="redessociais">
            <a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i></a>
            <a href="https://www.youtube.com/"><i class="fa-brands fa-youtube"></i></a>
            <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook"></i></a>
        </div>
        <hr>
        <div class="direitos">
            <p>&copy; 2026 Movimento Escala Justa. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>
    <script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>

