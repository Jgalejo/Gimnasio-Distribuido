<?php
/**
 * Vista: Editar Horario
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Editar Horario</h2>

<form method="POST" action="/index.php?controller=schedule&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($schedule['id']); ?>">
    
    <div class="form-group">
        <label for="class_id">Clase *</label>
        <select id="class_id" name="class_id" required>
            <option value="">Seleccione una clase</option>
            <?php foreach ($classes as $class): ?>
                <option value="<?php echo $class['id']; ?>" 
                    <?php echo ($schedule['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($class['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="day_of_week">Día *</label>
        <select id="day_of_week" name="day_of_week" required>
            <?php 
            // Definimos los días manualmente para generar la lista
            $days = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];
            
            // Arrays para corrección visual (opcional, si usaste la corrección de tildes)
            $daysDisplay = [
                'Miercoles' => 'Miércoles',
                'Sabado' => 'Sábado'
            ];

            foreach($days as $day): 
                $displayText = $daysDisplay[$day] ?? $day;
            ?>
                <option value="<?php echo $day; ?>" 
                    <?php echo ($schedule['day_of_week'] == $day) ? 'selected' : ''; ?>>
                    <?php echo $displayText; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="start_time">Hora Inicio *</label>
        <input type="time" id="start_time" name="start_time" required 
               value="<?php echo htmlspecialchars($schedule['start_time']); ?>">
    </div>

    <div class="form-group">
        <label for="end_time">Hora Fin *</label>
        <input type="time" id="end_time" name="end_time" required 
               value="<?php echo htmlspecialchars($schedule['end_time']); ?>">
    </div>

    <div class="form-group">
        <label for="room">Sala *</label>
        <input type="text" id="room" name="room" required 
               value="<?php echo htmlspecialchars($schedule['room']); ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/index.php?controller=schedule&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>