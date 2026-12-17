<?php
class A {} $t = function () { $g = (function () { try { yield 1; yield 2; } finally { $c = static function () {}; $c->bindTo(null); echo "fin "; } })(); $g->current(); unset($g); return "ok"; }; echo $t(), "\n"; var_dump(new A, new A);
