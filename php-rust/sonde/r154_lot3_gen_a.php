<?php
class A {} function mk() { return (function () { try { yield 1; yield 2; } finally { $x = new A; echo "fin "; } })(); } $g = mk(); $g->current(); unset($g); var_dump(new A);
