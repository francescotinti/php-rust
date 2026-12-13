//! S-195, S-195 cure 101: properties, class constants and parameters judged while compiling (types they cannot have, literal defaults, readonly, promotion, redefinition)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn decl_0() {
    check(r##"class C { public void $p; }"##, r##"
Fatal error: Property C::$p cannot have type void in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_1() {
    check(r##"class C { public callable $p; }"##, r##"
Fatal error: Property C::$p cannot have type callable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_2() {
    check(r##"class C { public never $p; }"##, r##"
Fatal error: Property C::$p cannot have type never in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_3() {
    check(r##"class C { public ?callable $p; }"##, r##"
Fatal error: Property C::$p cannot have type ?callable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_4() {
    check(r##"class C { public callable|int $p; }"##, r##"
Fatal error: Property C::$p cannot have type callable|int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_5() {
    check(r##"class C { static callable $p; }"##, r##"
Fatal error: Property C::$p cannot have type callable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_6() {
    check(r##"class C { public readonly $p; }"##, r##"
Fatal error: Readonly property C::$p must have type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_7() {
    check(r##"class C { public readonly int $p = 1; }"##, r##"
Fatal error: Readonly property C::$p cannot have default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_8() {
    check(r##"class C { public static readonly int $p; }"##, r##"
Fatal error: Static property C::$p cannot be readonly in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_9() {
    check(r##"class C { readonly static int $p = 1; }"##, r##"
Fatal error: Readonly property C::$p cannot have default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_10() {
    check(r##"class C { public int $p = null; }"##, r##"
Fatal error: Default value for property of type int may not be null. Use the nullable type ?int to allow null default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_11() {
    check(r##"class C { public int|string $p = null; }"##, r##"
Fatal error: Default value for property of type string|int may not be null. Use the nullable type string|int|null to allow null default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_12() {
    check(r##"class C { public int $p = "x"; }"##, r##"
Fatal error: Cannot use string as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_13() {
    check(r##"class C { public int $p = 1.5; }"##, r##"
Fatal error: Cannot use float as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_14() {
    check(r##"class C { public bool $p = 0; }"##, r##"
Fatal error: Cannot use int as default value for property C::$p of type bool in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_15() {
    check(r##"class C { public array $p = 1; }"##, r##"
Fatal error: Cannot use int as default value for property C::$p of type array in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_16() {
    check(r##"class C { public iterable $p = []; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_17() {
    check(r##"class C { public A&B $p = null; }"##, r##"
Fatal error: Cannot use null as default value for property C::$p of type A&B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_18() {
    check(r##"class C { public int $p = X; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_19() {
    check(r##"class C { public int $p = 1+1; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_20() {
    check(r##"class C { public string $p = "a"."b"; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_21() {
    check(r##"class C { public ?int $p = null; public mixed $q = null; public int|null $r = null; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_22() {
    check(r##"class C { public int $p = "1"; }"##, r##"
Fatal error: Cannot use string as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_23() {
    check(r##"class C { public string $p = 1; }"##, r##"
Fatal error: Cannot use int as default value for property C::$p of type string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_24() {
    check(r##"class C { public (A&B)|null $p = null; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_25() {
    check(r##"class C { public (A&B)|int $p = null; }"##, r##"
Fatal error: Default value for property of type (A&B)|int may not be null. Use the nullable type (A&B)|int|null to allow null default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_26() {
    check(r##"class C { public self $p = null; }"##, r##"
Fatal error: Default value for property of type C may not be null. Use the nullable type ?C to allow null default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_27() {
    check(r##"class C { public iterable $p = null; }"##, r##"
Fatal error: Default value for property of type Traversable|array may not be null. Use the nullable type Traversable|array|null to allow null default value in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_28() {
    check(r##"class C { public int|float $p = "s"; }"##, r##"
Fatal error: Cannot use string as default value for property C::$p of type int|float in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_29() {
    check(r##"class C { public ?A $p = []; }"##, r##"
Fatal error: Cannot use array as default value for property C::$p of type ?A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_30() {
    check(r##"class C { public float $p = 1, $q = "x"; }"##, r##"
Fatal error: Cannot use string as default value for property C::$q of type float in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_31() {
    check(r##"class C { public int $p = -1; public float $q = -1; public int $r = +1; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_32() {
    check(r##"class C { public int $p = [1][0]; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_33() {
    check(r##"class C { public int $p = true ? 1 : 2; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_34() {
    check(r##"class C { public bool $p = !1; public string $s = __CLASS__; public int $l = __LINE__; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_35() {
    check(r##"class C { public int $p = PHP_INT_MAX; public int $q = self::X; const X = 1; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_36() {
    check(r##"class C { public static int $p = "x"; }"##, r##"
Fatal error: Cannot use string as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_37() {
    check(r##"class C { public false $p = true; }"##, r##"
Fatal error: Cannot use true as default value for property C::$p of type false in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_38() {
    check(r##"class C { public true $p = true; public false $q = false; public null $n = null; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_39() {
    check(r##"class C { const void X = 1; }"##, r##"
Fatal error: Class constant C::X cannot have type void in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_40() {
    check(r##"class C { const callable X = 1; }"##, r##"
Fatal error: Class constant C::X cannot have type callable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_41() {
    check(r##"class C { const never X = 1; }"##, r##"
Fatal error: Class constant C::X cannot have type never in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_42() {
    check(r##"class C { const static X = 1; }"##, r##"
Fatal error: Cannot use int as value for class constant C::X of type static in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_43() {
    check(r##"class C { const int X = "s"; }"##, r##"
Fatal error: Cannot use string as value for class constant C::X of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_44() {
    check(r##"class C { const int X = null; }"##, r##"
Fatal error: Cannot use null as value for class constant C::X of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_45() {
    check(r##"class C { const ?int X = null; const mixed Y = []; const int Z = 1 + 1; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_46() {
    check(r##"interface I { const string X = 1; }"##, r##"
Fatal error: Cannot use int as value for class constant I::X of type string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_47() {
    check(r##"enum E { const int X = "a"; }"##, r##"
Fatal error: Cannot use string as value for class constant E::X of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_48() {
    check(r##"class C { const int|string X = 1.5; }"##, r##"
Fatal error: Cannot use float as value for class constant C::X of type string|int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_49() {
    check(r##"class C { const A X = 1; }"##, r##"
Fatal error: Cannot use int as value for class constant C::X of type A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_50() {
    check(r##"class C { const array X = [], Y = 1; }"##, r##"
Fatal error: Cannot use int as value for class constant C::Y of type array in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_51() {
    check(r##"function f(int $a = "s") {}"##, r##"
Fatal error: Cannot use string as default value for parameter $a of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_52() {
    check(r##"function f(float $a = 1) { var_dump($a); } f();"##, r##"float(1)"##, 0);
}

#[test]
fn decl_53() {
    check(r##"function f(int $a = 1.5) {}"##, r##"
Fatal error: Cannot use float as default value for parameter $a of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_54() {
    check(r##"function f(A $a = 1) {}"##, r##"
Fatal error: Cannot use int as default value for parameter $a of type A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_55() {
    check(r##"function f(int|string $a = []) {}"##, r##"
Fatal error: Cannot use array as default value for parameter $a of type string|int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_56() {
    check(r##"function f(?int $a = "x") {}"##, r##"
Fatal error: Cannot use string as default value for parameter $a of type ?int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_57() {
    check(r##"function f(int $a = X) { echo "ok"; }"##, r##""##, 0);
}

#[test]
fn decl_58() {
    check(r##"$f = fn(int $a = "s") => 1;"##, r##"
Fatal error: Cannot use string as default value for parameter $a of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_59() {
    check(r##"class C { function m(array $a = 1) {} }"##, r##"
Fatal error: Cannot use int as default value for parameter $a of type array in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_60() {
    check(r##"function f(iterable $a = 1) {}"##, r##"
Fatal error: Cannot use int as default value for parameter $a of type Traversable|array in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_61() {
    check(r##"function f(mixed $a = null, int ...$r) { echo "ok"; }"##, r##""##, 0);
}

#[test]
fn decl_62() {
    check(r##"function f($a, $a) {}"##, r##"
Fatal error: Redefinition of parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_63() {
    check(r##"function f($a, $b, ...$a) {}"##, r##"
Fatal error: Redefinition of parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_64() {
    check(r##"$f = function($a, $a) {};"##, r##"
Fatal error: Redefinition of parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_65() {
    check(r##"$f = fn($a, $a) => 1;"##, r##"
Fatal error: Redefinition of parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_66() {
    check(r##"class C { function m($x, $x) {} }"##, r##"
Fatal error: Redefinition of parameter $x in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_67() {
    check(r##"class C { function f(public $a) {} }"##, r##"
Fatal error: Cannot declare promoted property outside a constructor in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_68() {
    check(r##"abstract class C { abstract function __construct(public $a); }"##, r##"
Fatal error: Cannot declare promoted property in an abstract constructor in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_69() {
    check(r##"interface I { function __construct(public $a); }"##, r##"
Fatal error: Cannot declare promoted property in an abstract constructor in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_70() {
    check(r##"class C { function __construct(public ...$a) {} }"##, r##"
Fatal error: Cannot declare variadic promoted property in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_71() {
    check(r##"class C { function __construct(public callable $a) {} }"##, r##"
Fatal error: Property C::$a cannot have type callable in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_72() {
    check(r##"function f(public $a) {}"##, r##"
Fatal error: Cannot declare promoted property outside a constructor in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_73() {
    check(r##"$f = function(private $a) {};"##, r##"
Fatal error: Cannot declare promoted property outside a constructor in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_74() {
    check(r##"class C { function __construct(public int $a = null) {} }"##, r##"
Fatal error: Cannot use null as default value for parameter $a of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_75() {
    check(r##"class C { function __construct(public readonly $a) {} }"##, r##"
Fatal error: Readonly property C::$a must have type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_76() {
    check(r##"trait T { function __construct(public $a) {} } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_77() {
    check(r##"class C { function __construct(public $a, public $a) {} }"##, r##"
Fatal error: Redefinition of parameter $a in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_78() {
    check(r##"function f(int $a = true) {}"##, r##"
Fatal error: Cannot use bool as default value for parameter $a of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_79() {
    check(r##"function f(?string $a = false) {}"##, r##"
Fatal error: Cannot use bool as default value for parameter $a of type ?string in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_80() {
    check(r##"class C { const bool X = 1; const int Y = true; }"##, r##"
Fatal error: Cannot use int as value for class constant C::X of type bool in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_81() {
    check(r##"class C { public int $p = 99999999999999999999; }"##, r##"
Fatal error: Cannot use float as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_82() {
    check(r##"class C { public float $p = -99999999999999999999; public int $q = -5; } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_83() {
    check(r##"class C { public array $p = [1, "a" => [2]]; public array $q = array(); } echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn decl_84() {
    check(r##"class C { public int $p = []; }"##, r##"
Fatal error: Cannot use array as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_85() {
    check(r##"namespace N; class C { public ?\A\B $p = 1; }"##, r##"
Fatal error: Cannot use int as default value for property N\C::$p of type ?A\B in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_86() {
    check(r##"namespace N; use X\Y; class C { public Y|int $p = "s"; }"##, r##"
Fatal error: Cannot use string as default value for property N\C::$p of type X\Y|int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_87() {
    check(r##"class C { function __construct(protected int|string $a = 1.5) {} }"##, r##"
Fatal error: Cannot use float as default value for parameter $a of type string|int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_88() {
    check(r##"$o = new class { public int $p = "x"; };"##, r##"
Fatal error: Cannot use string as default value for property class@anonymous::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_89() {
    check(r##"trait T { public int $p = "x"; }"##, r##"
Fatal error: Cannot use string as default value for property T::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn decl_90() {
    check(r##"class C { var int $p = "s"; }"##, r##"
Fatal error: Cannot use string as default value for property C::$p of type int in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
