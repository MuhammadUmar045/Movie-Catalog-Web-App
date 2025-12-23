<?php
session_start();

// Only logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';
require_once '../includes/tcpdf/tcpdf.php'; // Make sure this path is correct

if (!isset($_GET['id'])) {
    die("❌ Movie ID not specified.");
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM movies WHERE id = $id");

if ($result->num_rows === 0) {
    die("❌ Movie not found.");
}

$movie = $result->fetch_assoc();

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document info
$pdf->SetCreator('CineScope');
$pdf->SetAuthor('CineScope');
$pdf->SetTitle($movie['title']);
$pdf->SetMargins(20, 20, 20, true);

// Add a page
$pdf->AddPage();

// HTML content
$html = <<<HTML
<h1>{$movie['title']}</h1>
<p><strong>Genre:</strong> {$movie['genre']}</p>
<p><strong>Release Year:</strong> {$movie['year']}</p>
<p><strong>Description:</strong> {$movie['description']}</p>
<p><strong>Trailer Link:</strong> <a href="{$movie['trailer_link']}">Watch Trailer</a></p>
<p><strong>Download Link:</strong> <a href="{$movie['download_link']}">Download</a></p>
HTML;

$pdf->writeHTML($html, true, false, true, false, '');

// Output the PDF
$pdf->Output("{$movie['title']}_info.pdf", 'I');
exit;