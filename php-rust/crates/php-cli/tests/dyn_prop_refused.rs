//! S-195, cure 86 — a class that refuses dynamic properties (every readonly class; Fiber, WeakMap, WeakReference,
//! Random\\*, Directory) throws `Cannot create dynamic property` where the others only deprecate, and a write
//! through a dynamic name raises the same deprecation as a literal one.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c86_dyn_prop_refused_0() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_1() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_2() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_3() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_4() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_5() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_6() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_7() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_8() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_9() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_10() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_11() {
    check(r##"readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_12() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"set zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_13() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $o->zz .= "a"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"get zz
set zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_14() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"get zz

Notice: Indirect modification of overloaded property R::$zz has no effect in Command line code on line 1
Error: Attempt to assign property "y" on int
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_15() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
get zz
int(1)
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_16() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"set zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_17() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"set a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_18() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"set zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_19() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"set zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_20() {
    check(r##"readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"get zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_21() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_22() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_23() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_24() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_25() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_26() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_27() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_28() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_29() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_30() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_31() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_32() {
    check(r##"readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_33() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_34() {
    check(r##"$o = new readonly class { public int $a; }; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_35() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_36() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_37() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_38() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_39() {
    check(r##"$o = new readonly class { public int $a; }; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_40() {
    check(r##"$o = new readonly class { public int $a; }; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_41() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_42() {
    check(r##"$o = new readonly class { public int $a; }; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_43() {
    check(r##"$o = new readonly class { public int $a; }; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_44() {
    check(r##"$o = new readonly class { public int $a; }; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property class@anonymous::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_45() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_46() {
    check(r##"$o = new Fiber(fn() => 1); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_47() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_48() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_49() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_50() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_51() {
    check(r##"$o = new Fiber(fn() => 1); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_52() {
    check(r##"$o = new Fiber(fn() => 1); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_53() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_54() {
    check(r##"$o = new Fiber(fn() => 1); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_55() {
    check(r##"$o = new Fiber(fn() => 1); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_56() {
    check(r##"$o = new Fiber(fn() => 1); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Fiber::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_57() {
    check(r##"$o = new WeakMap; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_58() {
    check(r##"$o = new WeakMap; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_59() {
    check(r##"$o = new WeakMap; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_60() {
    check(r##"$o = new WeakMap; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_61() {
    check(r##"$o = new WeakMap; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_62() {
    check(r##"$o = new WeakMap; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_63() {
    check(r##"$o = new WeakMap; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_64() {
    check(r##"$o = new WeakMap; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_65() {
    check(r##"$o = new WeakMap; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_66() {
    check(r##"$o = new WeakMap; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_67() {
    check(r##"$o = new WeakMap; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_68() {
    check(r##"$o = new WeakMap; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakMap::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_69() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_70() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_71() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_72() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_73() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_74() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_75() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_76() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_77() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_78() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_79() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_80() {
    check(r##"$k = new stdClass; $o = WeakReference::create($k); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property WeakReference::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_81() {
    check(r##"$o = new Random\Randomizer; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_82() {
    check(r##"$o = new Random\Randomizer; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_83() {
    check(r##"$o = new Random\Randomizer; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_84() {
    check(r##"$o = new Random\Randomizer; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_85() {
    check(r##"$o = new Random\Randomizer; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_86() {
    check(r##"$o = new Random\Randomizer; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_87() {
    check(r##"$o = new Random\Randomizer; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_88() {
    check(r##"$o = new Random\Randomizer; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_89() {
    check(r##"$o = new Random\Randomizer; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_90() {
    check(r##"$o = new Random\Randomizer; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_91() {
    check(r##"$o = new Random\Randomizer; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_92() {
    check(r##"$o = new Random\Randomizer; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Randomizer::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_93() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_94() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_95() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_96() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_97() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_98() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_99() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_100() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_101() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_102() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_103() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_104() {
    check(r##"$o = new Random\Engine\Mt19937(1); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Mt19937::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_105() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_106() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_107() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_108() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_109() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_110() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_111() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_112() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_113() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_114() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_115() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_116() {
    check(r##"$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Xoshiro256StarStar::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_117() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_118() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_119() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_120() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_121() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_122() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_123() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_124() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_125() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_126() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_127() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_128() {
    check(r##"$o = new Random\Engine\PcgOneseq128XslRr64(1); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\PcgOneseq128XslRr64::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_129() {
    check(r##"$o = new Random\Engine\Secure; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_130() {
    check(r##"$o = new Random\Engine\Secure; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_131() {
    check(r##"$o = new Random\Engine\Secure; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_132() {
    check(r##"$o = new Random\Engine\Secure; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_133() {
    check(r##"$o = new Random\Engine\Secure; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_134() {
    check(r##"$o = new Random\Engine\Secure; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_135() {
    check(r##"$o = new Random\Engine\Secure; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_136() {
    check(r##"$o = new Random\Engine\Secure; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_137() {
    check(r##"$o = new Random\Engine\Secure; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_138() {
    check(r##"$o = new Random\Engine\Secure; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_139() {
    check(r##"$o = new Random\Engine\Secure; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_140() {
    check(r##"$o = new Random\Engine\Secure; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Random\Engine\Secure::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_141() {
    check(r##"$o = dir("."); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_142() {
    check(r##"$o = dir("."); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_143() {
    check(r##"$o = dir("."); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_144() {
    check(r##"$o = dir("."); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_145() {
    check(r##"$o = dir("."); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_146() {
    check(r##"$o = dir("."); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_147() {
    check(r##"$o = dir("."); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_148() {
    check(r##"$o = dir("."); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_149() {
    check(r##"$o = dir("."); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_150() {
    check(r##"$o = dir("."); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_151() {
    check(r##"$o = dir("."); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_152() {
    check(r##"$o = dir("."); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property Directory::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_153() {
    check(r##"$o = new stdClass; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_154() {
    check(r##"$o = new stdClass; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_155() {
    check(r##"$o = new stdClass; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_156() {
    check(r##"$o = new stdClass; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Warning: Undefined property: stdClass::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_157() {
    check(r##"$o = new stdClass; try { $o->zz .= "a"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Warning: Undefined property: stdClass::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_158() {
    check(r##"$o = new stdClass; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_159() {
    check(r##"$o = new stdClass; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Attempt to assign property "y" on null
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_160() {
    check(r##"$o = new stdClass; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_161() {
    check(r##"$o = new stdClass; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_162() {
    check(r##"$o = new stdClass; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_163() {
    check(r##"$o = new stdClass; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_164() {
    check(r##"$o = new stdClass; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_165() {
    check(r##"$o = new stdClass; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_166() {
    check(r##"class N {} $o = new N; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_167() {
    check(r##"class N {} $o = new N; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_168() {
    check(r##"class N {} $o = new N; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_169() {
    check(r##"class N {} $o = new N; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1

Warning: Undefined property: N::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_170() {
    check(r##"class N {} $o = new N; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_171() {
    check(r##"class N {} $o = new N; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
Error: Attempt to assign property "y" on null
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_172() {
    check(r##"class N {} $o = new N; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_173() {
    check(r##"class N {} $o = new N; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_174() {
    check(r##"class N {} $o = new N; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$a b is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_175() {
    check(r##"class N {} $o = new N; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_176() {
    check(r##"class N {} $o = new N; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_177() {
    check(r##"class N {} $o = new N; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_178() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_179() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_180() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_181() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Warning: Undefined property: N::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_182() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz .= "a"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Warning: Undefined property: N::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_183() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_184() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Attempt to assign property "y" on null
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_185() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_186() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_187() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_188() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_189() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_190() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_191() {
    check(r##"enum E { case A; } $o = E::A; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_192() {
    check(r##"enum E { case A; } $o = E::A; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_193() {
    check(r##"enum E { case A; } $o = E::A; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_194() {
    check(r##"enum E { case A; } $o = E::A; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_195() {
    check(r##"enum E { case A; } $o = E::A; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_196() {
    check(r##"enum E { case A; } $o = E::A; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_197() {
    check(r##"enum E { case A; } $o = E::A; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_198() {
    check(r##"enum E { case A; } $o = E::A; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_199() {
    check(r##"enum E { case A; } $o = E::A; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Error: Cannot create dynamic property E::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_200() {
    check(r##"$o = new ArrayObject; try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_201() {
    check(r##"$o = new ArrayObject; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_202() {
    check(r##"$o = new ArrayObject; try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_203() {
    check(r##"$o = new ArrayObject; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1

Warning: Undefined property: ArrayObject::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_204() {
    check(r##"$o = new ArrayObject; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_205() {
    check(r##"$o = new ArrayObject; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
Error: Attempt to assign property "y" on null
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_206() {
    check(r##"$o = new ArrayObject; try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_207() {
    check(r##"$o = new ArrayObject; try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_208() {
    check(r##"$o = new ArrayObject; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$a b is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_209() {
    check(r##"$o = new ArrayObject; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_210() {
    check(r##"$o = new ArrayObject; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_211() {
    check(r##"$o = new ArrayObject; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property ArrayObject::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_212() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_213() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_214() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_215() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1

Warning: Undefined property: N::$zz in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_216() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_217() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
Error: Attempt to assign property "y" on null
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_218() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_219() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_220() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$a b is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_221() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_222() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_223() {
    check(r##"class N { public $d; } $o = new N; unset($o->d); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Deprecated: Creation of dynamic property N::$zz is deprecated in Command line code on line 1
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_224() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->zz = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_225() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_226() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->zz[] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_227() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_228() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_229() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_230() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { var_dump(isset($o->zz)); unset($o->zz); var_dump($o->zz ?? "d"); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
bool(false)
string(1) "d"
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_231() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $n = "zz"; $o->$n = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_232() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$a b
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_233() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_234() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_235() {
    check(r##"readonly class R { public int $d; function __construct() { $this->d = 1; } function f() { $this->zz = 1; } } $o = new R; try { $o->f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";"##, r##"Cannot create dynamic property R::$zz
Error: Cannot create dynamic property R::$zz
end"##, 0);
}

#[test]
fn c86_dyn_prop_refused_236() {
    check(r##"class N { public $p; } $o = new N; $o->p = new N; $o->p->q = 1; $n = "r"; $o->p->$n = 2; $o->$n = 3; $o->$n = 4; var_dump($o);"##, r##"Deprecated: Creation of dynamic property N::$q is deprecated in Command line code on line 1

Deprecated: Creation of dynamic property N::$r is deprecated in Command line code on line 1

Deprecated: Creation of dynamic property N::$r is deprecated in Command line code on line 1
object(N)#1 (2) {
  ["p"]=>
  object(N)#2 (3) {
    ["p"]=>
    NULL
    ["q"]=>
    int(1)
    ["r"]=>
    int(2)
  }
  ["r"]=>
  int(4)
}"##, 0);
}

#[test]
fn c86_dyn_prop_refused_237() {
    check(r##"class N { public $p; private $h; function f() { $n = "h"; $this->$n = 1; $m = "p"; $this->$m = 2; $k = "new"; $this->$k = 3; } } (new N)->f(); echo "ok\n";"##, r##"Deprecated: Creation of dynamic property N::$new is deprecated in Command line code on line 1
ok"##, 0);
}

#[test]
fn c86_dyn_prop_refused_238() {
    check(r##"#[AllowDynamicProperties] class N {} $o = new N; $n = "a"; $o->$n = 1; $o->{"b" . 1} = 2; $s = new stdClass; $s->$n = 1; $s->{"0"} = 2; var_dump($o, $s);"##, r##"object(N)#1 (2) {
  ["a"]=>
  int(1)
  ["b1"]=>
  int(2)
}
object(stdClass)#2 (2) {
  ["a"]=>
  int(1)
  ["0"]=>
  int(2)
}"##, 0);
}

#[test]
fn c86_dyn_prop_refused_239() {
    check(r##"class M { function __set($n, $v) { echo "set $n\n"; } } $o = new M; $n = "a"; $o->$n = 1;"##, r##"set a"##, 0);
}

#[test]
fn c86_dyn_prop_refused_240() {
    check(r##"class N {} $o = new N; $arr = ["x" => 1, "y" => 2]; foreach ($arr as $k => $v) { $o->$k = $v; } var_dump($o);"##, r##"Deprecated: Creation of dynamic property N::$x is deprecated in Command line code on line 1

Deprecated: Creation of dynamic property N::$y is deprecated in Command line code on line 1
object(N)#1 (2) {
  ["x"]=>
  int(1)
  ["y"]=>
  int(2)
}"##, 0);
}
