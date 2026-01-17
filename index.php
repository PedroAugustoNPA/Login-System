<?php

session_start();

$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION ['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

session_unset();

function showError($error){
    return !empty($error) ? "<p class = 'error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm){
    return $formName === $activeForm ? 'active' : '';

}

?>


<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register Page  </title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2 class="login-title ">Entre</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Senha" required>
                <button type="submit" name="login">Login</button>
                <p>Não tem uma conta?<a href="#" onclick= "showForm('register-form')"> Registre-se agora!</a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2 class="login-title ">Cadastro</h2>
                <?= showError($errors['register']); ?>
                <input type="text" name="name" placeholder="Nome" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Senha" required>
                <select name="role" required>
                    <option value=""> Selecione o tipo de Registro </option>
                    <option value="user"> Usuário </option>
                    <option value="admin"> Administrador </option>
                </select> 
                <button type="submit" name="register">Register</button>
                <p>Já tem uma conta?<a href="#" onclick="showForm('login-form')"> Entre agora!</a></p>
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
