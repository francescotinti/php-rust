<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public $a = 1; public $o; public static $so; function __construct(){ $this->o = new stdClass; } function r(){ return $this->o['k']; } function i(){ return isset($this->o['k']); } function e(){ return empty($this->o['k']); } function c(){ return $this->o['k'] ?? 'd'; } function n(){ return isset($this->o['k']['j']); } }
class AA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function offsetGet($k): mixed { return $this->d[$k]; } function offsetSet($k, $v): void { $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
t(1, function(){ return (new P)->r(); });
t(2, function(){ return (new P)->i(); });
t(3, function(){ return (new P)->e(); });
t(4, function(){ return (new P)->c(); });
t(5, function(){ return (new P)->n(); });
t(6, function(){ $a = ['o' => new P]; return $a['o']['k']; });
t(7, function(){ $a = ['o' => new P]; return isset($a['o']['k']); });
t(8, function(){ $a = ['o' => new P]; return $a['o']['k'] ?? 'd'; });
t(9, function(){ $a = ['o' => new P]; return empty($a['o']['k']['z']); });
t(10, function(){ $o = new AA; $o['x'] = new P; return isset($o['x']['k']); });
t(11, function(){ $o = new AA; $o['x'] = new P; return $o['x']['k'] ?? 'd'; });
t(12, function(){ $o = new AA; $o['x'] = new P; return $o['x']['k']; });
t(13, function(){ P::$so = new P; return P::$so['k']; });
t(14, function(){ P::$so = new P; return isset(P::$so['k']); });
t(15, function(){ $o = new P; return "v=$o[k]"; });
t(16, function(){ $o = new P; [$x] = $o; return $x; });
t(17, function(){ $o = new P; ['a' => $x] = $o; return $x; });
t(18, function(){ $o = new P; foreach ($o['a'] as $v) {} return 1; });
t(19, function(){ $o = new P; return strlen($o['a']); });
t(20, function(){ $o = new P; return $o['a']->x; });
t(21, function(){ $o = new P; return $o['a'](); });
t(22, function(){ $o = new ArrayObject(['a' => 1]); return [$o['a'], isset($o['a']), isset($o['z']), $o['z'] ?? 'd', empty($o['a'])]; });
t(23, function(){ $o = new SplFixedArray(2); $o[0] = 5; return [$o[0], isset($o[1]), $o[1] ?? 'd']; });
t(24, function(){ $o = new SplObjectStorage; $k = new stdClass; $o[$k] = 3; return [$o[$k], isset($o[$k])]; });
t(25, function(){ $o = new WeakMap; $k = new stdClass; $o[$k] = 3; return [$o[$k], isset($o[$k]), $o[$k] ?? 'd']; });
t(26, function(){ $o = new ArrayIterator([1, 2]); return [$o[1], isset($o[5]), $o[0] ?? 'd']; });
t(27, function(){ $o = new SplDoublyLinkedList; $o->push(4); return [$o[0], isset($o[0]), isset($o[3])]; });
t(28, function(){ $g = (function(){ yield 1; })(); return $g[0]; });
t(29, function(){ $g = (function(){ yield 1; })(); return isset($g[0]); });
t(30, function(){ $f = fn() => 1; return $f['a'] ?? 'd'; });
t(31, function(){ $o = new P; return isset($o['a'], $o['b']); });
t(32, function(){ $o = new P; return $o[0][1] ?? 'd'; });
t(33, function(){ $o = null; return [$o['a'] ?? 'd', isset($o['a']['b'])]; });
t(34, function(){ $o = new P; return array_key_exists('a', $o); });
t(35, function(){ $o = new P; $x = &$o['a']; return 1; });
t(36, function(){ $o = new P; return (function(&$r){ return 1; })($o['a']); });
t(37, function(){ $o = new AA; $o['x'] = 1; return [isset($o['x']['k']), $o['x']['k'] ?? 'd']; });
t(38, function(){ $e = new Exception('m'); return $e['x'] ?? 'd'; });
t(39, function(){ $o = new P; return isset($o->o['k']); });
t(40, function(){ $o = new P; return $o->o['k'] ?? 'd'; });
t(41, function(){ $o = new P; return $o->o['k']; });
t(42, function(){ $o = new P; return empty($o->o['k']); });
t(43, function(){ $o = new P; return isset($o->a['k']); });
