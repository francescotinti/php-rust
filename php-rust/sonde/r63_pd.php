<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class CE { public function __construct(public Closure $c = static function() { return 'def'; }, public $d = new stdClass, public array $e = [1]) {} }
class CH { public function __construct(public int $a = 1, public int $b = 2 { get => $this->b * 2; }, public $z = 3) {} }
class CA { public function __construct(public $a = 1, #[SomeAttr(static function() { return 1; })] public $b = 2, protected readonly ?Closure $k = null) {} }
t(1, function(){ $o = new CE; return [($o->c)(), $o->d, $o->e]; });
t(2, function(){ $o = new CE(d: 5); return [($o->c)(), $o->d]; });
t(3, function(){ $o = new CH(4, 5); return [$o->a, $o->b, $o->z]; });
t(4, function(){ $o = new CA; return [$o->a, $o->b]; });
t(5, function(){ $f = function((Countable&ArrayAccess)|null $x = null, (A&B)|(C&D)|int $y = 1): static|null { return null; }; $r = new ReflectionFunction($f); return [(string)$r->getParameters()[0]->getType(), (string)$r->getParameters()[1]->getType(), (string)$r->getReturnType(), $r->getParameters()[0]->getType()->allowsNull()]; });
t(6, function(){ return [E_STRICT, E_ALL, E_ALL & ~E_STRICT]; });
t(7, function(){ $l = error_reporting(E_ALL | E_STRICT); return error_reporting() === E_ALL; });
