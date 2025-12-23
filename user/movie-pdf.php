<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require_once '../includes/db.php';
require_once '../includes/tcpdf/tcpdf.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid movie ID.");
}

$movie_id = (int) $_GET['id'];

$result = $conn->query("SELECT * FROM movies WHERE id = $movie_id");
if ($result->num_rows === 0) {
    die("Movie not found.");
}
$movie = $result->fetch_assoc();

$pdf = new TCPDF();
$pdf->SetCreator('CineScope');
$pdf->SetAuthor('CineScope');
$pdf->SetTitle($movie['title'] . ' Info');
$pdf->SetMargins(20, 20, 20);
$pdf->AddPage();

$html = '<h1>' . htmlspecialchars($movie['title']) . '</h1>';
$html .= '<p><strong>Genre:</strong> ' . htmlspecialchars($movie['genre']) . '</p>';
$html .= '<p><strong>Year:</strong> ' . htmlspecialchars($movie['year']) . '</p>';
$html .= '<p><strong>Trailer:</strong> <a href="' . htmlspecialchars($movie['trailer_link']) . '">' . htmlspecialchars($movie['trailer_link']) . '</a></p>';
$html .= '<p><strong>Download Link:</strong> <a href="' . htmlspecialchars($movie['download_link']) . '">' . htmlspecialchars($movie['download_link']) . '</a></p>';
$html .= '<p><strong>Description:</strong> ' . nl2br(htmlspecialchars($movie['description'])) . '</p>'; // 👈 Description added here

$style = '
<style>
    body {
        font-family: helvetica;
        font-size: 12pt;
        color: #000;
    }
    h1 {
        color: #228B22;
        border-bottom: 1px solid #ccc;
        padding-bottom: 5px;
        margin-bottom: 10px;
    }
    p {
        margin: 6px 0;
    }
    strong {
        color: #333;
        font-weight: bold;
    }
    a {
        color: blue;
        text-decoration: underline;
    }
</style>';

$html = '
<h1>' . htmlspecialchars($movie['title']) . '</h1>
<p><strong>Genre:</strong> ' . htmlspecialchars($movie['genre']) . '</p>
<p><strong>Year:</strong> ' . htmlspecialchars($movie['year']) . '</p>
<p><strong>Trailer:</strong> <a href="' . htmlspecialchars($movie['trailer_link']) . '">' . htmlspecialchars($movie['trailer_link']) . '</a></p>
<p><strong>Download Link:</strong> <a href="' . htmlspecialchars($movie['download_link']) . '">' . htmlspecialchars($movie['download_link']) . '</a></p>
<p><strong>Description:</strong><br>' . nl2br(htmlspecialchars($movie['description'])) . '</p>
';

$pdf->writeHTML($style . $html, true, false, true, false, '');

$pdf->Output($movie['title'] . '.pdf', 'I'); // I = inline in browser
exit;
?>