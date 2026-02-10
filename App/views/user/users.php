<div class="center-wrapper">
    <div class="card list-container">
        <h2>Usuários</h2>

        <?php foreach($viewData as $user): ?>
            <div class="list-item">
                <span class="item-name"><?= $user['nome'] ?></span>

                <div class="item-actions">
                    <form method="GET" action="/jwt/user/editar/<?= $user['id'] ?>">
                        <button class="btn-edit">Editar</button>
                    </form>

                    <form method="POST" action="/jwt/user/delete/<?= $user['id'] ?>">
                        <input type="hidden" name="_csrf" value="<?= \App\core\Csrf::generate() ?>">
                        <input type="hidden" name="_method" value="DELETE">
                        <button class="btn-delete">Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
