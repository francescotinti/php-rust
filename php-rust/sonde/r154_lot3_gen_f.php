<?php
class A {} function mk() { return (function () { try { yield 1; } finally { $x = new A; $y = new A; echo "fin "; } })(); } $g = mk(); $g->current(); unset($g); var_dump(new A, new A, new A);
