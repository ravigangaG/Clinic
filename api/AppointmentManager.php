<?php
/**
 * Class AppointmentManager
 * PHP Object-Oriented Programming (OOP) implementation for INT220.
 */
class AppointmentManager {
    private $pdo;

    // Constructor - Accepts PDO connection
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Get all appointments with optional search
    public function getAllAppointments($search = '') {
        try {
            $query = "SELECT * FROM appointments";
            
            if ($search) {
                $query .= " WHERE patient_name LIKE :search OR phone LIKE :search OR email LIKE :search";
            }
            $query .= " ORDER BY created_at DESC";

            $stmt = $this->pdo->prepare($query);
            
            if ($search) {
                $stmt->execute(['search' => "%$search%"]);
            } else {
                $stmt->execute();
            }
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getAllAppointments: " . $e->getMessage());
            return [];
        }
    }

    // Get single appointment by ID
    public function getAppointmentById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM appointments WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error in getAppointmentById: " . $e->getMessage());
            return null;
        }
    }

    // Insert new appointment
    public function createAppointment($name, $phone, $email, $service, $date, $message) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO appointments (patient_name, phone, email, service, appointment_date, message) VALUES (?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$name, $phone, $email, $service, $date, $message]);
        } catch (PDOException $e) {
            error_log("Error in createAppointment: " . $e->getMessage());
            return false;
        }
    }

    // Delete appointment by ID
    public function deleteAppointment($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM appointments WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error in deleteAppointment: " . $e->getMessage());
            return false;
        }
    }

    // Count total appointments
    public function countAppointments() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM appointments");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error in countAppointments: " . $e->getMessage());
            return 0;
        }
    }

    // Count appointments by service
    public function countByService($service) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM appointments WHERE service = ?");
            $stmt->execute([$service]);
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error in countByService: " . $e->getMessage());
            return 0;
        }
    }
}
?>
