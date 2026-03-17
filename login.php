<?php 
session_start();
include('header.php');

if (isset($_POST['entrar'])) {
    $user = $_POST['usuario'];
    $pass = $_POST['senha'];
    
    // Simplificado para exemplo: verifica no banco
    if ($user == 'admin' && $pass == 'admin123') {
        $_SESSION['logado'] = true;
        header("Location: painel_dono.php");
    } else {
        echo "<div class='alert alert-danger'>Usuário ou senha inválidos!</div>";
    }
}
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-4 card p-4 shadow">
        <h3 class="text-center">Área do Dono</h3>
        <form method="POST">
            <input type="text" name="usuario" class="form-control mb-3" placeholder="Usuário" required>
            <input type="password" name="senha" class="form-control mb-3" placeholder="Senha" required>
            <button type="submit" name="entrar" class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</div>