<?php
/**
 * Controlador de Horarios
 */

require_once __DIR__ . '/../models/Schedule.php';
require_once __DIR__ . '/../models/Class.php'; // Necesario para listar clases en el formulario

class ScheduleController {
    private $scheduleModel;
    private $classModel;
    
    public function __construct() {
        $this->scheduleModel = new Schedule();
        $this->classModel = new ClassModel(); // Nota: Usamos ClassModel por la colisión de nombre reservado
    }
    
    public function index() {
        $schedules = $this->scheduleModel->getAll();
        require_once __DIR__ . '/../views/schedules/index.php';
    }
    
    public function create() {
        $classes = $this->classModel->getAll(); // Para el select del formulario
        $errors = [];
        require_once __DIR__ . '/../views/schedules/create.php';
    }
    
    public function store() {
        $errors = $this->validate($_POST);
        
        if (empty($errors)) {
            $this->scheduleModel->create($_POST);
            header('Location: /index.php?controller=schedule&action=index&success=created');
            exit;
        }
        
        $classes = $this->classModel->getAll();
        require_once __DIR__ . '/../views/schedules/create.php';
    }
    
    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=schedule&action=index&error=not_found');
            exit;
        }
        
        $schedule = $this->scheduleModel->getById($id);
        $classes = $this->classModel->getAll();
        $errors = [];
        
        if (!$schedule) {
            header('Location: /index.php?controller=schedule&action=index&error=not_found');
            exit;
        }
        
        require_once __DIR__ . '/../views/schedules/edit.php';
    }
    
    public function update() {
        $id = $_POST['id'] ?? null;
        $errors = $this->validate($_POST);
        
        if (empty($errors) && $id) {
            $this->scheduleModel->update($id, $_POST);
            header('Location: /index.php?controller=schedule&action=index&success=updated');
            exit;
        }
        
        $schedule = $this->scheduleModel->getById($id);
        $classes = $this->classModel->getAll();
        require_once __DIR__ . '/../views/schedules/edit.php';
    }
    
    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->scheduleModel->delete($id);
            header('Location: /index.php?controller=schedule&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=schedule&action=index&error=delete_failed');
        }
        exit;
    }
    
    private function validate($data) {
        $errors = [];
        if (empty($data['class_id'])) $errors['class_id'] = 'Debe seleccionar una clase';
        if (empty($data['day_of_week'])) $errors['day_of_week'] = 'El día es requerido';
        if (empty($data['start_time'])) $errors['start_time'] = 'La hora de inicio es requerida';
        if (empty($data['end_time'])) $errors['end_time'] = 'La hora de fin es requerida';
        if (empty($data['room'])) $errors['room'] = 'La sala es requerida';
        return $errors;
    }
}