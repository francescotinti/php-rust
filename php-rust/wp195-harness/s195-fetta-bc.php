<?php
// S-195 register slice, forms B and C: behaviour that must not move (expected = oracle).
class D { public function __construct(public string $n) {} public function __destruct() { echo "dtor {$this->n}\n"; } }
class T { public int $p = 1; }
class Boom { public function __destruct() { throw new RuntimeException("from dtor"); } }
function mk($n) { return new D($n); }
function k() { return 7; }
function id($a) { return $a; }
function &refret(array &$a) { return $a[0]; }
function gen() { $x = yield k(); echo "gen got $x\n"; return id($x); }
class M {
    public function one($a) { return "one:" . var_export($a, true); }
    public function two($a, $b) { return "two:$a:" . var_export($b, true); }
    public function byref(&$a) { $a = "changed"; return 1; }
    public function var(...$xs) { return count($xs); }
    public static function st($a) { return "st:$a"; }
}
// --- B: discarded result ---
k();
mk("discarded");
echo "after discard\n";
// --- B: assigned result ---
$a = k(); echo $a, "\n";
$o = mk("first"); $o = mk("second"); echo "after reassign\n";
$r = 1; $alias = &$r; $r = id(5); echo $alias, "\n";
function st() { static $s = 0; $s = id($s + 1); return $s; }
st(); echo st(), "\n";
function gl() { global $g; $g = id("global"); }
gl(); echo $g, "\n";
$t = new T; $tp = &$t->p;
try { $tp = id("not an int"); } catch (TypeError $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
$tp = id("42"); var_dump($t->p);
$b = new Boom;
try { $b = id(3); echo "not reached\n"; } catch (RuntimeException $e) { echo "caught ", $e->getMessage(), " line ", $e->getLine(), "\n"; }
var_dump($b);
function fin() { try { return id("try"); } finally { echo "finally\n"; } }
$f = fin(); echo $f, "\n";
$gn = gen(); $gn->current(); $gn->send("sent"); echo $gn->getReturn(), "\n";
$arr = [10, 20]; $rr = &refret($arr); $rr = 99; echo $arr[0], "\n";
$cl = function ($x) { return $x * 2; }; $c = $cl(21); echo $c, "\n";
$tern = $c > 1 ? id("yes") : id("no"); echo $tern, "\n";
// --- C: builtin with the last argument from a variable ---
$s = "hello"; echo strtoupper($s), " ", str_repeat("ab", $a), " ", substr($s, 1, $a), "\n";
echo implode(",", $arr), " ", in_array(20, $arr) ? "in" : "out", " ", max(1, 2, 3, 4, $a), "\n";
echo strtoupper($undef1), "|", var_export($undef2, true), "|\n";
$ref = &$s; echo strrev($ref), "\n";
$sorted = [3, 1, 2]; sort($sorted); echo implode(",", $sorted), "\n";
$m1 = []; preg_match('/l+/', $s, $m1); echo $m1[0], "\n";
echo sprintf("%s-%s", ...[$s, $a]), " ", strlen(trim(" $s ")), "\n";
function vars() { $q = 1; $w = 2; return compact("q", "w") + get_defined_vars(); }
echo json_encode(vars()), "\n";
// --- C: method with the last argument from a variable ---
$m = new M;
echo $m->one($a), " ", $m->two("x", $s), " ", $m->one($undef3), "\n";
$br = "orig"; $m->byref($br); echo $br, "\n";
echo $m->var(1, 2, $a), " ", M::st($s), " ", $m->two(b: $s, a: "n"), "\n";
$name = "one"; echo $m->$name($a), " ", (clone $m)->one($arr), "\n";
$nul = null;
try { $nul->one($a); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), " line ", $e->getLine(), "\n"; }
echo $nul?->one($a) ?? "nullsafe", "\n";
echo "end\n";
