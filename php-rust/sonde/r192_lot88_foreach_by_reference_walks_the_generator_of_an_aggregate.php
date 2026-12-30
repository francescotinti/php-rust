<?php
class T implements IteratorAggregate { public $d = [1, 2, 3]; function &getIterator(): Traversable { foreach ($this->d as $k => &$v) { yield $k => $v; } } }
class U implements IteratorAggregate { function __construct(public $t) {} function getIterator(): Traversable { return $this->t; } }
class V implements IteratorAggregate { function getIterator(): Traversable { yield 1; } }
$t = new T;
foreach ($t as &$v) { $v *= -1; }
unset($v);
foreach (new U($t) as $k => &$v) { $v += $k; }
unset($v);
echo implode(",", $t->d), "\n";
$w = new V;
try { foreach ($w as &$v) {} } catch (Exception $e) { echo $e->getMessage(), "\n"; }
