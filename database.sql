CREATE DATABASE IF NOT EXISTS aayug_academy;
USE aayug_academy;

SET NAMES utf8mb4;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    duration VARCHAR(50) NOT NULL,
    fee DECIMAL(10,2) NOT NULL,
    level VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    photo VARCHAR(255) NOT NULL,
    qualification VARCHAR(150) NOT NULL,
    experience VARCHAR(100) NOT NULL,
    bio TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_enrollment (student_id, course_id),
    CONSTRAINT fk_enrollment_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_enrollment_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE batches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    course_id INT NOT NULL,
    faculty_id INT NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_batches_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    CONSTRAINT fk_batches_faculty FOREIGN KEY (faculty_id) REFERENCES faculty(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE batch_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    batch_id INT NOT NULL,
    student_id INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_batch_student (batch_id, student_id),
    CONSTRAINT fk_batch_students_batch FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    CONSTRAINT fk_batch_students_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE timetables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    batch_id INT NOT NULL,
    day VARCHAR(10) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_timetables_batch FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_mode VARCHAR(50) NOT NULL,
    payment_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_payments_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    batch_id INT NOT NULL,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_attendance (batch_id, student_id, attendance_date),
    CONSTRAINT fk_attendance_batch FOREIGN KEY (batch_id) REFERENCES batches(id) ON DELETE CASCADE,
    CONSTRAINT fk_attendance_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE study_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_material_course FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    reply_message TEXT DEFAULT NULL,
    replied_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO admins (name, email, password) VALUES
('Super Admin', 'admin@aayugacademy.com', '$2y$12$f2xNChkGhOqQsQJVaIryweUzC.I.ROdPAUvFIghhy1LI9q2e30E3C');

INSERT INTO students (name, email, phone, address, password) VALUES
('Neha Singh', 'student@aayugacademy.com', '9876543210', '14, Rose Park, Jaipur', '$2y$12$v5pFlojdLaxTVdZKekgO9OE5iC81men2vKoHSxbUH9HNvJsAWz3E.');

INSERT INTO courses (title, description, duration, fee, level) VALUES
('JEE Main & Advanced', 'Comprehensive preparation covering Physics, Chemistry, and Mathematics with weekly tests.', '12 Months', 65000.00, 'Advanced'),
('NEET Foundation', 'Strong basics for Biology, Chemistry, and Physics with focus on NEET pattern.', '10 Months', 52000.00, 'Foundation'),
('Class 10 Board Excellence', 'Complete syllabus coverage with revision modules and practice papers.', '8 Months', 24000.00, 'Board'),
('Class 12 PCM Crash Course', 'Fast-track course with intensive problem-solving sessions.', '4 Months', 18000.00, 'Board');

INSERT INTO faculty (name, photo, qualification, experience, bio) VALUES
('Dr. Meera Joshi', 'assets/images/faculty-1.svg', 'M.Sc. Physics', '8 Years', 'Specialist in mechanics and modern physics with a student-first approach.'),
('Rahul Sharma', 'assets/images/faculty-2.svg', 'M.Tech Mathematics', '6 Years', 'Known for simplified problem-solving techniques and focused practice plans.'),
('Anita Verma', 'assets/images/faculty-3.svg', 'M.Sc. Chemistry', '7 Years', 'Expert in organic chemistry and exam-oriented revisions.');

INSERT INTO announcements (title, message) VALUES
('New Batch Starting', 'JEE Main & Advanced new batch starts from 15th July. Limited seats available.'),
('Parent-Teacher Meet', 'Monthly PTM scheduled for the last Sunday of every month.'),
('Scholarship Test', 'Register for our scholarship test and avail fee waivers up to 30%.');

INSERT INTO contact_messages (name, email, phone, subject, message, reply_message, replied_at) VALUES
('Amit Patel', 'amit.patel@example.com', '9123456780', 'Admission Enquiry', 'I want to know the schedule for the NEET Foundation batch.', 'Please visit us or call between 10 AM and 6 PM for the detailed schedule.', NOW());

INSERT INTO enrollments (student_id, course_id) VALUES
(1, 1),
(1, 2);

INSERT INTO study_materials (course_id, title, file_path) VALUES
(1, 'JEE Physics Formula Sheet', 'uploads/materials/jee-physics-formulas.pdf'),
(2, 'NEET Biology Chapter Notes', 'uploads/materials/neet-biology-notes.pdf');
