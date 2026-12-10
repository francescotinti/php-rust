<?php
try { assert(0 && function() { $s = `ls $dir`; $t = "a{$b}c ${d} $e[0] $f->g"; list(, $a, list($b)) = $c; [$a => $b, "k" => [$c]] = $d; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
