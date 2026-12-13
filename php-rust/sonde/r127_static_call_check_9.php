<?php
class A { function m() { return 1; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } function t() { return A::zz() . "|" . A::m(); } } var_dump(A::zz(), (new A)->t()); try { A::m(); } catch (Error $e) { echo $e->getMessage(); }
