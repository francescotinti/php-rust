<?php
$a = [1]; [&$f] = ($a); $f = 9; var_dump($a); $o = new stdClass; $o->p = [1]; [&$g] = $o->p; $g = 5; var_dump($o);
