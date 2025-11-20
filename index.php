<?php

$numbers = [98, 23, 44, 66,99, 12,45];

$sum = 0;
$counter = 0;

foreach ($numbers as $key => $number) {
  
  if ($number % 2 == 0) {
    $sum += $number;
    $counter++;
  }
}

$avg = $sum / $counter;

echo($avg);