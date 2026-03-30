<?php
require 'vendor/autoload.php';

use Dompdf\Dompdf;

$data = json_decode(file_get_contents("data.json"), true);

$html = "<h2>Data Absensi</h2><table border='1' cellpadding='5'>
<tr>
<th>Nama</th>
<th>NIP</th>
<th>Instansi</th>
<th>HP</th>
<th>TTD</th>
</tr>";

foreach($data as $d){
  $html .= "<tr>
  <td>{$d['nama']}</td>
  <td>{$d['nip']}</td>
  <td>{$d['instansi']}</td>
  <td>{$d['hp']}</td>
  <td><img src='{$d['ttd']}' width='100'></td>
  </tr>";
}

$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("absensi.pdf");
?>