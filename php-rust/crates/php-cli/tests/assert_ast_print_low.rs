//! S-195 p.83 — the `assert()` message is the AST printed back as Zend does (expressions), and `print` / `yield`
//! bind tighter than `and` / `xor` / `or`.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn p83_assert_ast() {
    let script = r##"ini_set('assert.exception', 1);
function foo(...$a) { return 0; }
$T = [];
$T[] = <<<'ZZEOF'
$a==1
ZZEOF;
$T[] = <<<'ZZEOF'
1+2*3 === 8
ZZEOF;
$T[] = <<<'ZZEOF'
(1+2)*3 - (4-(5-6)) - (4-5)-6
ZZEOF;
$T[] = <<<'ZZEOF'
foo( 1,2 )
ZZEOF;
$T[] = <<<'ZZEOF'
!isset($x['a'])&&true
ZZEOF;
$T[] = <<<'ZZEOF'
$o->m(1)['k']??false
ZZEOF;
$T[] = <<<'ZZEOF'
is_int("x") or false
ZZEOF;
$T[] = <<<'ZZEOF'
array(1,2)==[3]
ZZEOF;
$T[] = <<<'ZZEOF'
"a$b" === 'c'
ZZEOF;
$T[] = <<<'ZZEOF'
(int)'1' > 2
ZZEOF;
$T[] = <<<'ZZEOF'
new stdClass instanceof Foo
ZZEOF;
$T[] = <<<'ZZEOF'
fn($x)=>$x > 1 and false
ZZEOF;
$T[] = <<<'ZZEOF'
(fn(int $x, ?A $y=null, ...$r): ?int=>$x)(1) and false
ZZEOF;
$T[] = <<<'ZZEOF'
1 <=> 2 ?: 0 and null
ZZEOF;
$T[] = <<<'ZZEOF'
\strlen('a')>5
ZZEOF;
$T[] = <<<'ZZEOF'
A::B == C::d()
ZZEOF;
$T[] = <<<'ZZEOF'
-$a . +$b
ZZEOF;
$T[] = <<<'ZZEOF'
match(1){1=>false,default=>true,2,3=>null}
ZZEOF;
$T[] = <<<'ZZEOF'
0x10 == 1.50 || 1e3 == 'a\n' && "b\n" == 'it\'s' . "q\"t$"
ZZEOF;
$T[] = <<<'ZZEOF'
$a ? $b : ($c ? $d : $e)
ZZEOF;
$T[] = <<<'ZZEOF'
($a ? $b : $c) ? $d : $e
ZZEOF;
$T[] = <<<'ZZEOF'
$a = $b += 3 and 0
ZZEOF;
$T[] = <<<'ZZEOF'
[$a, , $b] = [1,2,3] and 0
ZZEOF;
$T[] = <<<'ZZEOF'
list('k'=>$a, $b) = $x and 0
ZZEOF;
$T[] = <<<'ZZEOF'
isset($a, $b->c, $d[1]) && 0
ZZEOF;
$T[] = <<<'ZZEOF'
empty($a) || eval('1;') && 0
ZZEOF;
$T[] = <<<'ZZEOF'
@$a[1][2]->b?->c::$d
ZZEOF;
$T[] = <<<'ZZEOF'
$a::{$b}() || $a->{'x y'} || $a->{'xy'} || $a->$b || $$a || ${'a b'} || ${$a.'c'}
ZZEOF;
$T[] = <<<'ZZEOF'
"x{$a}y$b[1]z$c[k] $d->e {$f->g()} ${h} ${i[1]} ${$j} \$ \\ \t\x01"
ZZEOF;
$T[] = <<<'ZZEOF'
"$a" . "{$a}b" . "$a b" . "$a-" . "$a_" . "{$a}_" . "$a{$b}" . "$a$b"
ZZEOF;
$T[] = <<<'ZZEOF'
!($a instanceof B) && !$a instanceof B
ZZEOF;
$T[] = <<<'ZZEOF'
($a = 5) + 1 > 0 && 0
ZZEOF;
$T[] = <<<'ZZEOF'
$a++ + ++$b - -$c - --$d < 0 and 0
ZZEOF;
$T[] = <<<'ZZEOF'
~$a | $b & $c ^ $d << 2 >> 1 xor 0
ZZEOF;
$T[] = <<<'ZZEOF'
$a ** $b ** $c == ($a ** $b) ** $c && (-$a) ** 2
ZZEOF;
$T[] = <<<'ZZEOF'
(array)$a == (object)[] || (bool)$a || (float)$a || (string)$a
ZZEOF;
$T[] = <<<'ZZEOF'
clone $a == new B(1, ...$c) && new $d && new (foo()) && new static && new self
ZZEOF;
$T[] = <<<'ZZEOF'
print 'x' and 0
ZZEOF;
$T[] = <<<'ZZEOF'
__LINE__ > __FILE__ . __DIR__ . __CLASS__ . __FUNCTION__ . __METHOD__ . __NAMESPACE__
ZZEOF;
$T[] = <<<'ZZEOF'
TRUE === true || NULL || False
ZZEOF;
$T[] = <<<'ZZEOF'
$a |> strlen(...) |> (fn($x) => $x * 2)
ZZEOF;
$T[] = <<<'ZZEOF'
static fn&(array &$a, callable|int $b = PHP_INT_MAX, A&B $c = new C) => 0
ZZEOF;
$T[] = <<<'ZZEOF'
1.0 == 0.1 + 100000000000000000000.0 - 1e-7 + .5 + 1_000 + 0b11 + 017 + 0o17
ZZEOF;
$T[] = <<<'ZZEOF'
9223372036854775807 < 9223372036854775808
ZZEOF;
$T[] = <<<'ZZEOF'
"plain" . 'sq' . "esc\"q" . 'a\\b' . "tab\there" . "nul\0x" . "dollar\$x"
ZZEOF;
$T[] = <<<'ZZEOF'
$a <> $b || $a != $b
ZZEOF;
$T[] = <<<'ZZEOF'
throw new Exception('x')
ZZEOF;
$T[] = <<<'ZZEOF'
namespace\foo() || \A\B::C || A\b()
ZZEOF;
$T[] = <<<'ZZEOF'
$a?->b?->c() ?? 0
ZZEOF;
$T[] = <<<'ZZEOF'
[1, 'a'=>2, ...$x, &$y, 'k'=>&$z] && 0
ZZEOF;
$T[] = <<<'ZZEOF'
$a[] = 1 and $b[1][] = 2 and 0
ZZEOF;
$T[] = <<<'ZZEOF'
include 'nonexistent.php' and 0
ZZEOF;
$T[] = <<<'ZZEOF'
exit(1) || die('x') || exit
ZZEOF;
$T[] = <<<'ZZEOF'
$a instanceof $b || $a instanceof ('A' . 'B')
ZZEOF;
$T[] = <<<'ZZEOF'
-1 == - 1 && +1 == -(-1) && !(!$a)
ZZEOF;
$T[] = <<<'ZZEOF'
$a ?: $b ?: $c
ZZEOF;
$T[] = <<<'ZZEOF'
$a ?? $b ?? $c
ZZEOF;
$T[] = <<<'ZZEOF'
($a ?? $b) ?? $c
ZZEOF;
$T[] = <<<'ZZEOF'
$a . ($b . $c) . $d
ZZEOF;
$T[] = <<<'ZZEOF'
$a - ($b - $c) - $d
ZZEOF;
$T[] = <<<'ZZEOF'
$a && ($b || $c) && ($d and $e)
ZZEOF;
$T[] = <<<'ZZEOF'
A::$b::$c || A::B::C || $a::B || static::$x || self::Y || parent::z()
ZZEOF;
$T[] = <<<'ZZEOF'
yield 1 || (yield) || (yield 1 => 2) || (yield from foo())
ZZEOF;
foreach ($T as $i => $x) { try { eval('(function() { assert(false && (' . $x . ')); })();'); echo "$i ok\n"; } catch (Throwable $e) { echo $i, ' ', get_class($e) === 'AssertionError' ? '' : get_class($e) . ': ', $e->getMessage(), "\n"; } }
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"0 assert(false && $a == 1)
1 assert(false && 1 + 2 * 3 === 8)
2 assert(false && (1 + 2) * 3 - (4 - (5 - 6)) - (4 - 5) - 6)
3 assert(false && foo(1, 2))
4 assert(false && (!isset($x['a']) && true))
5 assert(false && ($o->m(1)['k'] ?? false))
6 assert(false && (is_int('x') || false))
7 assert(false && [1, 2] == [3])
8 assert(false && "a$b" === 'c')
9 assert(false && (int)'1' > 2)
10 assert(false && new stdClass() instanceof Foo)
11 assert(false && (fn($x) => $x > 1 && false))
12 assert(false && ((fn(int $x, ?A $y = null, ...$r): ?int => $x)(1) && false))
13 assert(false && ((1 <=> 2 ?: 0) && null))
14 assert(false && \strlen('a') > 5)
15 assert(false && A::B == C::d())
16 assert(false && -$a . +$b)
17 assert(false && match (1) {
    1 => false,
    default => true,
    2, 3 => null,
})
18 assert(false && (16 == 1.5 || 1000.0 == 'a\\n' && 'b
' == 'it\'sq"t$'))
19 assert(false && ($a ? $b : ($c ? $d : $e)))
20 assert(false && ($a ? $b : $c ? $d : $e))
21 assert(false && (($a = $b += 3) && 0))
22 assert(false && (([$a, , $b] = [1, 2, 3]) && 0))
23 assert(false && ((['k' => $a, $b] = $x) && 0))
24 assert(false && (isset($a) && isset($b->c) && isset($d[1]) && 0))
25 assert(false && (empty($a) || eval('1;') && 0))
26 assert(false && @$a[1][2]->b?->c::$d)
27 assert(false && ($a::$b() || $a->{x y} || $a->xy || $a->$b || $$a || ${a b} || ${$a . 'c'}))
28 assert(false && "x{$a}y{$b[1]}z{$c['k']} {$d->e} {$f->g()} $h {$i[1]} {$$j} \$ \\ \t\001")
29 assert(false && "$a" . "{$a}b" . "$a b" . "$a-" . "$a_" . "{$a}_" . "$a$b" . "$a$b")
30 assert(false && (!$a instanceof B && !$a instanceof B))
31 assert(false && (($a = 5) + 1 > 0 && 0))
32 assert(false && ($a++ + ++$b - -$c - --$d < 0 && 0))
33 assert(false && (~$a | $b & $c ^ $d << 2 >> 1 xor 0))
34 assert(false && ($a ** $b ** $c == ($a ** $b) ** $c && (-$a) ** 2))
35 assert(false && ((array)$a == (object)[] || (bool)$a || (float)$a || (string)$a))
36 assert(false && (\clone($a) == new B(1, ...$c) && new $d() && new foo()() && new static() && new self()))
37 assert(false && ((print 'x') && 0))
38 assert(false && __LINE__ > __FILE__ . __DIR__ . __CLASS__ . __FUNCTION__ . __METHOD__ . __NAMESPACE__)
39 assert(false && (TRUE === true || NULL || False))
40 assert(false && $a |> strlen(...) |> (fn($x) => $x * 2))
41 assert(false && (static fn&(array &$a, callable|int $b = PHP_INT_MAX, A&B $c = new C()) => 0))
42 assert(false && 1.0 == 0.1 + 1.0E+20 - 1.0E-7 + 0.5 + 1000 + 3 + 15 + 15)
43 assert(false && 9223372036854775807 < 9.2233720368548E+18)
44 assert(false && 'plainsqesc"qa\\btab	herenul
45 assert(false && ($a != $b || $a != $b))
46 assert(false && throw new Exception('x'))
47 assert(false && (namespace\foo() || \A\B::C || A\b()))
48 assert(false && ($a?->b?->c() ?? 0))
49 assert(false && ([1, 'a' => 2, ...$x, &$y, 'k' => &$z] && 0))
50 assert(false && (($a[] = 1) && ($b[1][] = 2) && 0))
51 assert(false && include('nonexistent.php' && 0))
52 assert(false && (\exit(1) || \exit('x') || \exit()))
53 assert(false && ($a instanceof $b || $a instanceof \AB))
54 assert(false && (-1 == -1 && +1 == -(-1) && !(!$a)))
55 assert(false && ($a ?: $b ?: $c))
56 assert(false && ($a ?? $b ?? $c))
57 assert(false && (($a ?? $b) ?? $c))
58 assert(false && $a . ($b . $c) . $d)
59 assert(false && $a - ($b - $c) - $d)
60 assert(false && ($a && ($b || $c) && ($d && $e)))
61 assert(false && (A::$b::$c || A::B::C || $a::B || static::$x || self::Y || parent::z()))
62 ok"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p83_print_low() {
    let script = r##"$r = print 'x' and 0; var_dump($r);
print 'a' or print 'b'; echo "|"; print 'c' xor print 'd'; echo "|"; $x = print 'e' and print 'f'; var_dump($x);
$a = print 'q' . 'r' and false; var_dump($a); print 1 + 2 and 0; print !0 and 0; echo "\n";
var_dump(print 'x' ?: 5 and 0);  $z = !print 'm' and 1; var_dump($z);
var_dump(0 and print 'x' or 5); var_dump(1 or print 'y' and 0); var_dump(1 and print 'a' and 2 or 3); var_dump(1 xor print 'b' and 0); var_dump(0 or print 'c' xor 1);
var_dump(1 + print 'x' and 0); var_dump('a' . print 'y' or 0); var_dump(print ('p' and 0)); var_dump(true ? 1 : print 'z' and 0); var_dump(print print 'k' and 0);
$f = fn() => print 'x' and 0; var_dump($f()); if (print 'i' and 0) { echo 'T'; } else { echo 'F'; } echo (print 'e' and 1) ? 'Y' : 'N';"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"xint(1)
a|cd|efint(1)
qrint(1)
31
xbool(false)
mbool(false)
bool(true)
bool(true)
abool(true)
bbool(true)
cbool(false)
xbool(false)
ybool(true)
int(1)
bool(false)
k1bool(false)
xbool(false)
iFeY"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p83_yield_low() {
    let script = r##"function g1() { $x = yield 1 and 2; var_dump($x); $y = yield 2 or 0; var_dump($y); } $g = g1(); var_dump($g->current()); $g->send(5); var_dump($g->current()); $g->send(0);
function g2() { yield from [1] and 0; return 3; } foreach (g2() as $v) { var_dump($v); }
function g3() { $r = yield 'k' => 1 and 0; var_dump($r); } $g = g3(); var_dump($g->key(), $g->current()); $g->send(9);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"int(1)
int(5)
int(2)
int(0)
int(1)
string(1) "k"
int(1)
int(9)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
