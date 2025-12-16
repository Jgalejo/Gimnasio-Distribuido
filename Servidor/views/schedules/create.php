<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2>Nuevo Horario</h2>

<form method="POST" action="/index.php?controller=schedule&action=store" class="form">
    <div class="form-group">
        <label for="class_id">Clase *</label>
        <select id="class_id" name="class_id" required>
            <option value="">Seleccione una clase</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?php echo $class['id']; ?>" <?php echo (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($class['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="day_of_week">Día *</label>
        <select id="day_of_week" name="day_of_week" required>
            <option value="">Seleccione un día</option>
            <option value="Lunes">Lunes</option>
            <option value="Martes">Martes</option>
            <option value="Miercoles">Miércoles</option> <option value="Jueves">Jueves</option>
            <option value="Viernes">Viernes</option>
            <option value="Sabado">Sábado</option>   <option value="Domingo">Domingo</option>
        </select>
    </div>

    <div class="form-group">
        <label for="start_time">Hora Inicio *</label>
        <input type="time" name="start_time" required>
    </div>

    <div class="form-group">
        <label for="end_time">Hora Fin *</label>
        <input type="time" name="end_time" required>
    </div>

    <div class="form-group">
        <label for="room">Sala *</label>
        <input type="text" name="room" placeholder="Ej: Sala 1" required>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=schedule&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>