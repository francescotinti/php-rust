//! S-195, cure 87 — WeakReference and WeakMap refuse what they refuse in Zend: direct instantiation, clone of a
//! WeakReference, serialization and unserialization, non-object keys; `WeakReference::create` returns the same
//! object while one lives for its referent.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c87_weak_api_0() {
    check(r##"new WeakReference();"##, r##"
Fatal error: Uncaught Error: Direct instantiation of WeakReference is not allowed, use WeakReference::create instead in Command line code:1
Stack trace:
#0 Command line code(1): WeakReference->__construct()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c87_weak_api_1() {
    check(r##"try { new WeakReference(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Direct instantiation of WeakReference is not allowed, use WeakReference::create instead"##, 0);
}

#[test]
fn c87_weak_api_2() {
    check(r##"$o = new stdClass; $r = WeakReference::create($o); var_dump($r === WeakReference::create($o)); $r2 = WeakReference::create(new stdClass); var_dump($r === $r2);"##, r##"bool(true)
bool(false)"##, 0);
}

#[test]
fn c87_weak_api_3() {
    check(r##"$o = new stdClass; $r = WeakReference::create($o); $id = spl_object_id($r); unset($r); $r = WeakReference::create($o); var_dump($r->get() === $o);"##, r##"bool(true)"##, 0);
}

#[test]
fn c87_weak_api_4() {
    check(r##"$o = new stdClass; $r = WeakReference::create($o); unset($o); var_dump($r->get()); $o = new stdClass; $q = WeakReference::create($o); var_dump($q === $r, $q->get() === $o);"##, r##"NULL
bool(false)
bool(true)"##, 0);
}

#[test]
fn c87_weak_api_5() {
    check(r##"$wr = WeakReference::create(new stdClass); var_dump($wr->disallow); var_dump(isset($wr->disallow)); unset($wr->disallow);"##, r##"Warning: Undefined property: WeakReference::$disallow in Command line code on line 1
NULL
bool(false)"##, 0);
}

#[test]
fn c87_weak_api_6() {
    check(r##"$o = new stdClass; $wr = WeakReference::create($o); try { $wr->disallow = "writes"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot create dynamic property WeakReference::$disallow"##, 0);
}

#[test]
fn c87_weak_api_7() {
    check(r##"$o = new stdClass; $wr = WeakReference::create($o); try { $d = &$wr->disallowed; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot create dynamic property WeakReference::$disallowed"##, 0);
}

#[test]
fn c87_weak_api_8() {
    check(r##"$o = new stdClass; $wr = WeakReference::create($o); try { serialize($wr); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { var_dump(unserialize('O:13:"WeakReference":0:{}')); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { serialize([1, [$wr]]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Exception: Serialization of 'WeakReference' is not allowed
Exception: Unserialization of 'WeakReference' is not allowed
Exception: Serialization of 'WeakReference' is not allowed"##, 0);
}

#[test]
fn c87_weak_api_9() {
    check(r##"$o = new stdClass; $wr = WeakReference::create($o); try { $c = clone $wr; var_dump($c === $wr, $c->get() === $o); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Trying to clone an uncloneable object of class WeakReference"##, 0);
}

#[test]
fn c87_weak_api_10() {
    check(r##"$map = new WeakMap; try { $map[1] = 2; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { var_dump($map[1]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { isset($map[1]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unset($map[1]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object"##, 0);
}

#[test]
fn c87_weak_api_11() {
    check(r##"$map = new WeakMap; try { $map["a"] = 2; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { $map[null] = 2; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { $map[[1]] = 2; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { var_dump(isset($map[1.5]), empty($map["x"])); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object
TypeError: WeakMap key must be an object"##, 0);
}

#[test]
fn c87_weak_api_12() {
    check(r##"$map = new WeakMap; var_dump($map->prop); var_dump(isset($map->prop)); unset($map->prop);"##, r##"Warning: Undefined property: WeakMap::$prop in Command line code on line 1
NULL
bool(false)"##, 0);
}

#[test]
fn c87_weak_api_13() {
    check(r##"$map = new WeakMap; try { $map->prop = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { $map->prop[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { $r =& $map->prop; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Error: Cannot create dynamic property WeakMap::$prop
Error: Cannot create dynamic property WeakMap::$prop
Error: Cannot create dynamic property WeakMap::$prop"##, 0);
}

#[test]
fn c87_weak_api_14() {
    check(r##"$map = new WeakMap; try { serialize($map); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unserialize('C:7:"WeakMap":0:{}'); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unserialize('O:7:"WeakMap":0:{}'); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Exception: Serialization of 'WeakMap' is not allowed
Exception: Unserialization of 'WeakMap' is not allowed
Exception: Unserialization of 'WeakMap' is not allowed"##, 0);
}

#[test]
fn c87_weak_api_15() {
    check(r##"$map = new WeakMap; $o = new stdClass; $map[$o] = 1; $c = clone $map; var_dump($c == $map, count($c)); unset($o); var_dump(count($c), count($map));"##, r##"bool(true)
int(1)
int(0)
int(0)"##, 0);
}

#[test]
fn c87_weak_api_16() {
    check(r##"$map = new WeakMap; try { var_dump($map->count(), isset($map[new stdClass]), empty($map[new stdClass])); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }try { unset($map[new stdClass]); echo "ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"int(0)
bool(false)
bool(true)
ok"##, 0);
}

#[test]
fn c87_weak_api_17() {
    check(r##"$o = new stdClass; $a = WeakReference::create($o); $b = WeakReference::create($o); var_dump($a === $b, spl_object_id($a) === spl_object_id($b)); unset($a, $b); $c = WeakReference::create($o); var_dump($c->get() === $o); $p = new stdClass; var_dump(WeakReference::create($p) === $c);"##, r##"bool(true)
bool(true)
bool(true)
bool(false)"##, 0);
}

#[test]
fn c87_weak_api_18() {
    check(r##"function mk() { $o = new stdClass; return WeakReference::create($o); } $r = mk(); var_dump($r->get()); $o2 = new stdClass; $r2 = WeakReference::create($o2); var_dump($r === $r2, $r2->get() === $o2, $r->get());"##, r##"NULL
bool(false)
bool(true)
NULL"##, 0);
}

#[test]
fn c87_weak_api_19() {
    check(r##"$o = new stdClass; $r = WeakReference::create($o); $s = WeakReference::create($o); $o = null; var_dump($r->get(), $r === $s); gc_collect_cycles(); echo "ok\n";"##, r##"NULL
bool(true)
ok"##, 0);
}

#[test]
fn c87_weak_api_20() {
    check(r##"class D { function __destruct() { echo "D\n"; } } $o = new D; $r = WeakReference::create($o); $o = null; echo "after\n"; var_dump($r->get());"##, r##"D
after
NULL"##, 0);
}

#[test]
fn c87_weak_api_21() {
    check(r##"class X { public $r; function __construct() { $this->r = WeakReference::create($this); } function __destruct() { echo "dx\n"; } } $x = new X; var_dump($x->r->get() === $x); $x = null; echo "end\n";"##, r##"bool(true)
dx
end"##, 0);
}

#[test]
fn c87_weak_api_22() {
    check(r##"try { $r = new WeakReference; } catch (Error $e) { echo $e->getMessage(), "|", $e->getLine(), "\n"; } $o = new stdClass; $w = WeakReference::create($o); try { $w->__construct(); } catch (Error $e) { echo get_class($e), ":", $e->getMessage(), "\n"; }"##, r##"Direct instantiation of WeakReference is not allowed, use WeakReference::create instead|1
Error:Direct instantiation of WeakReference is not allowed, use WeakReference::create instead"##, 0);
}

#[test]
fn c87_weak_api_23() {
    check(r##"$m = new WeakMap; try { echo serialize([$m]); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } try { unserialize('a:1:{i:0;O:7:"WeakMap":0:{}}'); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } try { var_dump(unserialize('O:13:"weakreference":0:{}')); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Exception:Serialization of 'WeakMap' is not allowed
Exception:Unserialization of 'WeakMap' is not allowed
Unserialization of 'WeakReference' is not allowed"##, 0);
}

#[test]
fn c87_weak_api_24() {
    check(r##"try { class MyMap extends WeakMap {} } catch (Error $e) { echo $e->getMessage(); }"##, r##"
Fatal error: Class MyMap cannot extend final class WeakMap in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn c87_weak_api_25() {
    check(r##"$m = new WeakMap; $o = new stdClass; $m[$o] = 1; var_dump(isset($m[$o]), empty($m[$o])); unset($m[$o]); var_dump(isset($m[$o]), count($m)); try { var_dump(empty($m["s"])); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"bool(true)
bool(false)
bool(false)
int(0)
WeakMap key must be an object"##, 0);
}

#[test]
fn c87_weak_api_26() {
    check(r##"try { unserialize('O:3:"PDO":0:{}'); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } var_dump(unserialize('O:8:"stdClass":0:{}'));"##, r##"Exception:Unserialization of 'PDO' is not allowed
object(stdClass)#2 (0) {
}"##, 0);
}
