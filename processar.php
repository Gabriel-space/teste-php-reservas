<?php
// Recebendo os dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];

echo "<h1>Olá, $nome!</h1>";
echo "<p>Recebemos seu e-mail: <strong>$email</strong></p>";
echo "<br><a href='index.php'>Voltar</a>";

// No próximo passo, aqui entrará o código para salvar no Banco de Dados!
?>