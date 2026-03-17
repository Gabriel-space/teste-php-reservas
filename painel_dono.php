<?php 

session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: login.php");
    exit;
}

include('header.php'); 
$conexao = mysqli_connect("localhost", "admin_reservas", "123456", "sistema_reservas");

// Procurar todos os agendamentos do dia
$sql = "SELECT * FROM agendamentos WHERE data_reserva = CURDATE() ORDER BY hora_reserva ASC";
$resultado = mysqli_query($conexao, $sql);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Pedidos de Hoje</h2>
    <span class="badge bg-primary fs-6"><?php echo date('d/m/Y'); ?></span>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Hora</th>
                        <th>Cliente</th>
                        <th>Pedido/Serviço</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($reserva = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td class="fw-bold"><?php echo $reserva['hora_reserva']; ?></td>
                        <td><?php echo $reserva['nome_cliente']; ?></td>
                        <td><small class="text-muted"><?php echo $reserva['descricao']; ?></small></td>
                        <td><span class="badge bg-warning text-dark">Confirmado</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($resultado) == 0): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Nenhum agendamento para hoje ainda.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); // Opcional, ou apenas feche as tags ?>