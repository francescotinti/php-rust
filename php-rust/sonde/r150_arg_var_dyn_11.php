<?php
$f = function (&$p) { $p = 3; }; $n = "z"; $f($$n); var_dump($z);
