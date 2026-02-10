<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="http://localhost/jwt/assets/style.css">
    <title><?= str_replace('user/', '', $view) ?></title>
</head>
<body>
    <?php if(isset($_COOKIE['auth_token'])): ?>
        <?php require_once(__DIR__.'/userHeader.php'); ?>
    <?php endif; ?>
    <?php $this->view($view, $viewData); ?>
</body>
</html>