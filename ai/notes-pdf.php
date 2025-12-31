<?php
require_once("../vendor/autoload.php");

use Dompdf\Dompdf;

$data = json_decode(file_get_contents("php://input"), true);
$notes = nl2br(htmlspecialchars($data["notes"] ?? ""));

$html = "
<h2 style='text-align:center;'>Aayug Academy - AI Notes</h2>
<hr>
<div style='font-size:14px; line-height:1.6;'>
$notes
</div>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper("A4", "portrait");
$dompdf->render();

header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=Aayug_AI_Notes.pdf");

echo $dompdf->output();
