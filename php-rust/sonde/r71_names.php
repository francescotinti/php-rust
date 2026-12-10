<?php
try { assert(0 && function() { $a = new \A\B; $b = \A\B::c(); $c = namespace\f(); $d = $x instanceof \Y; function q(\A\B|namespace\C $p): \D {} }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
