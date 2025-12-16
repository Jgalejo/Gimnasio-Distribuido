<?php
/**
 * Modelo de Horario
 * SERVIDOR: Capa de acceso a datos para horarios
 */

require_once __DIR__ . '/../config/database.php';

class Schedule {
    private $db;
    
    public function __construct() {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }
    
    /**
     * Obtiene todos los horarios con el nombre de la clase relacionada
     */
    public function getAll() {
        // JOIN para obtener el nombre de la clase en lugar de solo el ID
       $sql = "SELECT s.*, c.name as class_name 
                FROM schedules s
                INNER JOIN classes c ON s.class_id = c.id
                ORDER BY 
                CASE 
                    WHEN day_of_week = 'Lunes' THEN 1
                    WHEN day_of_week = 'Martes' THEN 2
                    WHEN day_of_week = 'Miercoles' THEN 3  -- Sin tilde
                    WHEN day_of_week = 'Jueves' THEN 4
                    WHEN day_of_week = 'Viernes' THEN 5
                    WHEN day_of_week = 'Sabado' THEN 6     -- Sin tilde
                    WHEN day_of_week = 'Domingo' THEN 7
                END ASC, s.start_time ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM schedules WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    
    public function create($data) {
        $sql = "INSERT INTO schedules (class_id, day_of_week, start_time, end_time, room) 
                VALUES (:class_id, :day_of_week, :start_time, :end_time, :room)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'class_id' => $data['class_id'],
            'day_of_week' => $data['day_of_week'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'room' => $data['room']
        ]);
        return $this->db->lastInsertId();
    }
    
    public function update($id, $data) {
        $sql = "UPDATE schedules 
                SET class_id = :class_id, day_of_week = :day_of_week, 
                    start_time = :start_time, end_time = :end_time, room = :room
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'class_id' => $data['class_id'],
            'day_of_week' => $data['day_of_week'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'room' => $data['room']
        ]);
    }
    
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM schedules WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}