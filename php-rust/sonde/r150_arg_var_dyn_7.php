<?php
function setv(&$p) { $p = 5; } $n = "a"; $a = []; setv($$n["k"]); sort($$n); var_dump($a);
