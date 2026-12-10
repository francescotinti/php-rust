<?php
$a = [1]; [$x] = $a; list("k" => $y) = ["k" => 2]; echo $x, $y;
echo "Done\n";
