<?php
$file = fopen("example.txt", "w");

$text = "This is a file handling example in PHP";

fwrite($file, $text);

fclose($file);

echo "Data written successfully.";
?>