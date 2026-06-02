<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="results-export.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, ['USN', 'Student', 'Subject', 'Exam', 'Marks', 'Max Marks', 'Percentage', 'Grade', 'Status']);
$rows = all_rows(
    'SELECT st.usn, st.name student, sub.code subject, e.name exam, r.marks_obtained, e.max_marks, r.percentage, r.grade, r.status
     FROM results r JOIN students st ON st.id=r.student_id JOIN subjects sub ON sub.id=r.subject_id JOIN exams e ON e.id=r.exam_id'
);
foreach ($rows as $row) {
    fputcsv($out, $row);
}

