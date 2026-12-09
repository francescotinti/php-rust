//! S-195 p.82 — `clone` as a function (8.5), `#[\Deprecated]` enum cases (8.3), ini `max_memory_limit` (8.5).
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn p82_clone_fn() {
    let script = r##"class K { public $a = 1; function __clone() { $this->a++; } }
$f = clone(...); echo $f(new K)->a, ' ', get_class($f), ' ', (new ReflectionFunction($f))->getName(), "\n";
var_dump(function_exists('clone'), is_callable('clone'));
echo array_map('clone', [new K, new K])[1]->a, ' ', call_user_func('clone', new K)->a, "\n";
$k = clone(object: new K, withProperties: ['a' => 3]); echo $k->a, "\n";
echo (new ReflectionFunction('clone'))->getNumberOfParameters(), "\n";
try { call_user_func('clone', 5); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"2 Closure clone
bool(true)
bool(true)
2 2
3
2
clone(): Argument #1 ($object) must be of type object, int given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p82_enum_dep() {
    let script = r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$n:$s@$l]"; return true; });
enum Su: int { case A = 1; #[\Deprecated] case B = 2; #[\Deprecated('use A', since: '2.0')] case C = 3; static function pick() { return self::B; } }
echo Su::A->name, "\n";
echo Su::B->name, "\n";
echo Su::C->value, "\n";
echo Su::pick()->name, "\n";
$n = 'B'; echo constant("Su::$n")->name, Su::{$n}->name, "\n";
$c = 'Su'; echo $c::B->value, "\n";
echo Su::from(2)->name, count(Su::cases()), "\n";
echo match (Su::A) { Su::A => 'a', Su::B => 'b' }, "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"A
[16384:Enum case Su::B is deprecated@4]B
[16384:Enum case Su::C is deprecated since 2.0, use A@5]3
[16384:Enum case Su::B is deprecated@2]B
[16384:Enum case Su::B is deprecated@7]B[16384:Enum case Su::B is deprecated@7]B
[16384:Enum case Su::B is deprecated@8]2
B3
a"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p82_max_memory_limit() {
    let script = r##"var_dump(ini_get('max_memory_limit'), ini_set('max_memory_limit', '1G'), ini_get('max_memory_limit'));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"string(2) "-1"
bool(false)
string(2) "-1""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
