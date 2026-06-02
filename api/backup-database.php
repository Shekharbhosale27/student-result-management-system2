<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('admin');
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="srms-backup-note.txt"');
echo "Run this on the server for a full backup:\n";
echo "mysqldump --single-transaction --routines --triggers -u " . DB_USER . " -p " . DB_NAME . " > srms-backup.sql\n";
audit('backup_instructions_downloaded');

