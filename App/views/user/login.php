<div class="center-wrapper">
    <div class="card">
        <h2>Login</h2>

        <?php if(!empty($_SESSION['flash_error'])): ?>
            <div class="error-message"><?= $_SESSION['flash_error'] ?></div>
        <?php endif; ?>

        <form method="POST" action="/jwt/user/login">
            <input type="hidden" name="_csrf" value="<?= \App\core\Csrf::generate() ?>">

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="password" required>
            </div>

            <button class="btn-primary">Entrar</button>
        </form>

        <a href="/jwt/user/criar" class="link">Criar conta</a>
    </div>
</div>