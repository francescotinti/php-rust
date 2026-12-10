<?php
$a = ["k" => [2, 1]]; $r =& $a["k"]; $a["k"][] =& $r; rsort($a["k"]); echo count($a["k"]), "\n"; echo array_pop($a["k"]) === null ? "n" : "v", "\n";
