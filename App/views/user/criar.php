<div class="center-wrapper">
    <div class="card">
        <h2>Criar Conta</h2>

        <form method="POST" action="/jwt/user/criar">
            <input type="hidden" name="_csrf" value="<?= \App\core\Csrf::generate() ?>">

            <div class="input-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>

            <button class="btn-primary">Cadastrar</button>
        </form>
    </div>
</div>
