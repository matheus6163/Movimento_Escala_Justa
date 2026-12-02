<h1><?= e($title) ?></h1>

<div class="listaCont">
    <?php foreach ($contents as $c): ?>
    <div class="blocoCont">
        <article>
            <?php if (!empty($c['image'])): ?>
                <figure>
                    <img src="<?= e(url('uploads/' . $c['image'])) ?>" alt="<?= e($c['title']) ?>">
                </figure>
            <?php endif; ?>
            <h2>
                <a href="<?= e(url('user/conteudo/' . (int) $c['id'])) ?>">
                    <?= e($c['title']) ?>
                </a>
            </h2>
            <div class="text-muted fst-italic mb-2">
                Publicado em <?= e(date('d/m/Y', strtotime($c['created_at']))) ?>
                | 👍 <?= (int) $c['likes'] ?>
                | 👎 <?= (int) $c['dislikes'] ?>
            </div>
            <p><?= e($c['caption']) ?></p>
            <a href="<?= e(url('user/conteudo/' . (int) $c['id'])) ?>">Ler mais</a>
            <?php if ($isAdmin): ?>
                <a href="<?= e(url('admin/contentEdit/' . (int) $c['id'])) ?>">Editar</a>
            <?php endif; ?>
        </article>
    </div>
    <?php endforeach; ?>
    <?php if (!$contents): ?>
        <p>Nenhum conteúdo publicado ainda.</p>
    <?php endif; ?>

</div>