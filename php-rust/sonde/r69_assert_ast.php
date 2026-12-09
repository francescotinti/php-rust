<?php
ini_set('assert.exception', 1);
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

