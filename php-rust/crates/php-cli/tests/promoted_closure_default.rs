//! S-195 p.77 — a closure as the default of a constructor-promoted parameter (its own parameter list wiped the
//! promoted properties collected so far: the property was never assigned); a DNF member `(A&B)` in Reflection;
//! `E_STRICT` is deprecated where it is read. Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn promoted_closure_default_dnf_e_strict() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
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
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 ["def",{},[1]]
#2 ["def",5]
#3 [4,10,3]
#4 [1,2]
#5 ["(Countable&ArrayAccess)|null","(A&B)|(C&D)|int","?static",true]
#6 [8192:Constant E_STRICT is deprecated since 8.4, the error level was removed@11][8192:Constant E_STRICT is deprecated since 8.4, the error level was removed@11][2048,30719,30719]
#7 [8192:Constant E_STRICT is deprecated since 8.4, the error level was removed@12]false"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn promoted_closure_default_calls() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class CE { public function __construct(public Closure $c = static function() { return 'def'; }, public $d = new stdClass, public array $e = [1]) {} }
t(1, function(){ $o = new CE; return [($o->c)(), $o->d, $o->e]; });
function fd($c = static function() { return 'fd'; }) { return $c(); }
t(2, function(){ return fd(); });
class CM { function m($c = static function() { return 'cm'; }, $n = 1) { return [$c(), $n]; } static function s(Closure $c = static function() { return 's'; }) { return $c(); } }
t(3, function(){ return [(new CM)->m(), CM::s()]; });
t(4, function(){ $o = new CE(d: 5); return [($o->c)(), $o->d]; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 ["def",{},[1]]
#2 "fd"
#3 [["cm",1],"s"]
#4 ["def",5]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
