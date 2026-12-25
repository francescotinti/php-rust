<?php
interface I { function f(); function g(); }
abstract class P { abstract function h(); }
echo "start\n";
if (0) { $x = new class { public $p { get; set; } }; $y = new class implements I {}; $z = new class extends P {}; }
function never() { return new class implements I { function f() {} }; }
$ok = new class implements I { function f() {} function g() {} }; echo get_class($ok) === (new ReflectionClass($ok))->name ? "ok\n" : "no\n";
try { $o = new class { abstract function f(); }; } catch (Error $e) { echo $e->getMessage(), "\n"; }
