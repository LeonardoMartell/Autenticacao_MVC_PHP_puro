<div class="center-wrapper">
    <div class="card">
        <h2>Editar Usuário</h2>

        <form method="POST">
            <input type="hidden" name="_csrf" value="<?= \App\core\Csrf::generate() ?>">
            <input type="hidden" name="_method" value="PUT">
            
            <div class="input-group">
                <label>Nome</label>
                <input type="name" name="nome" value="<?= $nome ?>">
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $email ?>">
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha">
            </div>

            <button class="btn-primary">Salvar</button>
        </form>
    </div>
</div>
