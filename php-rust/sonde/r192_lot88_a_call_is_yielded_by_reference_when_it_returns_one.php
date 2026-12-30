<?php
function &same(&$v) { return $v; }
function byval(&$v) { return $v; }
class A { static function &sm(&$v) { return $v; } function &m(&$v) { return $v; } }
function &gen(&$v) { yield same($v); yield A::sm($v); yield (new A)->m($v); yield byval($v); }
$x = "a";
foreach (gen($x) as &$r) { $r .= "+"; }
var_dump($x);
