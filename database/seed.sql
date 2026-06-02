INSERT INTO colleges (id, name, code, address)
VALUES (1, 'Aster College of Engineering', 'ASTER', 'Bengaluru, Karnataka')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO departments (id, college_id, name, code)
VALUES (1, 1, 'Computer Science and Engineering', 'CSE')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO semesters (id, department_id, number, title)
VALUES (1, 1, 5, 'Semester 5')
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO academic_years (id, college_id, label, starts_on, ends_on, is_active)
VALUES (1, 1, '2026-27', '2026-06-01', '2027-05-31', 1)
ON DUPLICATE KEY UPDATE is_active = VALUES(is_active);

INSERT INTO admin_users (college_id, name, email, password_hash, role)
VALUES (1, 'System Admin', 'admin@aster.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 'super_admin')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO teachers (id, college_id, department_id, name, email, phone, employee_code, password_hash)
VALUES (1, 1, 1, 'Dr. Meera Shah', 'meera@aster.edu', '9000000001', 'T-CSE-001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO students (id, college_id, department_id, semester_id, usn, name, email, phone, password_hash, admission_year)
VALUES
(1, 1, 1, 1, 'AST21CS001', 'Ananya Rao', 'ananya@student.aster.edu', '9000000101', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 2021),
(2, 1, 1, 1, 'AST21CS002', 'Rahul Menon', 'rahul@student.aster.edu', '9000000102', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi', 2021)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO subjects (id, department_id, semester_id, code, name, credits, has_lab)
VALUES
(1, 1, 1, '21CS51', 'Database Management Systems', 4, 1),
(2, 1, 1, '21CS52', 'Web Technologies', 3, 0),
(3, 1, 1, '21CS53', 'Artificial Intelligence', 3, 0)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO teacher_subjects (teacher_id, subject_id, academic_year_id)
VALUES (1, 1, 1), (1, 2, 1), (1, 3, 1)
ON DUPLICATE KEY UPDATE teacher_id = VALUES(teacher_id);

INSERT INTO exams (id, college_id, academic_year_id, name, max_marks, weightage, starts_on, ends_on)
VALUES
(1, 1, 1, 'IA1', 50, 10, '2026-08-01', '2026-08-05'),
(2, 1, 1, 'IA2', 50, 10, '2026-10-01', '2026-10-05'),
(3, 1, 1, 'Assignment 1', 10, 5, '2026-07-15', '2026-07-20'),
(4, 1, 1, 'Assignment 2', 10, 5, '2026-09-15', '2026-09-20'),
(5, 1, 1, 'Lab Exams', 50, 20, '2026-11-01', '2026-11-05'),
(6, 1, 1, 'Final Exams', 100, 50, '2026-12-01', '2026-12-15')
ON DUPLICATE KEY UPDATE max_marks = VALUES(max_marks);

INSERT INTO results (student_id, subject_id, exam_id, teacher_id, marks_obtained, percentage, grade, remarks, status)
VALUES
(1, 1, 1, 1, 43, 86, 'A', 'Excellent consistency', 'published'),
(1, 2, 1, 1, 39, 78, 'B+', 'Good practical work', 'published'),
(1, 3, 1, 1, 46, 92, 'A+', 'Strong analytical thinking', 'published'),
(2, 1, 1, 1, 35, 70, 'B', 'Needs more revision', 'published'),
(2, 2, 1, 1, 42, 84, 'A', 'Good improvement', 'published')
ON DUPLICATE KEY UPDATE marks_obtained = VALUES(marks_obtained), status = VALUES(status);
