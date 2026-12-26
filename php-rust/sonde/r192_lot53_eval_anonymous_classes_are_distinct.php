<?php
function anon() { static $i = 0; return eval(sprintf('return new class { private $prop%s; function id() { return %s; } };', ++$i, $i)); }
$a = anon(); $b = anon(); var_dump($a->id(), $b->id(), get_class($a) === get_class($b), $a instanceof $b, $a, $b);
function fresh($body) { return eval("return new class { function v() { return $body; } };"); }
var_dump(fresh('1')->v(), fresh('"two"')->v(), fresh('[3]')->v());
$loop = []; foreach ([1, 2, 3] as $i) { $loop[] = eval("return new class { const K = $i; };"); } echo $loop[0]::K, $loop[1]::K, $loop[2]::K, "\n";
$e1 = eval('return new class extends ArrayObject {};'); $e2 = eval('return new class implements Countable { function count(): int { return 4; } };');
var_dump($e1 instanceof ArrayObject, count($e2), explode("\0", get_class($e1))[0], explode("\0", get_class($e2))[0]);
$mk = function() { return new class {}; }; var_dump(get_class($mk()) === get_class($mk()));
eval('function ef() { return new class { function z() { return "z"; } }; }'); var_dump(ef()->z(), get_class(ef()) === get_class(ef()));
