<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Gestión de Horarios Detallados</h2>

<div class="actions">
    <a href="/index.php?controller=schedule&action=create" class="btn btn-primary">➕ Nuevo Horario</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>Día</th>
            <th>Clase</th>
            <th>Hora Inicio</th>
            <th>Hora Fin</th>
            <th>Sala</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($schedules)): ?>
            <tr><td colspan="6" class="text-center">No hay horarios registrados</td></tr>
        <?php else: ?>
            <?php foreach ($schedules as $sch): ?>
                <tr>
                    <td><span class="badge badge-warning"><?php echo htmlspecialchars($sch['day_of_week']); ?></span></td>
                    <td><?php echo htmlspecialchars($sch['class_name']); ?></td>
                    <td><?php echo htmlspecialchars(date('H:i', strtotime($sch['start_time']))); ?></td>
                    <td><?php echo htmlspecialchars(date('H:i', strtotime($sch['end_time']))); ?></td>
                    <td><?php echo htmlspecialchars($sch['room']); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=schedule&action=edit&id=<?php echo $sch['id']; ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=schedule&action=delete&id=<?php echo $sch['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar horario?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>