<?php
class P {} interface I {} $o = new class extends P { function m(int $a = null) { return function (int $b = null) {}; } protected function __isset($n) {} }; $p = new class implements I { function m(int $a = null) {} }; echo "ok\n";
