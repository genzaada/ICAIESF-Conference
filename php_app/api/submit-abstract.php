<?php
/**
 * API Endpoint: Paper / Abstract Submission (Retired)
 * ICAIESF 2027 operates as a static informational portal.
 */

http_response_code(410);
header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

echo json_encode([
    'success' => false,
    'status'  => 410,
    'message' => 'The direct paper submission API endpoint has been retired for ICAIESF 2027. All conference submissions are managed exclusively through the Microsoft CMT portal at https://cmt3.research.microsoft.com/ICAIESF2027.',
    'submission_url' => 'https://cmt3.research.microsoft.com/ICAIESF2027'
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
exit;
