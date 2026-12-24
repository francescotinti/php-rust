//! S-195, lot 37: #[Deprecated] on a trait, static property read as an instance one, __get held to the type of an unset property, PCRE delimiters, defined() with a leading backslash, method_exists by class name, integer default of a float union parameter, die(...) is exit, error_reporting as a startup INI value
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn trait_dep() {
    check(r##"#[Deprecated] trait T{} #[Deprecated("m","2")] trait V{} #[Deprecated(since:"3")] trait W{} class C{ use T, V; } enum E{ use T; case A; } trait U{ use W; } echo "ok\n"; set_error_handler(function($n,$s){ echo "H $n $s\n"; }); if(true){ class D{ use V; } } class N{ use U; } echo "end\n";"##, r##"Deprecated: Trait T used by C is deprecated in Command line code on line 1

Deprecated: Trait V used by C is deprecated since 2, m in Command line code on line 1

Deprecated: Trait T used by E is deprecated in Command line code on line 1

Deprecated: Trait W used by U is deprecated since 3 in Command line code on line 1
ok
H 16384 Trait V used by D is deprecated since 2, m
end"##, 0);
}

#[test]
fn static_ns() {
    check(r##"class C{ public static $p=1; protected static $q=2; function f(){ return $this->q; } } $o=new C; echo @$o->p; $o->p=5; echo $o->p,"\n"; $o->p+=1; $o->p++; $n="p"; echo $o->$n,"\n"; var_dump(isset($o->p), $o->p ?? 0); $o->f(); class D{ public static $p; function __get($n){ return 1; } } $d=new D; echo $d->p,"\n";"##, r##"Notice: Accessing static property C::$p as non static in Command line code on line 1

Deprecated: Creation of dynamic property C::$p is deprecated in Command line code on line 1

Notice: Accessing static property C::$p as non static in Command line code on line 1
5

Notice: Accessing static property C::$p as non static in Command line code on line 1

Notice: Accessing static property C::$p as non static in Command line code on line 1

Notice: Accessing static property C::$p as non static in Command line code on line 1
7
bool(true)
int(7)

Notice: Accessing static property C::$q as non static in Command line code on line 1

Warning: Undefined property: C::$q in Command line code on line 1
1"##, 0);
}

#[test]
fn get_typed() {
    check(r##"class C{ public int $p=1; public ?string $s="a"; function __get($n){ echo "get $n\n"; return $n==="p" ? "5" : 7; } } $o=new C; unset($o->p,$o->s); var_dump($o->p,$o->s); class D{ public int $p=1; function __get($n){ return "x"; } } $o=new D; unset($o->p); try{ var_dump($o->p);}catch(TypeError $e){ echo $e->getMessage(),"\n"; } class E{ private int $p=1; function __get($n){ return "x"; } } var_dump((new E)->p);"##, r##"get p
get s
int(5)
string(1) "7"
Value of type string returned from D::__get() must be compatible with unset property D::$p of type int
string(1) "x""##, 0);
}

#[test]
fn preg_delim() {
    check(r##"foreach(["abc","/a","","\\a\\","/a/Q","(a","{a{b}","/a/b/","  /a/i","#a#i "] as $p){ var_dump(preg_match($p,"a")); } var_dump(preg_replace("/a","b","a"), preg_split("a","a"), preg_match_all("/a/e","a"), preg_grep("",["a"]), preg_replace_callback("/a/z",fn($m)=>1,"a"));"##, r##"Warning: preg_match(): Delimiter must not be alphanumeric, backslash, or NUL byte in Command line code on line 1
bool(false)

Warning: preg_match(): No ending delimiter '/' found in Command line code on line 1
bool(false)

Warning: preg_match(): Empty regular expression in Command line code on line 1
bool(false)

Warning: preg_match(): Delimiter must not be alphanumeric, backslash, or NUL byte in Command line code on line 1
bool(false)

Warning: preg_match(): Unknown modifier 'Q' in Command line code on line 1
bool(false)

Warning: preg_match(): No ending matching delimiter ')' found in Command line code on line 1
bool(false)

Warning: preg_match(): No ending matching delimiter '}' found in Command line code on line 1
bool(false)

Warning: preg_match(): Unknown modifier 'b' in Command line code on line 1
bool(false)
int(1)
int(1)

Warning: preg_replace(): No ending delimiter '/' found in Command line code on line 1

Warning: preg_split(): Delimiter must not be alphanumeric, backslash, or NUL byte in Command line code on line 1

Warning: preg_match_all(): Unknown modifier 'e' in Command line code on line 1

Warning: preg_grep(): Empty regular expression in Command line code on line 1

Warning: preg_replace_callback(): Unknown modifier 'z' in Command line code on line 1
NULL
bool(false)
bool(false)
bool(false)
NULL"##, 0);
}

#[test]
fn defined_bs() {
    check(r##"namespace N; const X=1; \define("Y",2); var_dump(\defined("\\N\\X"), \defined("\\Y"), \defined("\\PHP_VERSION"), \defined("\\nope"), \defined("\\\\Y"));"##, r##"bool(true)
bool(true)
bool(true)
bool(false)
bool(false)"##, 0);
}

#[test]
fn mexists() {
    check(r##"class P{ private function pp(){} private static function ps(){} protected function pr(){} function pub(){} } class Ch extends P{} var_dump(method_exists("Ch","pp"), method_exists(new Ch,"pp"), method_exists("Ch","pr"), method_exists("Ch","ps"), method_exists("P","pp"), method_exists("Ch","pub"), method_exists("Ch","nope"));"##, r##"bool(false)
bool(true)
bool(true)
bool(false)
bool(true)
bool(true)
bool(false)"##, 0);
}

#[test]
fn float_def() {
    check(r##"function f(int|float $a=1, float|string $b=1, float|bool $e=-2, string|float|array $h=+3, ?float $n=4, float|null|string $z=null){ var_dump($a,$b,$e,$h,$n,$z); } f(); $g=function(float|string $x=7){ return $x; }; var_dump($g(), (new ReflectionFunction("f"))->getParameters()[1]->getDefaultValue());"##, r##"int(1)
float(1)
float(-2)
float(3)
float(4)
NULL
float(7)
float(1)"##, 0);
}

#[test]
fn exit_name() {
    check(r##"var_dump(die(...), exit(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(4) "exit"
  ["parameter"]=>
  array(1) {
    ["$status"]=>
    string(10) "<optional>"
  }
}
object(Closure)#2 (2) {
  ["function"]=>
  string(4) "exit"
  ["parameter"]=>
  array(1) {
    ["$status"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn ini_error_reporting() {
    // The startup value (php -d, a phpt --INI-- section) is the live mask: no Deprecated under 8191.
    let script = r##"echo error_reporting(),"\n"; class C{} $o=new C; $o->x=1; echo $u; echo "end\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().args(["-d", "error_reporting=8191", "-r", script]).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), r##"8191

Warning: Undefined variable $u in Command line code on line 1
end"##.trim());
    assert_eq!(out.status.code(), Some(0));
}
