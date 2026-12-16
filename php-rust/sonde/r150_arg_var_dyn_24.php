<?php
function rd($p) { $p[] = 1; return count($p); } $n = "a"; $a = [1]; echo rd($$n), count($a), "\n";
