<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), '@', $e->getLine(); } echo "\n"; }

class Res { static $log = []; public $n; function __construct($n) { $this->n = $n; self::$log[] = "open$n"; } function close() { self::$log[] = "close{$this->n}"; } }
class Lazy implements IteratorAggregate { private $src; function __construct($src) { $this->src = $src; }
  static function range($a, $b) { return new self(function() use ($a, $b) { for ($i = $a; $i <= $b; $i++) { yield $i; } }); }
  function getIterator(): Traversable { return ($this->src)(); }
  function map(callable $f) { return new self(function() use ($f) { foreach ($this as $k => $v) { yield $k => $f($v); } }); }
  function filter(callable $f) { return new self(function() use ($f) { foreach ($this as $k => $v) { if ($f($v)) yield $k => $v; } }); }
  function take($n) { return new self(function() use ($n) { if ($n <= 0) return; foreach ($this as $k => $v) { yield $k => $v; if (--$n <= 0) break; } }); }
  function chunk($n) { return new self(function() use ($n) { $c = []; foreach ($this as $v) { $c[] = $v; if (count($c) == $n) { yield $c; $c = []; } } if ($c) yield $c; }); }
  function tapErr(callable $f) { return new self(function() use ($f) { foreach ($this as $k => $v) { try { yield $k => $f($v); } catch (DomainException $e) { yield $k => 'E' . $e->getMessage(); } finally { Res::$log[] = "t$v"; } } }); }
  function all() { return iterator_to_array($this, false); } }
function reader($n) { $r = new Res($n); try { foreach (['a', 'b', 'c'] as $i => $line) { $got = yield $i => $n . $line; if ($got) { Res::$log[] = "got$got"; } } return 'eof' . $n; } finally { $r->close(); } }
function walk(array $t, $d = 0) { foreach ($t as $k => $v) { if (is_array($v)) { try { $c = yield from walk($v, $d + 1); yield "$k:$c"; } catch (DomainException $e) { yield "$k!"; } } else { if ($v === 'x') throw new DomainException($k); yield str_repeat('-', $d) . $k; } } return count($t); }
function sched(array $tasks) { $out = []; while ($tasks) { foreach ($tasks as $id => $t) { try { if (!$t->valid()) { $out[] = "$id:ret=" . $t->getReturn(); unset($tasks[$id]); continue; } $out[] = "$id:" . $t->current(); $t->send("s$id"); } catch (DomainException $e) { $out[] = "$id:died"; unset($tasks[$id]); } } } return $out; }
function task($id, $n) { for ($i = 0; $i < $n; $i++) { $x = yield "$id.$i"; if ($id === 'B' && $i == 1) throw new DomainException('b'); } return "$id-done"; }
function counter() { $i = 0; try { while (true) { $cmd = yield $i++; if ($cmd === 'stop') return 'stopped'; } } finally { Res::$log[] = 'cfin'; } }
function kv() { yield 'a' => 1; yield 'a' => 2; yield 3; yield 'b' => 4; yield 5; }
function &refgen(array &$a) { foreach ($a as &$v) { yield $v; } }
t(1, fn() => Lazy::range(1, 10)->filter(fn($x) => $x % 2)->map(fn($x) => $x * $x)->take(3)->all());
t(2, fn() => Lazy::range(1, 7)->chunk(3)->all());
t(3, function() { Res::$log = []; $r = Lazy::range(1, 4)->tapErr(function($v) { if ($v == 2) throw new DomainException('two'); return $v * 10; })->all(); return [$r, Res::$log]; });
t(4, function() { Res::$log = []; $o = []; foreach (reader(1) as $k => $v) { $o[] = "$k=$v"; if ($k == 1) break; } $o[] = 'after'; return [$o, Res::$log]; });
t(5, function() { Res::$log = []; $g = reader(2); $o = [$g->current()]; $o[] = $g->send('X'); $o[] = $g->send(null); $g->next(); $o[] = $g->valid(); $o[] = $g->getReturn(); return [$o, Res::$log]; });
t(6, function() { Res::$log = []; $o = []; foreach ([1, 2] as $n) { try { foreach (reader($n) as $k => $v) { if ($n == 1 && $k == 1) throw new DomainException('stop'); $o[] = $v; } } catch (DomainException $e) { $o[] = 'caught'; } } return $o; });
t(7, fn() => iterator_to_array(walk(['a' => 1, 'b' => ['c' => 1, 'd' => ['e' => 'x'], 'f' => 2], 'g' => ['h' => 1]]), false));
t(8, function() { $g = walk(['a' => ['b' => 1]]); $o = []; foreach ($g as $v) { $o[] = $v; } $o[] = $g->getReturn(); return $o; });
t(9, fn() => sched(['A' => task('A', 2), 'B' => task('B', 3), 'C' => task('C', 1)]));
t(10, function() { Res::$log = []; $c = counter(); $o = [$c->current(), $c->send('go'), $c->send('go'), $c->send('stop'), $c->valid(), $c->getReturn()]; return [$o, Res::$log]; });
t(11, fn() => [iterator_to_array(kv(), false), iterator_to_array(kv(), true)]);
t(12, function() { $a = [1, 2, 3]; foreach (refgen($a) as &$v) { $v *= 2; } unset($v); return $a; });
t(13, function() { $g = (function() { try { $x = yield 1; yield "got $x"; } catch (Exception $e) { yield 'caught ' . $e->getMessage(); } finally { echo '[f]'; } })(); $o = [$g->current(), $g->send('hello')]; $g->next(); $o[] = $g->valid(); return $o; });
t(14, function() { $o = []; $g = (function() { $r = yield from [1, 2]; $s = yield from (function() { yield 3; return 'inner'; })(); yield $s; return 'outer'; })(); foreach ($g as $k => $v) { $o[] = "$k=>$v"; } $o[] = $g->getReturn(); return $o; });
t(15, function() { $gen = (function() { foreach ([1, 2, 3] as $i) { try { yield $i; } finally { echo "[f$i]"; } } })(); $o = []; foreach ($gen as $v) { $o[] = $v; } return $o; });
t(16, function() { $o = []; $g = (function() { $n = 0; while ($n < 3) { try { $v = yield $n; if ($v === 'bad') throw new DomainException('bad'); $n++; } catch (DomainException $e) { yield 'err'; $n = 10; } } return $n; })(); $o[] = $g->current(); $o[] = $g->send('ok'); $o[] = $g->send('bad'); $g->next(); $o[] = $g->valid(); $o[] = $g->getReturn(); return $o; });
t(17, function() { $o = []; $zip = function(iterable ...$its) { $its = array_map(fn($i) => is_array($i) ? new ArrayIterator($i) : $i, $its); foreach ($its as $i) $i->rewind(); while (true) { $row = []; foreach ($its as $i) { if (!$i->valid()) return; $row[] = $i->current(); $i->next(); } yield $row; } }; foreach ($zip([1, 2, 3], Lazy::range(7, 8)->getIterator(), ['a', 'b', 'c']) as $r) { $o[] = implode('', $r); } return $o; });
t(18, function() { $o = []; $g = (function() { try { yield 1; yield 2; } finally { yield 'cleanup'; } })(); foreach ($g as $v) { $o[] = $v; } return $o; });
t(19, function() { $fib = (function() { [$a, $b] = [0, 1]; while (true) { yield $a; [$a, $b] = [$b, $a + $b]; } })(); $o = []; foreach ($fib as $i => $f) { if ($i >= 10) break; $o[] = $f; } return $o; });
t(20, function() { $o = []; $g = (function() { $data = []; while (count($data) < 3) { $data[] = yield count($data); } return $data; })(); foreach (['a', 'b', 'c'] as $x) { $g->current(); $g->send($x); } return [$g->valid(), $g->getReturn()]; });
t(21, function() { $o = []; $outer = (function() { foreach ([1, 2] as $a) { $inner = (function() use ($a) { foreach ([10, 20] as $b) { try { if ($a == 2 && $b == 20) throw new DomainException('z'); yield $a + $b; } catch (DomainException $e) { yield 'E'; } } })(); yield from $inner; } })(); foreach ($outer as $v) { $o[] = $v; } return $o; });
t(22, function() { $o = []; $g = (function() { $u = 5; try { yield $u; $x = yield $u => $u; yield $x; } finally { echo '[fin]'; } })(); foreach ($g as $k => $v) { $o[] = [$k, $v]; } return $o; });
t(23, function() { $o = []; $g = (function() { try { $v = 1; yield $v; $v = "5 apples" + 1; yield $v; } catch (ErrorException $e) { yield 'EE'; } })(); set_error_handler(function($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); }); try { foreach ($g as $v) { $o[] = $v; } } finally { restore_error_handler(); } return $o; });
t(24, function() { $o = []; $g = (function() { try { $a = []; $v = $a['k']; yield $v; yield 2; } catch (ErrorException $e) { yield 'EE'; yield 'more'; } })(); set_error_handler(function($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); }); try { foreach ($g as $v) { $o[] = $v; } } finally { restore_error_handler(); } return $o; });
t(25, function() { $o = []; $g = (function() { try { yield 1; $v = $nope; yield $v; yield 3; } catch (ErrorException $e) { yield 'EE'; } finally { echo '[gf]'; } })(); set_error_handler(function($n, $s, $f, $l) { throw new ErrorException($s, 0, $n, $f, $l); }); try { foreach ($g as $v) { $o[] = $v; } } finally { restore_error_handler(); } return $o; });
t(26, function() { $o = []; $g = (function() { $i = 0; try { while ($i < 3) { $v = $i++; yield $v; } } finally { echo '[gf]'; } })(); foreach ($g as $v) { $o[] = $v; if ($v == 1) break; } unset($g); return $o; });
t(27, function() { $o = []; $g = (function() { try { $s = 'k'; $t = 'v'; yield $s => $t; yield $t => $s; } finally { } })(); return iterator_to_array($g); });
t(28, function() { $g = (function() { try { $v = [1, 2]; yield $v; $v[] = 3; yield $v; } finally { } })(); $o = []; foreach ($g as $x) { $x[] = 'm'; $o[] = $x; } return $o; });
t(29, function() { $g = (function() { try { $o = new stdClass; $o->n = 1; yield $o; $o->n++; yield $o; } finally { } })(); $r = []; foreach ($g as $x) { $r[] = $x->n; $x->n += 10; } return $r; });
t(30, function() { $o = []; $g = (function() { static $calls = 0; $calls++; try { $c = $calls; yield $c; global $GG; $GG = 'g'; yield $GG; } finally { } }); foreach ([1, 2] as $_) { foreach ($g() as $v) { $o[] = $v; } } return $o; });
