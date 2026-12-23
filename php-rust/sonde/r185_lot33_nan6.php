<?php
$n = NAN; $a = [1]; var_dump(implode("-", [$n, 2]), str_replace("N", "x", $n), strlen($n), trim($n), $n . "", array_sum([$n]), strtoupper($n), in_array($n, ["NAN"]), array_search("NAN", [$n]), "NAN" == $n, $a[0] . $n, sprintf("%s", $n), str_pad($n, 5), ucfirst($n), htmlspecialchars($n), md5($n) === md5("NAN"), var_export($n, true));
