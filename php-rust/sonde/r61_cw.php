<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\NoDiscard] function nd(): int { return 1; }
#[\NoDiscard("keep it")] function nd2(): int { return 2; }
class P { public function __construct(public readonly int $x = 1, public readonly array $a = []) {} #[\NoDiscard] function m(): int { return 3; } function withX($x) { return clone($this, ['x' => $x]); } }
final class Q { public private(set) int $n = 1; public protected(set) string $s = 'a'; function bump() { $this->n++; return $this; } }
class Hk { public string $name { get => strtoupper($this->name); set(string $v) { $this->name = trim($v); } } public int $twice { get => $this->base * 2; } public int $base = 2; public array $list = [] { set { $this->list = array_values($value); } } }
t(1, function(){ nd(); return 1; });
t(2, function(){ nd2(); (void)nd(); $x = nd(); return $x; });
t(3, function(){ (new P)->m(); return 1; });
t(4, function(){ return 5 |> (fn($x) => $x * 2) |> 'strval' |> strrev(...); });
t(5, function(){ return [1, 2, 3] |> array_sum(...) |> (fn($x) => $x + 1); });
t(6, function(){ $p = new P(1, [1]); $q = clone($p, ['x' => 5]); return [$p->x, $q->x, $q->a]; });
t(7, function(){ $p = new P; $q = $p->withX(9); return [$q->x, $p->x]; });
t(8, function(){ $p = new P; return clone($p, ['nope' => 1]); });
t(9, function(){ $p = new P; return clone($p, ['x' => 'str']); });
t(10, function(){ $q = new Q; $q->bump(); $q->n = 5; return $q->n; });
t(11, function(){ $q = new Q; $q->s = 'b'; return $q->s; });
t(12, function(){ $q = new Q; $r = &$q->n; return 1; });
t(13, function(){ $h = new Hk; $h->name = '  ab '; return [$h->name, $h->twice]; });
t(14, function(){ $h = new Hk; $h->twice = 3; return 1; });
t(15, function(){ $h = new Hk; $h->list = ['a' => 1, 'b' => 2]; $h->list[] = 3; return $h->list; });
t(16, function(){ return [array_first([1, 2]), array_last(['a' => 1, 'b' => 2]), array_first([]), array_find([1, 2, 3], fn($v) => $v > 1), array_find_key(['a' => 1, 'b' => 2], fn($v) => $v > 1), array_any([1, 2], fn($v) => $v > 1), array_all([1, 2], fn($v) => $v > 1)]; });
t(17, function(){ return new P()->x + new P(4)->x; });
t(18, function(){ $r = new ReflectionProperty(Q::class, 'n'); return [$r->isPrivateSet(), $r->isProtectedSet(), (new ReflectionProperty(Hk::class, 'twice'))->isVirtual(), (new ReflectionProperty(Hk::class, 'name'))->hasHooks()]; });
t(19, function(){ $h = new Hk; return [isset($h->twice), property_exists($h, 'twice'), array_keys(get_object_vars($h)), array_keys((array)$h)]; });
t(20, function(){ $o = new class { public function __construct(public private(set) array $items = []) {} function add($v) { $this->items[] = $v; } }; $o->add(1); $o->items[] = 2; return $o->items; });
t(22, function(){ $f = static fn(int ...$n) => array_sum($n); return [1, 2] |> (fn($a) => $f(...$a)); });
t(23, function(){ return [mb_trim("  é "), mb_ucfirst("élan"), mb_lcfirst("Élan"), bcdivmod('10', '3'), fpow(2, 0.5) > 1.41, array_is_list([1 => 1])]; });
t(24, function(){ $l = new ReflectionClass(P::class); $o = $l->newLazyGhost(function($o){ echo "[init]"; $o->__construct(7); }); echo "[made]"; return $o->x; });
t(25, function(){ return [get_error_handler() instanceof Closure, PHP_VERSION_ID >= 80500, defined('PHP_BUILD_DATE')]; });
t(26, function(){ $s = 'abc'; return [$s |> strlen(...), (fn() => 1)() |> intval(...)]; });
t(27, function(){ $a = ['x' => 1]; return match(true) { default => $a |> array_keys(...) }; });
t(28, function(){ #[\Deprecated("old", since: "1.0")] function dep() { return 1; } return dep(); });
t(29, function(){ $c = new class { #[\Deprecated] const X = 1; #[\Deprecated("m")] function f() { return 2; } }; return [$c::X, $c->f()]; });
t(30, function(){ $x = new readonly class(1) { function __construct(public int $v) {} }; $y = clone($x, ['v' => 2]); return [$x->v, $y->v]; });
