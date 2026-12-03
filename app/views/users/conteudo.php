<div class="conteudo">
    <a href="<?= e(url('user/conteudo')) ?>">&larr; Todos os conteúdos</a>

    <article>
        <header>
            <h1><?= e($item['title']) ?></h1>
            <div>
                Publicado em <?= e(date('d/m/Y', strtotime($item['created_at']))) ?>
                <?php if (!$isPublished): ?> — <strong>RASCUNHO (só o administrador vê)</strong><?php endif; ?>
            </div>
            <p class="fs-5"><?= e($item['caption']) ?></p>
            <?php if ($isAdmin): ?>
                <a class="btn btn-sec" href="<?= e(url('admin/contentEdit/' . (int) $item['id'])) ?>">Editar conteúdo</a>
            <?php endif; ?>
        </header>

        <?php if (!empty($item['image'])): ?>
            <figure class="mb-4">
                <img class="img-fluid rounded" src="<?= e(url('uploads/' . $item['image'])) ?>"
                    alt="<?= e($item['title']) ?>">
            </figure>
        <?php endif; ?>

        <section class="texto-artigo">
            <?php
            $paragrafos = preg_split('/\R\s*\R/', trim($item['body'] ?? ''));

            foreach ($paragrafos as $paragrafo):
                $paragrafo = trim($paragrafo);

                if ($paragrafo === '') continue;

                if (str_starts_with($paragrafo, '## ')):
            ?>
                    <h2><?= e(substr($paragrafo, 3)) ?></h2>
                <?php else: ?>
                    <p><?= nl2br(e($paragrafo)) ?></p>
                <?php endif; ?>
            <?php endforeach; ?>
        </section>
    </article>
    <?php if ($isPublished): ?>
        <section>
            <p>
                👍 <strong><?= (int) $counts['likes'] ?></strong> &nbsp;
                👎 <strong><?= (int) $counts['dislikes'] ?></strong>
            </p>
            <form method="post" style="display:inline" action="<?= e(url('rating/store/' . (int) $item['id'])) ?>">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="value" value="1">
                <button type="submit" class="btn <?= $myVote === 1 ? '' : 'btn-sec' ?>">Curtir</button>
            </form>
            <form method="post" style="display:inline" action="<?= e(url('rating/store/' . (int) $item['id'])) ?>">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="value" value="-1">
                <button type="submit" class="btn <?= $myVote === -1 ? '' : 'btn-sec' ?>">Descurtir</button>
            </form>
            <?php if ($myVote !== null): ?>
                <form method="post" style="display:inline" action="<?= e(url('rating/remove/' . (int) $item['id'])) ?>">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <button type="submit" class="btn btn-sec">Remover minha avaliação</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="comentarios">

            <h2>Comentários</h2>

            <div class="form-comentario">
                <form method="post" action="<?= e(url('comment/store/' . (int) $item['id'])) ?>">
                    <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                    <textarea name="body" rows="3" maxlength="1000" required
                        placeholder="Participe da discussão e deixe seu comentário!"></textarea>
                    <button type="submit" class="btn">Comentar</button>
                    <small>Seu comentário aparece para todos depois de aprovado.</small>
                </form>
            </div>

            <?php foreach ($comments as $cm): ?>
                <div class="comentario">
                    <strong><?= e($cm['user_name']) ?></strong>
                    <small>
                        <?= e(date('d/m/Y H:i', strtotime($cm['created_at']))) ?>
                    </small>
                    <p><?= nl2br(e($cm['body'])) ?></p>
                    <?php if ((int) $cm['user_id'] === $userId): ?>
                        <div class="comentario-acoes">
                            <?php if ($cm['status'] === 'pending'): ?>
                                <small>(aguardando aprovação)</small>
                            <?php endif; ?>
                            <a class="btn btn-sec" href="<?= e(url('comment/edit/' . (int) $cm['id'])) ?>">Editar</a>
                            <form method="post" action="<?= e(url('comment/destroy/' . (int) $cm['id'])) ?>"
                                onsubmit="return confirm('Excluir este comentário?')">
                                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                                <button type="submit" class="btn btn-sec">Excluir</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <?php if (!$comments): ?>
                <p>Ainda não há comentários.</p>
            <?php endif; ?>

        </section>

    <?php endif; ?>
</div>