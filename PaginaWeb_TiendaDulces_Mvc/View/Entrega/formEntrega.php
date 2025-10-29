<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php

require_once BASE_PATH . DIRECTORY_SEPARATOR . 'Model' . DIRECTORY_SEPARATOR . 'ClassPedido.php';

$usuarioModel = new ClassPedido();
$pedidos = $usuarioModel->getPedido($id);

$entrega = $elemento ?? null;
$entrega = $entrega ?? ['id' => '', 'id_pedido' => '', 'direccion_entrega' => '', 'fecha_estimada' => '', 'estado' => 'pendiente'];
$isEdit = !empty($entrega['id']);

$fechaError = '';

// Validar la fecha en el servidor si el formulario se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pedido = $_POST['id_pedido'];
    $fecha_estimada = $_POST['fecha_estimada'];

    // Obtener la fecha del pedido seleccionado
    foreach ($pedidos as $pedido) {
        if ($pedido['id'] == $id_pedido) {
            $fecha_pedido = $pedido['fecha_pedido'];
            break;
        }
    }

    // Validar que la fecha estimada no sea menor que la fecha del pedido
    if (strtotime($fecha_estimada) < strtotime($fecha_pedido)) {
        $fechaError = 'La fecha estimada de entrega no puede ser menor que la fecha del pedido.';
    } else {
        // Aquí iría el código para procesar el formulario si la validación es exitosa
    }
}

?>

<?php if (!empty($fechaError)): ?>
    <div class="text-danger"><?php echo $fechaError; ?></div>
<?php endif; ?>

<h2><?php echo $isEdit ? 'Editar Entrega' : 'Registrar Entrega'; ?></h2>
<form method="POST" action="index.php">
    <input type="hidden" name="entity" value="Entrega">
    <input type="hidden" name="action" value="<?php echo $isEdit ? 'editar' : 'insertar'; ?>">
    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($entrega['id']); ?>">
    <?php endif; ?>

    <div class="mb-3">
        <label class="form-label">ID Pedido</label>
        <select name="id_pedido" id="id_pedido" class="form-control" required>
        <?php foreach ($pedidos as $pedido): ?>
            <option value="<?php echo $pedido['id']; ?>"
                data-fecha="<?php echo $pedido['fecha_pedido']; ?>"
                <?php echo $entrega['id_pedido'] == $pedido['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($pedido['id']); ?>
            </option>
        <?php endforeach; ?>
</select>

    </div>
    <div class="mb-3">
        <label class="form-label">Dirección de Entrega</label>
        <input type="text" name="direccion_entrega" class="form-control" value="<?php echo htmlspecialchars($entrega['direccion_entrega']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Fecha Estimada</label>
        <input type="date" name="fecha_estimada" class="form-control" id="fecha_estimada"
               value="<?php echo htmlspecialchars($entrega['fecha_estimada']); ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-control">
            <option value="pendiente" <?php echo ($entrega['estado'] == 'pendiente') ? 'selected' : ''; ?>>Pendiente</option>
            <option value="en camino" <?php echo ($entrega['estado'] == 'en camino') ? 'selected' : ''; ?>>En camino</option>
            <option value="entregado" <?php echo ($entrega['estado'] == 'entregado') ? 'selected' : ''; ?>>Entregado</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="index.php?entity=Entrega&action=listar" class="btn btn-secondary">Cancelar</a>
</form>


<script>
    document.querySelector("form").addEventListener("submit", function(event) {
        const pedidoSelect = document.getElementById('id_pedido');
        const fechaEstimadaInput = document.getElementById('fecha_estimada');

        const fechaPedido = pedidoSelect.options[pedidoSelect.selectedIndex].getAttribute('data-fecha');
        const fechaEstimada = fechaEstimadaInput.value;

        if (fechaPedido && fechaEstimada && new Date(fechaEstimada) < new Date(fechaPedido)) {
            event.preventDefault(); // Detiene el envío del formulario
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'La fecha estimada de entrega no puede ser menor que la fecha del pedido.'
            });
        }
    });
</script>
