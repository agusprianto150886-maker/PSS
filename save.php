<?php

$data = [
  "nama" => $_POST['nama'],
  "nip" => $_POST['nip'],
  "instansi" => $_POST['instansi'],
  "hp" => $_POST['hp'],
  "ttd" => $_POST['ttd'],
  "waktu" => date("Y-m-d H:i:s")
];

$file = 'data.json';

if(file_exists($file)){
  $current = json_decode(file_get_contents($file), true);
} else {
  $current = [];
}

$current[] = $data;

file_put_contents($file, json_encode($current, JSON_PRETTY_PRINT));

header("Location: index.php");
?>