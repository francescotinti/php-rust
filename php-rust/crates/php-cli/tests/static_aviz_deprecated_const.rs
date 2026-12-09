//! S-195 p.78 — `private(set)` / `protected(set)` on a STATIC property (8.5) is enforced where the property is
//! written; a global `const` declared with `#[\Deprecated]` raises where it is read.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn static_asymmetric_visibility_and_deprecated_global_const() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
#[\Deprecated("gone", since: "3.1")] const GC = 5;
#[\Deprecated] const GD = 6; const GE = 7;
const OK = 1;
class St { public static private(set) int $n = 1; public static protected(set) array $a = []; protected static private(set) int $p = 0; static function inc() { self::$a[] = 1; return ++self::$n; } }
class St2 extends St { static function w() { static::$a[] = 2; return count(self::$a); } static function x() { self::$n = 5; } }
t(1, function(){ return [GC, GD, GE, OK, \GC]; });
t(2, function(){ return [defined('GC'), constant('OK')]; });
t(3, function(){ St::inc(); return [St::$n, St::$a]; });
t(4, function(){ St::$n = 9; return St::$n; });
t(5, function(){ St::$n++; return St::$n; });
t(6, function(){ St::$n += 2; return St::$n; });
t(8, function(){ $r = &St::$n; return 1; });
t(9, function(){ return [St2::w(), St::$a]; });
t(10, function(){ St2::x(); return St::$n; });
t(11, function(){ $c = 'St'; $c::$n = 3; return 1; });
t(12, function(){ $c = 'St'; $p = 'a'; $c::$$p = []; return 1; });
t(14, function(){ return St::$p; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [16384:Constant GC is deprecated since 3.1, gone@8][16384:Constant GD is deprecated@8][16384:Constant GC is deprecated since 3.1, gone@8][5,6,7,1,5]
#2 [true,1]
#3 [2,[1]]
#4 Error:Cannot modify private(set) property St::$n from global scope
#5 Error:Cannot indirectly modify private(set) property St::$n from global scope
#6 Error:Cannot indirectly modify private(set) property St::$n from global scope
#8 Error:Cannot indirectly modify private(set) property St::$n from global scope
#9 [2,[1,2]]
#10 Error:Cannot modify private(set) property St::$n from scope St2
#11 Error:Cannot modify private(set) property St::$n from global scope
#12 Error:Cannot modify protected(set) property St::$a from global scope
#14 Error:Cannot access protected property St::$p"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
