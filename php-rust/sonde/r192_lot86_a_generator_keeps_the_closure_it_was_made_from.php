<?php
class A { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "A{$this->n} dies\n"; } }
$f = function () { yield 1; yield 2; }; $r = WeakReference::create($f); $g = $f(); unset($f); var_dump($r->get() === null); foreach ($g as $v) { } var_dump($r->get() === null); unset($g); var_dump($r->get() === null);
$f = (function () { yield 1; })->bindTo(new A(2)); $g = $f(); unset($f); echo "1\n"; foreach ($g as $v) { } echo "2\n"; unset($g); echo "3\n";
function mk() { $a = new A(3); return function () use ($a) { yield 1; }; } $g = mk()(); echo "1\n"; foreach ($g as $v) { } echo "2\n"; unset($g); echo "3\n";
