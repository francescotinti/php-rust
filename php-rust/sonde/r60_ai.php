<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class RA implements ArrayAccess { public $d = []; function offsetExists($k): bool { return isset($this->d[$k]); } function &offsetGet($k): mixed { echo "[get]"; if (!isset($this->d[$k])) $this->d[$k] = null; return $this->d[$k]; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
class VA implements ArrayAccess { public $d = ['n' => 1]; function offsetExists($k): bool { return isset($this->d[$k]); } function offsetGet($k): mixed { echo "[get]"; return $this->d[$k] ?? null; } function offsetSet($k, $v): void { echo "[set]"; $this->d[$k] = $v; } function offsetUnset($k): void { unset($this->d[$k]); } }
t(1, function(){ $o = new RA; $r = $o['n']++; return [$r, $o->d]; });
t(2, function(){ $o = new RA; $r = ++$o['n']; return [$r, $o->d]; });
t(3, function(){ $o = new RA; $r = $o['n']--; return [$r, $o->d]; });
t(4, function(){ $o = new VA; $r = $o['n']++; return [$r, $o->d]; });
t(5, function(){ $o = new VA; $r = ++$o['n']; return [$r, $o->d]; });
t(6, function(){ $o = new VA; $r = --$o['zz']; return [$r, $o->d]; });
t(7, function(){ $o = new ArrayObject(['n' => 1]); $r = $o['n']++; $s = ++$o['n']; $o['m']++; return [$r, $s, $o->getArrayCopy()]; });
t(8, function(){ $o = new RA; $r = ($o['n'] += 5); return [$r, $o->d]; });
t(9, function(){ $o = new VA; $r = ($o['n'] .= 'x'); $o['q'] ??= 4; return [$r, $o->d]; });
t(10, function(){ $o = new ArrayObject(['n' => 1]); $o['n'] += 2; $o['z'] ??= 7; $o['n'] ??= 9; return $o->getArrayCopy(); });
t(11, function(){ $o = new RA; $o['q'] ??= 4; $o['q'] ??= 5; return $o->d; });
t(12, function(){ $o = new SplFixedArray(1); $o[0] = 1; $o[0]++; ++$o[0]; return $o->toArray(); });
t(13, function(){ $o = new ArrayObject([1, 2]); return [(array)$o, (array)new ArrayIterator(['a' => 1]), count((array)new ArrayObject(new ArrayObject([5])))]; });
t(14, function(){ $o = new class([1]) extends ArrayObject { public $pub = 'p'; }; return [(array)$o, get_object_vars($o)]; });
