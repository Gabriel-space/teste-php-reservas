<?php 

session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

include('header.php'); 
$conexao = mysqli_connect("localhost", "admin_reservas", "123456", "sistema_reservas");


if (isset($_POST['add_hora'])) {
    $hora = $_POST['nova_hora'];
    mysqli_query($conexao, "INSERT INTO horarios_config (id_estabelecimento, hora) VALUES (1, '$hora')");
}


if (isset($_GET['delete'])) {
    $id_hora = $_GET['delete'];
    mysqli_query($conexao, "DELETE FROM horarios_config WHERE id = $id_hora");
    header("Location: gerenciar_horarios.php");
}

$horarios = mysqli_query($conexao, "SELECT * FROM horarios_config WHERE id_estabelecimento = 1 ORDER BY hora ASC");
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Adicionar Horário</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <label class="form-label">Qual horário deseja libertar?</label>
                    <input type="time" name="nova_hora" class="form-control mb-3" required>
                    <button type="submit" name="add_hora" class="btn btn-success w-100">Abrir Horário</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0 text-dark">Minha Grade de Atendimento</h5>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-sm-2 g-3">
                    <?php while($h = mysqli_fetch_assoc($horarios)): ?>
                    <div class="col">
                        <div class="d-flex justify-content-between align-items-center p-3 border rounded bg-light">
                            <span class="fs-5 fw-bold text-primary">🕒 <?php echo $h['hora']; ?></span>
                            <a href="?delete=<?php echo $h['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apagar este horário?')">Remover</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>