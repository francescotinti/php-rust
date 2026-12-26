<?php
$a = new ArrayObject([1, "k" => 2]); var_dump($a); print_r($a); echo "\n"; var_export($a); echo "\n"; $i = new ArrayIterator(["x"]); var_dump($i); var_export($i); echo "\n";
