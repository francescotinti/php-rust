<?php
$f = 1.75; ini_set('precision', 14); var_dump($f <=> "1.75abc", $f == "1.75abc", $f < "1.75abc"); ini_set('precision', 0); var_dump($f <=> "1.75abc", $f < "1.75abc", $f > "1.75abc"); ini_set('precision', 2); var_dump($f <=> "1.8", $f <=> "1.8x", 0.1 + 0.2 <=> "0.3x"); ini_set('precision', -1); var_dump(0.1 + 0.2 <=> "0.30000000000000004x", $f <=> "1.75");
