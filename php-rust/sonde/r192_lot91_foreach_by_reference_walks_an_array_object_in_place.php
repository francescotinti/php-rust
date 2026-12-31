<?php
function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } class AI3 extends ArrayIterator {} class T { public $a = 1; public $b = 2; } class AG implements IteratorAggregate { function __construct(public $i) {} function getIterator(): Iterator { return $this->i; } }
t('ao write', function () { $o = new ArrayObject([1, 2, 3]); foreach ($o as &$v) { $v *= 2; } unset($v); return $o->getArrayCopy(); });
t('ai write', function () { $o = new ArrayIterator(['a' => 1, 'b' => 2]); foreach ($o as $k => &$v) { $v = "$k!"; } unset($v); return $o->getArrayCopy(); });
t('ai3 write', function () { $o = new AI3([1, 2]); foreach ($o as &$v) { $v++; } unset($v); return $o->getArrayCopy(); });
t('ao append', function () { $o = new ArrayObject([1, 2]); $n = 0; foreach ($o as &$v) { if ($n++ < 2) { $o[] = 9; } } unset($v); return [$n, $o->getArrayCopy()]; });
t('ao break', function () { $o = new ArrayObject([1, 2, 3]); foreach ($o as &$v) { $v = 0; break; } unset($v); return $o->getArrayCopy(); });
t('ao obj', function () { $x = new T; $o = @new ArrayObject($x); foreach ($o as $k => &$v) { $v = $v * 10; } unset($v); return $x; });
t('ag(ai)', function () { $i = new ArrayIterator([1, 2]); $o = new AG($i); foreach ($o as &$v) { $v = 7; } unset($v); return $i->getArrayCopy(); });
t('ao nested', function () { $o = new ArrayObject([[1], [2]]); foreach ($o as &$v) { $v[] = 5; } unset($v); return $o->getArrayCopy(); });
t('ao itclass', function () { $o = new ArrayObject([1, 2], 0, 'AI3'); foreach ($o as &$v) { $v = 4; } unset($v); return $o->getArrayCopy(); });
t('ai pos after', function () { $o = new ArrayIterator([1, 2, 3]); foreach ($o as &$v) { if ($v == 2) break; } unset($v); return [$o->valid(), $o->key()]; });
t('ao unset in loop', function () { $o = new ArrayObject([1, 2, 3]); $n = 0; foreach ($o as $k => &$v) { $n++; if ($k == 0) unset($o[1]); } unset($v); return [$n, $o->getArrayCopy()]; });
t('ao byval still', function () { $o = new ArrayObject([1, 2]); foreach ($o as $v) { $v = 9; } return $o->getArrayCopy(); });
