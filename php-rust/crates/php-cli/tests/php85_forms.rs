//! S-195 p.75 — PHP 8.5: `clone($o, [...])` (assigned from the scope of the call, readonly writable once more),
//! `(void) expr;`, `#[\NoDiscard]` (E_USER_WARNING when the call is a statement of its own), `fpow`,
//! `PHP_BUILD_DATE`; a private readonly property re-initialised in `__clone`; exceptions are uncloneable.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn php85_clone_with_void_pipe() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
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
t(19, function(){ $h = new Hk; return [isset($h->twice), property_exists($h, 'twice'), array_keys(get_object_vars($h)), array_keys((array)$h)]; });
t(20, function(){ $o = new class { public function __construct(public private(set) array $items = []) {} function add($v) { $this->items[] = $v; } }; $o->add(1); $o->items[] = 2; return $o->items; });
t(22, function(){ $f = static fn(int ...$n) => array_sum($n); return [1, 2] |> (fn($a) => $f(...$a)); });
t(23, function(){ return [mb_trim("  é "), mb_ucfirst("élan"), mb_lcfirst("Élan"), bcdivmod('10', '3'), fpow(2, 0.5) > 1.41, array_is_list([1 => 1])]; });
t(24, function(){ $l = new ReflectionClass(P::class); $o = $l->newLazyGhost(function($o){ echo "[init]"; $o->__construct(7); }); echo "[made]"; return $o->x; });
t(25, function(){ return [get_error_handler() instanceof Closure, PHP_VERSION_ID >= 80500, defined('PHP_BUILD_DATE')]; });
t(26, function(){ $s = 'abc'; return [$s |> strlen(...), (fn() => 1)() |> intval(...)]; });
t(27, function(){ $a = ['x' => 1]; return match(true) { default => $a |> array_keys(...) }; });
t(28, function(){ #[\Deprecated("old", since: "1.0")] function dep() { return 1; } return dep(); });
t(30, function(){ $x = new readonly class(1) { function __construct(public int $v) {} }; $y = clone($x, ['v' => 2]); return [$x->v, $y->v]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@8]1
#2 [512:The return value of function nd2() should either be used or intentionally ignored by casting it as (void), keep it@9]1
#3 [512:The return value of method P::m() should either be used or intentionally ignored by casting it as (void)@10]1
#4 "01"
#5 7
#6 Error:Cannot modify protected(set) readonly property P::$x from global scope
#7 [9,1]
#8 [8192:Creation of dynamic property P::$nope is deprecated@15]{"x":1,"a":[],"nope":1}
#9 Error:Cannot modify protected(set) readonly property P::$x from global scope
#10 Error:Cannot modify private(set) property Q::$n from global scope
#11 Error:Cannot modify protected(set) property Q::$s from global scope
#12 Error:Cannot indirectly modify private(set) property Q::$n from global scope
#13 ["AB",4]
#14 Error:Property Hk::$twice is read-only
#15 Error:Indirect modification of Hk::$list is not allowed
#16 [1,2,null,2,"b",true,false]
#17 5
#19 Error:Typed property Hk::$name must not be accessed before initialization
#20 Error:Cannot indirectly modify private(set) property class@anonymous::$items from global scope
#22 3
#23 ["\u00e9","\u00c9lan","\u00e9lan",["3","1"],true,false]
#24 [made][init]7
#25 [true,true,true]
#26 [3,1]
#27 ["x"]
#28 [16384:Function dep() is deprecated since 1.0, old@33]1
#30 Error:Cannot modify protected(set) readonly property class@anonymous::$v from global scope"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn php85_nodiscard_and_clone_with() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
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
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@9][1,1,2]
#2 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@10]1
#3 [512:The return value of method C::s() should either be used or intentionally ignored by casting it as (void)@11][512:The return value of method C::m() should either be used or intentionally ignored by casting it as (void)@11][512:The return value of method C::__invoke() should either be used or intentionally ignored by casting it as (void)@11][512:The return value of method C::m() should either be used or intentionally ignored by casting it as (void)@11]1
#4 [512:The return value of method C::m() should either be used or intentionally ignored by casting it as (void)@5][512:The return value of method C::s() should either be used or intentionally ignored by casting it as (void)@5][512:The return value of method C::s() should either be used or intentionally ignored by casting it as (void)@5]3
#5 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@13][512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@13][512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@13]1
#6 1
#7 [512:The return value of function ndr() should either be used or intentionally ignored by casting it as (void), why@15][512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@15][512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@15]1
#8 [clone][[1,[1],7],[2,[2],null]]
#9 [clone][5,[9],null]
#10 [clone][8192:Creation of dynamic property R2::$c is deprecated@7][1,[],null]
#11 [clone]Error:Cannot access protected property R::$b
#12 [set 3][__set zz][0,6,4]
#13 [{"a":1},{"a":2,"b":3,"5":"x"}]
#14 TypeError:clone(): Argument #2 ($withProperties) must be of type array, int given
#15 TypeError:clone(): Argument #1 ($object) must be of type object, int given
#16 [true,false,{"z":1}]
#17 [clone]TypeError:Cannot assign string to property R::$a of type int
#18 [clone][8192:Creation of dynamic property R::$nope is deprecated@6][3,[],null]
#19 
#20 [512:The return value of method class@anonymous::f() should either be used or intentionally ignored by casting it as (void)@28][16384:Method class@anonymous::g() is deprecated@28]1
#21 Error:Trying to clone an uncloneable object of class Exception"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn php85_nodiscard_call_shapes() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\NoDiscard] function nd(): int { return 1; }
class C { #[\NoDiscard] static function s(): int { return 2; } #[\NoDiscard] function m(): int { return 3; } function __call($n, $a) { return $this->m(); } static function __callStatic($n, $a) { return 1; } #[\NoDiscard] function gen() { yield 1; } }
interface I { #[\NoDiscard] function im(): int; }
class D implements I { function im(): int { return 1; } }
class E2 extends C { function m(): int { return 5; } }
t(1, function(){ $c = new C; $c?->m(); $c->zz(); C::yy(); return 1; });
t(2, function(){ (new D)->im(); (new E2)->m(); E2::s(); return 1; });
t(3, function(){ $c = new C; $c->gen(); foreach ($c->gen() as $v) {} [$c, 'm'](); return 1; });
t(4, function(){ $m = 'm'; $c = new C; $c->$m(); $s = 's'; C::$s(); $k = 'C'; $k::s(); return 1; });
t(5, function(){ nd(...); (nd(...))(); new C; (fn() => nd())(); return 1; });
t(6, function(){ $r = (new ReflectionFunction('nd')); $r->invoke(); return count($r->getAttributes()); });
t(7, function(){ $a = [1]; usort($a, fn($x, $y) => nd()); array_walk($a, 'nd'); return 1; });
t(8, function(){ match(true) { default => nd() }; nd() && print("x"); true && nd(); return 1; });
t(9, function(){ $f = function() { nd(); return nd(); }; $f(); echo nd(); return 1; });
t(10, function(){ try { nd(); } finally { nd(); } switch (nd()) { default: nd(); } return 1; });
t(11, function(){ $x = 1 |> (fn($v) => nd()); 1 |> (fn($v) => nd()); nd() |> intval(...); return 1; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [512:The return value of method C::m() should either be used or intentionally ignored by casting it as (void)@8]1
#2 [512:The return value of method C::s() should either be used or intentionally ignored by casting it as (void)@9]1
#3 [512:The return value of method C::gen() should either be used or intentionally ignored by casting it as (void)@10][512:The return value of method C::m() should either be used or intentionally ignored by casting it as (void)@10]1
#4 [512:The return value of method C::m() should either be used or intentionally ignored by casting it as (void)@11][512:The return value of method C::s() should either be used or intentionally ignored by casting it as (void)@11][512:The return value of method C::s() should either be used or intentionally ignored by casting it as (void)@11]1
#5 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@12]1
#6 1
#7 1
#8 x1
#9 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@16]11
#10 [512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@17][512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@17][512:The return value of function nd() should either be used or intentionally ignored by casting it as (void)@17]1
#11 1"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn readonly_private_reinit_in_clone() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class RC { public function __construct(private readonly int $p = 1, protected readonly array $q = [1]) {} function __clone() { $this->p = 2; $this->q = [2]; } function g() { return [$this->p, $this->q]; } function twice() { $c = clone $this; $c->p = 3; return $c; } }
class RD extends RC { function __clone() { parent::__clone(); } }
t(1, function(){ $a = new RC; $b = clone $a; return [$a->g(), $b->g()]; });
t(2, function(){ return (new RC)->twice()->g(); });
t(3, function(){ $b = clone new RD; return $b->g(); });
t(4, function(){ $e = new RuntimeException('x'); return clone $e; });
t(5, function(){ $e = new class('x') extends Exception {}; return clone $e; });
t(6, function(){ $e = new Error('x'); return clone($e, []); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [[1,[1]],[2,[2]]]
#2 Error:Cannot modify readonly property RC::$p
#3 [2,[2]]
#4 Error:Trying to clone an uncloneable object of class RuntimeException
#5 Error:Trying to clone an uncloneable object of class Exception@anonymous
#6 Error:Trying to clone an uncloneable object of class Error"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
