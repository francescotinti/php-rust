<?php
function f() {} class C { function __destruct() { echo "D\n"; } } $gen = function ($c) use (&$gen) { f($gen, yield); }; $gen = $gen(new C); foreach ($gen as $v) { break; } $gen = null; echo gc_collect_cycles(), "\n"; echo "END\n";
