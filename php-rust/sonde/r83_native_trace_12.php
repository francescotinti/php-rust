<?php
function cmp($a, $b) { echo (new Exception)->getTraceAsString(), "\n"; return 0; } $a = [2, 1]; usort($a, "cmp");
