<?php
try { assert(0 && static function &(int $a): void { yield; yield $a; $x = yield $k => $v; $y = (yield) + 1; print "x"; exit(1); }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
