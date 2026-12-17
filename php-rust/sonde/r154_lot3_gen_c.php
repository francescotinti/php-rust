<?php
class A {} function gen() { $l = new A; try { yield 1; yield 2; } finally { $x = new A; echo "fin "; } } $g = gen(); $g->current(); unset($g); var_dump(new A, new A, new A);
