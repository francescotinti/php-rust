<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }

final class Fc {} readonly class Rc { function __construct(public int $x = 1) {} } final readonly class FRc {} abstract class Ac {}
class Pf { final public $a = 1; final protected int $b = 2; public private(set) int $c = 3; public $d; function __construct(final public readonly int $e = 5, final protected $f = 1, public $g = 0) {} }
t(1, function(){ $o = []; foreach (['a', 'b', 'c', 'd', 'e', 'f', 'g'] as $n) { $r = new ReflectionProperty('Pf', $n); $o[$n] = [$r->isFinal(), $r->getModifiers(), Reflection::getModifierNames($r->getModifiers())]; } return $o; });
t(2, function(){ $o = []; foreach (['Fc', 'Rc', 'FRc', 'Ac', 'Pf'] as $c) { $r = new ReflectionClass($c); $o[$c] = [$r->isFinal(), $r->isReadOnly(), $r->getModifiers(), Reflection::getModifierNames($r->getModifiers())]; } return $o; });
t(3, function(){ return [ReflectionClass::IS_READONLY, ReflectionClass::IS_FINAL, ReflectionClass::IS_EXPLICIT_ABSTRACT, ReflectionProperty::IS_FINAL, ReflectionProperty::IS_READONLY]; });
t(4, function(){ $p = new Pf(7); return [$p->a, $p->e, (new ReflectionProperty('Pf', 'e'))->isPromoted(), (new ReflectionParameter(['Pf', '__construct'], 'e'))->isPromoted()]; });
t(5, function(){ return (string) new ReflectionProperty('Pf', 'a') . (string) new ReflectionProperty('Pf', 'e'); });
t(6, function(){ class Pg extends Pf { public $d = 9; public $g = 2; } return [(new Pg)->d, (new ReflectionProperty('Pg', 'a'))->isFinal(), (new ReflectionProperty('Pg', 'a'))->getDeclaringClass()->name]; });
