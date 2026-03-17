<?php 
include('header.php'); 
$conexao = mysqli_connect("localhost", "admin_reservas", "123456", "sistema_reservas");

// Lógica de Reserva com Descrição do Pedido
if (isset($_POST['confirmar_reserva'])) {
    $hora = $_POST['hora_reserva'];
    $cliente = $_POST['nome_cliente'];
    $pedido = $_POST['pedido']; // O que ele quer fazer

    $sql = "INSERT INTO agendamentos (id_estabelecimento, nome_cliente, data_reserva, hora_reserva, status, descricao) 
            VALUES (1, '$cliente', CURDATE(), '$hora', 'ocupado', '$pedido')";
    
    if (mysqli_query($conexao, $sql)) {
        echo "<div class='alert alert-success text-center'>Reserva confirmada para às $hora!</div>";
    }
}

// Buscar horários e ocupados
$horarios = mysqli_query($conexao, "SELECT hora FROM horarios_config WHERE id_estabelecimento = 1 ORDER BY hora ASC");
$ocupados_res = mysqli_query($conexao, "SELECT hora_reserva FROM agendamentos WHERE data_reserva = CURDATE()");
$ocupados = [];
while($o = mysqli_fetch_assoc($ocupados_res)) { $ocupados[] = $o['hora_reserva']; }
?>

<div class="text-center mb-5">
    <h2 class="fw-bold">Agende seu horário agora</h2>
    <p class="text-muted">Escolha um horário verde e descreva o que você precisa.</p>
</div>

<div class="row row-cols-2 row-cols-md-4 g-4 justify-content-center">
    <?php while($h = mysqli_fetch_assoc($horarios)): 
        $hora = $h['hora'];
        $esta_ocupado = in_array($hora, $ocupados);
    ?>
        <div class="col text-center">
            <?php if($esta_ocupado): ?>
                <button class="btn btn-danger w-100 p-3 disabled" style="opacity: 0.5;">
                    Indisponível<br><b><?php echo $hora; ?></b>
                </button>
            <?php else: ?>
                <button class="btn btn-outline-success w-100 p-3 shadow-sm fw-bold" 
                        data-bs-toggle="modal" data-bs-target="#modal<?php echo str_replace(':', '', $hora); ?>">
                    Livre<br><?php echo $hora; ?>
                </button>

                <div class="modal fade" id="modal<?php echo str_replace(':', '', $hora); ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content text-start">
                            <form method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Reservar para às <?php echo $hora; ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="hora_reserva" value="<?php echo $hora; ?>">
                                    <div class="mb-3">
                                        <label>Seu Nome</label>
                                        <input type="text" name="nome_cliente" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>O que você deseja pedir? (Serviço)</label>
                                        <textarea name="pedido" class="form-control" rows="3" placeholder="Ex: Quero cortar o cabelo e lavar..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" name="confirmar_reserva" class="btn btn-success w-100">Confirmar Agendamento</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>