<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_role('student');
header('Content-Type: text/html');
echo '<!doctype html><title>Result PDF</title><link rel="stylesheet" href="../assets/css/style.css">';
echo '<body class="print-page"><section class="result-card"><h1>Official Result</h1><p>Use browser Print > Save as PDF. For production, connect Dompdf or TCPDF here and embed a QR code.</p><p>Student: ' . e(current_user()['name']) . '</p><div class="qr-box">Verified QR Token</div></section><script>window.print()</script></body>';

