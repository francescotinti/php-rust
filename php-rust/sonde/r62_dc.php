<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class K { #[\Deprecated] const A = 1; #[\Deprecated("use B", since: "2.0")] const B = 2; const C = self::A + 1; #[\Deprecated] protected const P = 4; static function p() { return [self::A, static::B, self::P]; } }
class K2 extends K { const D = parent::A; }
interface IK { #[\Deprecated("iface")] const I = 9; }
class K3 implements IK {}
enum En: int { #[\Deprecated] const X = 1; case One = 1; #[\Deprecated("old case")] case Two = 2; }
class Pr { public private(set) int $a = 1; public protected(set) int $b = 2; public readonly int $c; protected private(set) int $d = 4; private int $e = 5; public int $v { get => 1; } public int $h = 0 { set { $this->h = $value; } } public string $g { get => $this->g; set => $value; } final public int $f = 1; public public(set) readonly int $pp; static public private(set) int $s = 0; }
t(1, function(){ return [K::A, K::B]; });
t(2, function(){ return K::C; });
t(3, function(){ return K::p(); });
t(4, function(){ return [K2::A, K2::D]; });
t(5, function(){ $k = new K; $n = 'A'; return [$k::A, K::{$n}, constant('K::B'), defined('K::A')]; });
t(6, function(){ return [K3::I, IK::I]; });
t(7, function(){ return [En::X, En::Two->value, En::from(2)->name, En::tryFrom(1)?->name, count(En::cases())]; });
t(8, function(){ $r = new ReflectionClassConstant('K', 'A'); return [$r->getValue(), $r->isDeprecated(), (new ReflectionClassConstant('K', 'C'))->isDeprecated(), count($r->getAttributes()), (new ReflectionClass('K'))->getConstants()]; });
t(9, function(){ $o = []; foreach (['a','b','c','d','e','v','h','g','f','pp'] as $n) { $p = new ReflectionProperty('Pr', $n); $o[$n] = [$p->isPrivateSet(), $p->isProtectedSet(), $p->isVirtual(), $p->hasHooks(), $p->isFinal(), $p->getModifiers(), $p->hasHook(PropertyHookType::Get), $p->hasHook(PropertyHookType::Set), $p->isReadOnly()]; } return $o; });
t(10, function(){ return [Reflection::getModifierNames((new ReflectionProperty('Pr', 'a'))->getModifiers()), Reflection::getModifierNames((new ReflectionProperty('Pr', 'c'))->getModifiers()), Reflection::getModifierNames((new ReflectionProperty('Pr', 'v'))->getModifiers())]; });
t(11, function(){ $p = new ReflectionProperty('Pr', 's'); return [$p->isPrivateSet(), $p->isStatic(), $p->getModifiers()]; });
t(12, function(){ $f = fn($x = K::A) => $x; return [$f(), $f(3)]; });
t(13, function(){ return [PropertyHookType::Get->value, PropertyHookType::Set->name, count(PropertyHookType::cases())]; });
t(14, function(){ $o = new class { #[\Deprecated] const Z = 1; public $p = self::Z; static $q = self::Z; }; return [$o->p, $o::$q, $o::Z]; });
