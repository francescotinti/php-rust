//! S-195, lot 21: a redeclared property keeps static, readonly, set visibility, visibility and type (do_inherit_property).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn prop_p_ro_a() {
    check(r##"class A { public readonly int $p; } class B extends A { public int $p; } echo "x";"##, r##"Fatal error: Cannot redeclare readonly property A::$p as non-readonly B::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ro_b() {
    check(r##"class A { public int $p; } class B extends A { public readonly int $p; } echo "x";"##, r##"Fatal error: Cannot redeclare non-readonly property A::$p as readonly B::$p in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ro_ok() {
    check(r##"class A { private int $p; } class B extends A { public readonly int $p; } class C { public readonly int $p; } class D extends C { public readonly int $p; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_acc_a() {
    check(r##"class A { public $v; } class B extends A { protected $v; } echo "x";"##, r##"Fatal error: Access level to B::$v must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_acc_b() {
    check(r##"class A { protected $v; } class B extends A { private $v; } echo "x";"##, r##"Fatal error: Access level to B::$v must be protected (as in class A) or weaker in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_acc_c() {
    check(r##"class A { public $v; } class M extends A {} class B extends M { private $v; } echo "x";"##, r##"Fatal error: Access level to B::$v must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_acc_d() {
    check(r##"class A { public static $v; } class B extends A { protected static $v; } echo "x";"##, r##"Fatal error: Access level to B::$v must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_acc_ok() {
    check(r##"class A { private $v; protected $w; } class B extends A { private $v; public $w; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_st_a() {
    check(r##"class A { public static $v; } class B extends A { public $v; } echo "x";"##, r##"Fatal error: Cannot redeclare static A::$v as non static B::$v in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_st_b() {
    check(r##"class A { public $v; } class B extends A { public static $v; } echo "x";"##, r##"Fatal error: Cannot redeclare non static A::$v as static B::$v in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_st_ok() {
    check(r##"class A { private static $v; } class B extends A { public $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_ty_a() {
    check(r##"class A { public int $v; } class B extends A { public string $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_b() {
    check(r##"class A { public int $v; } class B extends A { public $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_c() {
    check(r##"class A { public $v; } class B extends A { public int $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be omitted to match the parent definition in class A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_d() {
    check(r##"class A { public mixed $v; } class B extends A { public $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be mixed (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_e() {
    check(r##"class A { public ?int $v; } class B extends A { public int|null $v; } class C extends A { public null|int $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_ty_f() {
    check(r##"class A { public ?int $v; } class B extends A { public int $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be ?int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_g() {
    check(r##"class X {} class A { public self $v; } class B extends A { public A $v; } class C extends A { public self $v; } echo "x";"##, r##"Fatal error: Type of C::$v must be A (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_h() {
    check(r##"class A { public iterable $v; } class B extends A { public array|Traversable $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_ty_i() {
    check(r##"class A { public int|string $v; } class B extends A { public string|int $v; } class C extends A { public int|float $v; } echo "x";"##, r##"Fatal error: Type of C::$v must be string|int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_j() {
    check(r##"class A { public static int $v; } class B extends A { public static string $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_k() {
    check(r##"class A { private int $v; } class B extends A { public string $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_ty_m() {
    check(r##"class A { public Unknown1 $v; } class B extends A { public Unknown1 $v; } class C extends A { public unknown1 $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_p_ty_n() {
    check(r##"interface I {} interface J {} class A { public I&J $v; } class B extends A { public J&I $v; } class C extends A { public I $v; } echo "x";"##, r##"Fatal error: Type of C::$v must be I&J (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_o() {
    check(r##"class A { public int $v = 1; } class M extends A {} class B extends M { public float $v = 1.0; } echo "x";"##, r##"Fatal error: Type of B::$v must be int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_p() {
    check(r##"class A { public function __construct(public int $v) {} } class B extends A { public function __construct(public string $v) {} } echo "x";"##, r##"Fatal error: Type of B::$v must be int (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_q() {
    check(r##"class A { public bool $v; } class B extends A { public false|true $v; } echo "x";"##, r##"Fatal error: Type contains both true and false, bool must be used instead in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_ty_r() {
    check(r##"class P {} class A extends P { public parent $v; } class B extends A { public P $v; } class C extends A { public parent $v; } echo "x";"##, r##"Fatal error: Type of C::$v must be P (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_set_a() {
    check(r##"class A { public $v; } class B extends A { public private(set) $v; } echo "x";"##, r##"Fatal error: Property with asymmetric visibility B::$v must have type in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_set_b() {
    check(r##"class A { public protected(set) int $v; } class B extends A { public private(set) int $v; } echo "x";"##, r##"Fatal error: Set access level of B::$v must be protected(set) (as in class A) or weaker in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_p_set_ok() {
    check(r##"class A { public private(set) int $v; } class B extends A { public protected(set) int $v; } class C extends A { public int $v; } echo "x";"##, r##"Fatal error: Cannot override final property A::$v in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_set_a() {
    check(r##"class A { public int $v; } class B extends A { public private(set) int $v; } echo "x";"##, r##"Fatal error: Set access level of B::$v must be omitted (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_set_b() {
    check(r##"class A { protected int $v; } class B extends A { protected private(set) int $v; } echo "x";"##, r##"Fatal error: Set access level of B::$v must be omitted (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_set_c() {
    check(r##"class A { public readonly int $v; } class B extends A { public private(set) readonly int $v; } echo "x";"##, r##"Fatal error: Set access level of B::$v must be protected(set) (as in class A) or weaker in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_set_d() {
    check(r##"class A { public int $v; } class B extends A { public protected(set) int $v; } echo "x";"##, r##"Fatal error: Set access level of B::$v must be omitted (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_set_e() {
    check(r##"class A { public protected(set) int $v; } class B extends A { public public(set) int $v; } class C extends A { protected int $v; } echo "x";"##, r##"Fatal error: Access level to C::$v must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_ro_cls() {
    check(r##"readonly class A { public int $v; } readonly class B extends A { public int $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_ro_abs() {
    check(r##"abstract class A { abstract public int $v { get; } } class B extends A { public readonly int $v; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_ty_hook() {
    check(r##"class A { public $v; } class B extends A { public int $v { get => 1; } } echo "x";"##, r##"Fatal error: Type of B::$v must be omitted to match the parent definition in class A in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_ty_tr() {
    check(r##"trait T { public self $v; } class A { use T; } class B extends A { public A $v; } class C extends A { use T; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn prop_ty_dnf() {
    check(r##"interface I {} interface J {} class A { public (I&J)|null $v; } class B extends A { public null|(J&I) $v; } class C extends A { public I|null $v; } echo "x";"##, r##"Fatal error: Type of C::$v must be (I&J)|null (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn prop_ty_sub() {
    check(r##"class P {} class Q extends P {} class A { public P $v; } class B extends A { public Q $v; } echo "x";"##, r##"Fatal error: Type of B::$v must be P (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
