<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class RA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class VA implements ArrayAccess { public $d = ['a' => [1], 'o' => null]; function __construct() { $this->d['o'] = new stdClass; } function offsetExists($k): bool { return isset($this->d[$k]); } function offsetGet($k): mixed { return $this->d[$k] ?? null; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class SubAO extends ArrayObject { function offsetGet($k): mixed { echo "[get $k]"; return parent::offsetGet($k); } }
class H { public $ra; public $va; public $ao; static $s; function __construct(){ $this->ra = new RA; $this->va = new VA; $this->ao = new ArrayObject(['a' => [1]]); } function w(){ $this->ra['k'][] = 1; $this->ao['a'][] = 2; $x = &$this->ra['z']; $x = 7; return [$this->ra->d, (array)$this->ao]; } }
t(1, function(){ $o = new RA; $o['m']['n'] = 1; $o['m']['p'][] = 2; return $o->d; });
t(2, function(){ $o = new VA; $o['a']['n'] = 1; return $o->d['a']; });
t(3, function(){ $o = new VA; $o['o']->p = 1; $x = &$o['o']; return [$o->d['o'], $x]; });
t(4, function(){ $o = new VA; $x = &$o['a']; $x[] = 9; return $o->d['a']; });
t(5, function(){ $o = new ArrayObject(['a' => [1]]); $o['a'][] = 2; $o['b']['c'] = 3; return (array)$o; });
t(6, function(){ $o = new ArrayObject([1, 2]); $x = &$o[0]; $x = 9; $y = &$o['new']; return (array)$o; });
t(7, function(){ $o = new ArrayIterator([1, 2]); $x = &$o[1]; $x = 9; return $o->getArrayCopy(); });
t(8, function(){ $o = new SubAO(['a' => [1]]); $x = &$o['a']; $x = 5; return (array)$o; });
t(9, function(){ $o = new SubAO(['a' => [1]]); $o['a'][] = 5; return (array)$o; });
t(10, function(){ return (new H)->w(); });
t(11, function(){ H::$s = new RA; $x = &H::$s['q']; $x = 3; H::$s['r']['s'] = 4; return H::$s->d; });
t(12, function(){ $o = new RA; unset($o['m']['n']); $o['m'] = ['n' => 1, 'k' => 2]; unset($o['m']['n']); return $o->d; });
t(13, function(){ $o = new ArrayObject(['a' => ['x' => 1, 'y' => 2]]); unset($o['a']['x']); return (array)$o; });
t(14, function(){ $o = new RA; foreach ([1, 2] as $o['it']) {} return $o->d; });
t(15, function(){ $o = new RA; $f = function(&$r){ $r = 4; }; $f($o['q']); $f($o['w']['e']); return $o->d; });
t(16, function(){ $o = new ArrayObject([]); $f = function(&$r){ $r[] = 4; }; $f($o['q']); return (array)$o; });
t(17, function(){ $o = new RA; $x = &$o['a']['b']; $x = 1; $y = &$o['a']['c']['d']; $y = 2; return $o->d; });
t(18, function(){ $o = new RA; $o['n']++; $o['n'] += 5; $o['s'] .= 'x'; return $o->d; });
t(19, function(){ $o = new RA; [$o['a'], $o['b']] = [1, 2]; return $o->d; });
t(20, function(){ $o = new SplFixedArray(2); $o[0] = [1]; $o[0][] = 2; return $o->toArray(); });
t(21, function(){ $o = new SplObjectStorage; $k = new stdClass; $o[$k] = [1]; $o[$k][] = 2; return $o[$k]; });
t(22, function(){ $o = new RA; $o['a'] = 1; $x = &$o['a']; unset($x); $x = 5; return $o->d; });
t(23, function(){ $o = new RA; $g = function() use ($o) { global $zz; $zz = $o; }; $g(); global $zz; $r = &$zz['g']; $r = 1; return $o->d; });
t(24, function(){ $a = [new RA]; $x = &$a[0]['k']; $x = 2; $a[0]['l']['m'] = 3; return $a[0]->d; });
t(25, function(){ $o = new RA; $o['list'] = [3, 1, 2]; sort($o['list']); array_push($o['list'], 9); return $o->d; });
t(26, function(){ $o = new ArrayObject(['list' => [3, 1, 2]]); sort($o['list']); return (array)$o; });
t(27, function(){ $o = new VA; sort($o['a']); return $o->d['a']; });
t(28, function(){ $o = new ArrayObject([1]); $o[] = 2; $x = &$o[]; $x = 3; return (array)$o; });
