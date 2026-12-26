<?php
class G {} class H extends G { public ?parent $np = null; public parent|int $u = 1; public static ?parent $sp = null;
  function p(parent $x, ?parent $y = null, parent|string $z = "s") { return "ok"; } function r(): parent { return new G; } static function sm(parent ...$v) { return count($v); }
  public function __construct(public ?parent $promo = null) {} }
$h = new H; $g = new G; $h2 = new H;
foreach ([fn() => $h->p($g), fn() => $h->p($h), fn() => $h->p($g, null, 5), fn() => $h->p(1), fn() => $h->p($g, 1), fn() => $h->p($g, $g, []), fn() => $h->p(new stdClass),
  fn() => $h->np = $g, fn() => $h->np = 1, fn() => $h->u = "x", fn() => $h->u = $h2, fn() => H::$sp = $g, fn() => H::$sp = "no", fn() => H::sm($g, $h), fn() => H::sm($g, 3),
  fn() => new H(5), fn() => new H($g), fn() => get_class($h->r())] as $i => $f) {
  try { $r = $f(); echo $i, ': ', is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (TypeError $e) { echo $i, ': ', preg_replace('/, called in.*/', '', $e->getMessage()), "\n"; } }
$an = new class extends G { function am(parent $x) { return "am"; } }; echo $an->am($g), "\n"; try { $an->am(3); } catch (TypeError $e) { echo preg_replace('/, called in.*/', '', $e->getMessage()), "\n"; }
$rm = new ReflectionMethod('H', 'p'); echo implode(',', array_map(fn($p) => (string)$p->getType(), $rm->getParameters())), ' ', (new ReflectionProperty('H', 'np'))->getType(), ' ', (new ReflectionProperty('H', 'u'))->getType(), "\n";
$ref = &$h->np; try { $ref = 5; } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
class NoParent { function f($x) { return 1; } } trait TP { public function tp(parent $x) { return "tp"; } } class TU extends G { use TP; } echo (new TU)->tp($g), "\n";
