<?php
set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; });
function cc($f) { if (!$f instanceof Closure) return json_encode($f); $r = new ReflectionFunction($f); return ($r->getClosureCalledClass()?->name ?? 'null') . '/' . ($r->getClosureScopeClass()?->name ?? 'null') . '/' . ($r->getClosureThis() ? get_class($r->getClosureThis()) : 'null') . '/' . json_encode($r->isStatic()); }
function t($l, $f) { echo "#$l "; try { echo json_encode($f()), "\n"; } catch (\Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }

interface I { const IC = 'ic'; }
trait T { private $tp = 'tp'; private function tpv() { return 'tpv'; } }
abstract class Ab { private $ap = 'ap'; private static $asp = 'asp'; private function apv() { return 'apv'; } }
class Co extends Ab implements I { use T; private $cp = 'cp'; }
class U { private $x = 'ux'; }
$f = function () { return (isset($this->ap) ? 'ap' : 'noap') . '/' . get_class() . '/' . static::class; };
$g = fn() => get_class();
$s = static fn() => get_class();
$i = 0;
foreach (['f' => $f, 'g' => $g, 's' => $s] as $fn => $c) {
  foreach (['I' => 'I', 'T' => 'T', 'Ab' => 'Ab', 'Co' => 'Co', 'co' => 'co', '\\Co' => '\\Co', 'static' => 'static', 'STATIC' => 'STATIC', 'self' => 'self', 'parent' => 'parent', 'Nope' => 'Nope', 'empty' => '', 'Closure' => 'Closure', 'closure' => 'closure', 'stdClass' => 'stdClass', 'ArrayObject' => 'ArrayObject', 'arrayobject' => 'arrayobject', 'Exception' => 'Exception', 'Throwable' => 'Throwable', 'Countable' => 'Countable', 'Iterator' => 'Iterator', 'UnitEnum' => 'UnitEnum', 'Stringable' => 'Stringable', 'Generator' => 'Generator', 'int' => 'int', 'null' => null, '0' => 0, 'true' => true, 'arr' => [], '1.5' => 1.5] as $sn => $sc) {
    foreach (['null' => null, 'Co' => new Co, 'U' => new U] as $on => $o) {
      if ($fn === 's' && $o) continue;
      t(++$i . "[$fn.bindTo($on,$sn)]", fn() => cc($c->bindTo($o, $sc)));
      t(++$i . "[$fn.bindTo($on,$sn)()]", function () use ($c, $o, $sc) { $h = $c->bindTo($o, $sc); return $h ? $h() : 'refused'; });
    }
    t(++$i . "[bind($fn,null,$sn)]", fn() => cc(Closure::bind($c, null, $sc)));
  }
}
