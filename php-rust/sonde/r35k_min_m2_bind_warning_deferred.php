<?php
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }
class A { private $p = 'ap'; function m() { return 'A.m'; } static function s() { return 'A.s'; } }
class B extends A { }
t(1, function () { $c = (new A)->m(...); $d = @$c->bindTo(null); return $d === null; });
t(2, function () { $d = @Closure::bind(fn() => 1, null, 'ArrayObject'); return $d === null; });
t(3, function () { $c = static fn() => 1; $d = @$c->bindTo(new A); return $d === null; });
t(4, function () { $c = Closure::fromCallable([new A, 'm']); $d = @Closure::bind($c, new B, B::class); return $d === null; });
t(5, function () { $c = (new A)->m(...); $d = @$c->call(new stdClass); return $d === null; });
t(6, function () { $o = new ArrayObject([1]); $d = @Closure::bind(function () { return $this->storage ?? 'none'; }, $o, ArrayObject::class); return $d === null ? 'fallback:' . count($o) : $d(); });
set_error_handler(function ($n, $s) { throw new ErrorException($s, 0, $n); });
t(7, function () { $c = (new A)->m(...); try { $d = $c->bindTo(null); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(8, function () { try { $d = Closure::bind(fn() => 1, null, 'ArrayObject'); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(9, function () { $c = static fn() => 1; try { $d = $c->bindTo(new A); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(10, function () { $c = (new A)->m(...); try { $d = $c->bindTo(new B, 'B'); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
t(11, function () { $c = (new A)->m(...); $d = @$c->bindTo(null); return $d === null ? 'silenced' : 'bound'; });
t(12, function () { $r = []; foreach ([new A, new B] as $o) { try { $r[] = Closure::bind($o->m(...), null, A::class) === null; } catch (ErrorException $e) { $r[] = 'c'; } } return $r; });
t(14, function () { $c = static function () { return 1; }; try { $d = $c->bindTo(new A); } catch (ErrorException $e) { return 'caught-in-place'; } return 'not caught'; });
restore_error_handler();
t(13, function () { echo '[a]'; $c = (new A)->m(...); $d = $c->bindTo(null); echo '[b]'; return 1; });
