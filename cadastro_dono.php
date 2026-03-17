<?php 
include('header.php'); 
$conexao = mysqli_connect("localhost", "admin_reservas", "123456", "sistema_reservas");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome_local = $_POST['nome_local'];
    $proprietario = $_POST['proprietario'];
    $tipo = $_POST['tipo_servico'];

    $sql = "INSERT INTO estabelecimentos (nome_local, proprietario, tipo_servico) 
            VALUES ('$nome_local', '$proprietario', '$tipo')";

    if (mysqli_query($conexao, $sql)) {
        echo "<div class='alert alert-success'>Empresa cadastrada com sucesso!</div>";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h4>Configurar Meu Negócio</h4>
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nome do Estabelecimento</label>
                        <input type="text" name="nome_local" class="form-control" placeholder="Ex: Barbearia do Rios" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nome do Proprietário</label>
                        <input type="text" name="proprietario" class="form-control" placeholder="Seu nome" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipo de Negócio</label>
                        <select name="tipo_servico" class="form-select">
                            <option value="Barbearia">Barbearia ✂️</option>
                            <option value="Estética">Estética 💅</option>
                            <option value="Oficina">Oficina 🔧</option>
                            <option value="Consultório">Consultório 🩺</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-lg">Salvar Configurações</button>
                </form>
            </div>
        </div>
    </div>
</div>