<?php
declare(strict_types=1);

final class ResultService
{
    public function studentSummary(int $studentId): array
    {
        $rows = all_rows(
            'SELECT s.code, s.name AS subject_name, e.name AS exam_name, e.max_marks, r.marks_obtained, r.percentage, r.grade, r.remarks
             FROM results r
             JOIN subjects s ON s.id = r.subject_id
             JOIN exams e ON e.id = r.exam_id
             WHERE r.student_id = :student_id AND r.status = "published"
             ORDER BY s.code, e.id',
            ['student_id' => $studentId]
        );

        $average = count($rows) ? array_sum(array_column($rows, 'percentage')) / count($rows) : 0;
        $attendance = one(
            'SELECT ROUND(SUM(attended_classes) / NULLIF(SUM(total_classes), 0) * 100, 1) AS value
             FROM attendance WHERE student_id = :student_id',
            ['student_id' => $studentId]
        );

        return [
            'rows' => $rows,
            'average' => round($average, 1),
            'attendance' => (float) ($attendance['value'] ?? 0),
            'prediction' => predict_performance((float) $average, (float) ($attendance['value'] ?? 0)),
        ];
    }

    public function upsertMark(int $studentId, int $subjectId, int $examId, int $teacherId, float $marks, float $maxMarks, string $remarks): void
    {
        $percentage = $maxMarks > 0 ? round(($marks / $maxMarks) * 100, 2) : 0;
        $grade = grade_from_percentage($percentage);

        query(
            'INSERT INTO results (student_id, subject_id, exam_id, teacher_id, marks_obtained, percentage, grade, remarks, status)
             VALUES (:student_id, :subject_id, :exam_id, :teacher_id, :marks, :percentage, :grade, :remarks, "submitted")
             ON DUPLICATE KEY UPDATE marks_obtained = VALUES(marks_obtained), percentage = VALUES(percentage), grade = VALUES(grade),
             remarks = VALUES(remarks), status = "submitted", teacher_id = VALUES(teacher_id)',
            [
                'student_id' => $studentId,
                'subject_id' => $subjectId,
                'exam_id' => $examId,
                'teacher_id' => $teacherId,
                'marks' => $marks,
                'percentage' => $percentage,
                'grade' => $grade,
                'remarks' => $remarks,
            ]
        );
    }
}

