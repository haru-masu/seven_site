<?php
require __DIR__.'/db.php';
header('Content-Type: text/plain; charset=UTF-8');

$vars = $mysqli->query("SHOW VARIABLES LIKE 'character_set_%'");
while ($r = $vars->fetch_row()) echo implode("\t",$r),"\n";

echo "\n---- SAMPLE ----\n";
$res = $mysqli->query("SELECT product_name, HEX(product_name) hex FROM products LIMIT 5");
while ($r = $res->fetch_assoc()) {
  echo $r['product_name']," | HEX=", $r['hex'], "\n";
}
