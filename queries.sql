-- =============================================
-- CLINIC APPOINTMENT SYSTEM - SQL QUERIES FILE
-- Subject: INT306 Database Management Systems
-- =============================================

USE clinic_db;

-- 1. DDL - CREATE (already in database.sql)

-- 2. DML - INSERT
INSERT INTO appointments (patient_name, phone, email, service, appointment_date, message)
VALUES ('Rahul Sharma', '9876543210', 'rahul@email.com', 'opd', '2024-12-01', 'Fever since 2 days');

-- 3. DML - SELECT ALL
SELECT * FROM appointments ORDER BY created_at DESC;

-- 4. SELECT with WHERE
SELECT * FROM appointments WHERE service = 'opd';

-- 5. SELECT with LIKE (search)
SELECT * FROM appointments WHERE patient_name LIKE '%Rahul%';

-- 6. AGGREGATE - COUNT total appointments
SELECT COUNT(*) AS total_appointments FROM appointments;

-- 7. AGGREGATE - COUNT by service
SELECT service, COUNT(*) AS total FROM appointments GROUP BY service;

-- 8. AGGREGATE - Latest booking date
SELECT MAX(appointment_date) AS latest_appointment FROM appointments;

-- 9. AGGREGATE - Earliest booking
SELECT MIN(created_at) AS first_booking FROM appointments;

-- 10. ORDER BY and LIMIT
SELECT * FROM appointments ORDER BY appointment_date DESC LIMIT 5;

-- 11. UPDATE
UPDATE appointments SET message = 'Updated message' WHERE id = 1;

-- 12. DELETE
DELETE FROM appointments WHERE id = 1;

-- 13. JOIN - appointments with admins (cross reference)
SELECT a.patient_name, a.service, ad.username
FROM appointments a
CROSS JOIN admins ad;

-- 14. STORED PROCEDURE - Get appointments by service
DELIMITER //
CREATE PROCEDURE GetAppointmentsByService(IN serviceName VARCHAR(100))
BEGIN
    SELECT * FROM appointments WHERE service = serviceName ORDER BY appointment_date DESC;
END //
DELIMITER ;

-- Call stored procedure
CALL GetAppointmentsByService('opd');

-- 15. TRIGGER - Log when appointment is deleted (requires audit table)
CREATE TABLE IF NOT EXISTS appointment_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT,
    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELIMITER //
CREATE TRIGGER before_appointment_delete
BEFORE DELETE ON appointments
FOR EACH ROW
BEGIN
    INSERT INTO appointment_log (appointment_id, deleted_at)
    VALUES (OLD.id, NOW());
END //
DELIMITER ;

-- 16. VIEW - Active upcoming appointments
CREATE VIEW upcoming_appointments AS
SELECT patient_name, phone, service, appointment_date
FROM appointments
WHERE appointment_date >= CURDATE()
ORDER BY appointment_date ASC;

-- Use the view
SELECT * FROM upcoming_appointments;
