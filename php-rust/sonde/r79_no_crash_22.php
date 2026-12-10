<?php
$a = [3, 1]; $a[] =& $a; sort($a); echo count($a), "\n"; array_push($a, 5); echo count($a), "\n"; echo array_pop($a), "\n";
