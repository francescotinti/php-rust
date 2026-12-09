<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\NoDiscard] function nd(): int { return 1; }
#[\NoDiscard("why")] function &ndr(): array { static $a = [1]; return $a; }
class C { #[\NoDiscard] static function s(): int { return 2; } #[\NoDiscard] function m(): int { return 3; } #[\NoDiscard] function __invoke() { return 4; } function in() { $this->m(); self::s(); static::s(); return $this->m(); } }
class R { public function __construct(public readonly int $a = 1, protected readonly array $b = [], private readonly ?R $c = null) {} function __clone() { echo "[clone]"; } function w(array $x) { return clone($this, $x); } function dump() { return [$this->a, $this->b, $this->c?->a]; } }
class R2 extends R { function w2(array $x) { return clone($this, $x); } }
class Hk { public int $n = 0 { set(int $v) { echo "[set $v]"; $this->n = $v * 2; } } public $dyn; function __set($k, $v) { echo "[__set $k]"; } }
t(1, function(){ nd(); $x = nd(); $y = nd() + 1; return [nd(), $x, $y]; });
t(2, function(){ if (nd()) { nd(); } return 1; });
t(3, function(){ C::s(); (new C)->m(); $c = new C; $c(); $c->m(); return 1; });
t(4, function(){ return (new C)->in(); });
t(5, function(){ $f = 'nd'; $f(); $g = nd(...); $g(); call_user_func('nd'); array_map('nd', [1]); return 1; });
t(6, function(){ (void)nd(); (void)C::s(); (void)(new C)->m(); (void)1; return 1; });
t(7, function(){ ndr(); @nd(); nd() ?: 0; for (nd(); false;) {} return 1; });
t(8, function(){ $r = new R(1, [1], new R(7)); $s = $r->w(['a' => 2, 'b' => [2], 'c' => null]); return [$r->dump(), $s->dump()]; });
t(9, function(){ $r = new R2; $s = $r->w2(['a' => 5, 'b' => [9]]); return $s->dump(); });
t(10, function(){ $r = new R2; return $r->w2(['c' => null])->dump(); });
t(11, function(){ $r = new R; return clone($r, ['b' => 1]); });
t(12, function(){ $h = new Hk; $i = clone($h, ['n' => 3, 'dyn' => 4, 'zz' => 5]); return [$h->n, $i->n, $i->dyn]; });
t(13, function(){ $o = new stdClass; $o->a = 1; $p = clone($o, ['a' => 2, 'b' => 3, 5 => 'x']); return [$o, $p]; });
t(14, function(){ return clone(new stdClass, 5); });
t(15, function(){ return clone(5, []); });
t(16, function(){ $o = new stdClass; $p = clone($o, []); $q = \clone($o, ['z' => 1]); return [$p == $o, $p === $o, $q]; });
t(17, function(){ $r = new R(3); $s = $r->w(['a' => 'x']); return 1; });
t(18, function(){ $r = new R(3); try { $r->w(['a' => 4, 'nope' => 1]); } catch (Error $e) { echo get_class($e), ':', $e->getMessage(); } return $r->dump(); });
t(19, function(){ return [fpow(2, 3), fpow(0, -1), fpow(-1, 0.5), fpow('2', 2), is_string(PHP_BUILD_DATE)]; });
t(20, function(){ $o = new class { #[\NoDiscard] function f() { return 1; } #[\Deprecated] function g() {} }; $o->f(); $o->g(); return 1; });
t(21, function(){ $e = new Exception('a'); $f = clone($e, []); return get_class($f); });
