//! S-195 p.76 — `#[\Deprecated]` on a class constant is raised where the constant is read (once per read inside a
//! constant expression, never through Reflection); ReflectionProperty answers asymmetric visibility, virtual
//! properties and hooks. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn deprecated_class_constants_and_property_reflection() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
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
t(8, function(){ $r = new ReflectionClassConstant('K', 'A'); return [$r->getValue(), $r->isDeprecated(), (new ReflectionClassConstant('K', 'C'))->isDeprecated(), count($r->getAttributes()), (new ReflectionClass('K'))->getConstants()]; });
t(10, function(){ return [Reflection::getModifierNames((new ReflectionProperty('Pr', 'a'))->getModifiers()), Reflection::getModifierNames((new ReflectionProperty('Pr', 'c'))->getModifiers()), Reflection::getModifierNames((new ReflectionProperty('Pr', 'v'))->getModifiers())]; });
t(12, function(){ $f = fn($x = K::A) => $x; return [$f(), $f(3)]; });
t(13, function(){ return [PropertyHookType::Get->value, PropertyHookType::Set->name, count(PropertyHookType::cases())]; });
t(14, function(){ $o = new class { #[\Deprecated] const Z = 1; public $p = self::Z; static $q = self::Z; }; return [$o->p, $o::$q, $o::Z]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [16384:Constant K::A is deprecated@9][16384:Constant K::B is deprecated since 2.0, use B@9][1,2]
#2 [16384:Constant K::A is deprecated@3]2
#3 [16384:Constant K::A is deprecated@3][16384:Constant K::B is deprecated since 2.0, use B@3][16384:Constant K::P is deprecated@3][1,2,4]
#4 [16384:Constant K::A is deprecated@12][16384:Constant K::A is deprecated@4][1,1]
#5 [16384:Constant K::A is deprecated@13][16384:Constant K::A is deprecated@13][16384:Constant K::B is deprecated since 2.0, use B@13][1,1,2,true]
#6 [16384:Constant IK::I is deprecated, iface@14][16384:Constant IK::I is deprecated, iface@14][9,9]
#8 [1,true,false,1,{"A":1,"B":2,"C":2,"P":4}]
#10 [["final","public","private(set)"],["public","protected(set)","readonly"],["virtual","public"]]
#12 [16384:Constant K::A is deprecated@17][1,3]
#13 ["get","Set",2]
#14 [16384:Constant class@anonymous::Z is deprecated@19][16384:Constant class@anonymous::Z is deprecated@19][16384:Constant class@anonymous::Z is deprecated@19][1,1,1]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn deprecated_constant_in_constant_expressions() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class K { #[\Deprecated] const A = 1; const C = self::A + 1; const D = [self::A, self::A]; public $p = self::A; static $s = K::A; function f($x = self::A) { return $x; } }
t(1, function(){ return [K::C, K::C, K::D]; });
t(2, function(){ return [(new K)->p, (new K)->p, K::$s, K::$s]; });
t(4, function(){ return [(new ReflectionClassConstant('K', 'C'))->getValue(), (new ReflectionClass('K'))->getConstants(), (new ReflectionClassConstant('K', 'A'))->getValue(), (new ReflectionClass('K'))->getConstant('A')]; });
t(5, function(){ static $z = K::A; return [$z, K::A]; });
t(6, function(){ return [isset(K::D[0]), K::A <=> 1, match(1) { K::A => 'm' }]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [16384:Constant K::A is deprecated@3][16384:Constant K::A is deprecated@3][16384:Constant K::A is deprecated@3][2,2,[1,1]]
#2 [16384:Constant K::A is deprecated@3][16384:Constant K::A is deprecated@3][1,1,1,1]
#4 [2,{"A":1,"C":2,"D":[1,1]},1,1]
#5 [16384:Constant K::A is deprecated@7][16384:Constant K::A is deprecated@7][1,1]
#6 [16384:Constant K::A is deprecated@8][16384:Constant K::A is deprecated@8][true,0,"m"]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
