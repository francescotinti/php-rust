<?php
try { assert(0 && function() { for ($i = 0, $j = 1; $i < 3; $i++, $j--): echo $i; endfor; while ($x): $x--; endwhile; foreach ($a as $v): echo $v; endforeach; switch ($a): case 1: echo 1; endswitch; }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
