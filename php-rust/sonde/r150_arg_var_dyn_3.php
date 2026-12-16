<?php
function inc(&$p) { $p++; } $n = "x"; $x = 1; inc($$n); echo $x, "\n";
