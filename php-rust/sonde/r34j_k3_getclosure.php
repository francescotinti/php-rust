<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

interface I { function im($a); static function ism(); }
trait T { function tm($a = 't') { return "tm$a/" . static::class . '/' . self::class; } static function tsm() { return 'tsm/' . static::class; } private function tpv() { return 'tpv'; } abstract function tab(); }
abstract class Ab implements I { abstract function ab($x); function im($a) { return "Ab.im$a"; } static function ism() { return 'ism/' . static::class; } private function pv() { return 'Ab.pv/' . static::class; } protected function pt() { return 'Ab.pt/' . get_class($this); } private static function spv() { return 'Ab.spv/' . static::class; } function __call($n, $a) { return "call:$n"; } static function __callStatic($n, $a) { return "cs:$n"; } function inner($m) { return (new ReflectionMethod($this, $m))->getClosure($this)(); } }
class Co extends Ab { use T; function ab($x) { return "Co.ab$x"; } function tab() { return 'tab'; } private function pv() { return 'Co.pv'; } function __invoke($z = 'z') { return "inv$z"; } function over() { return 'Co.over'; } final public function fin(int ...$r) { return array_sum($r); } function &ref(array &$a) { $a[] = 1; return $a; } }
class Gr extends Co { function over() { return 'Gr.over'; } function im($a) { return "Gr.im$a"; } }
class Un { function over() { return 'Un'; } }
enum En: string { case A = 'a'; function lab() { return 'lab' . $this->value; } static function sm() { return 'En.sm'; } private function epv() { return 'epv' . $this->name; } }
$i = 0;
$objs = ['null' => null, 'Co' => new Co, 'Gr' => new Gr, 'Un' => new Un];
foreach ([['Ab','im'],['Ab','ism'],['Ab','pv'],['Ab','pt'],['Ab','spv'],['Ab','ab'],['Ab','__call'],['Ab','__callStatic'],['Ab','inner'],['Co','ab'],['Co','pv'],['Co','tm'],['Co','tsm'],['Co','tpv'],['Co','tab'],['Co','__invoke'],['Co','over'],['Co','fin'],['Co','im'],['Co','pt'],['Co','spv'],['Gr','over'],['Gr','im'],['Gr','pv'],['Gr','tm'],['Gr','ism'],['I','im'],['I','ism'],['T','tm'],['T','tsm'],['T','tpv'],['T','tab']] as [$c, $m]) {
  foreach ($objs as $on => $o) {
    t(++$i . "[$c::$m gc($on) cc]", fn() => cc((new ReflectionMethod($c, $m))->getClosure($o)));
    t(++$i . "[$c::$m gc($on)()]", fn() => (new ReflectionMethod($c, $m))->getClosure($o)('X', []));
  }
  t(++$i . "[$c::$m gc() noarg]", fn() => cc((new ReflectionMethod($c, $m))->getClosure()));
  t(++$i . "[$c::$m name]", function () use ($c, $m) { $f = (new ReflectionMethod($c, $m))->getClosure(new Gr); $r = new ReflectionFunction($f); return [$r->getName(), $r->getNumberOfParameters(), $r->getNumberOfRequiredParameters(), array_map(fn($p) => $p->getName(), $r->getParameters())]; });
}
