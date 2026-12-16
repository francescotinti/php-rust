<?php
function nm() { echo "nm "; return "v"; } function first() { echo "first "; return 1; } function two($a, $b) { return $a . $b; } $v = "V"; echo two(first(), ${nm()}), "\n";
