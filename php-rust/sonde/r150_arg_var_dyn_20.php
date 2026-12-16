<?php
function setv(&$p) { $p = 5; } $n = "q"; setv(p: $$n); var_dump($q);
