CREATE DATABASE IF NOT EXISTS sistem_absensi;
USE sistem_absensi;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    student_class VARCHAR(50) NOT NULL,
    student_number VARCHAR(50) NOT NULL UNIQUE,
    image VARCHAR(255) NULL
);

CREATE TABLE IF NOT EXISTS attendances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    check_in_time TIME NOT NULL,
    check_out_time TIME NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'checked_in',
    CONSTRAINT fk_attendances_student FOREIGN KEY (student_id) REFERENCES students(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);
