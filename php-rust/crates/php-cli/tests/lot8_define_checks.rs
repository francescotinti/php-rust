//! S-195, lot 8: define() — a name with "::" and a recursive array are refused, references inside an array are dropped.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot8df_df_a() {
    check(r##"$x=7; $y=[&$x]; define("QUX",$y); $y[0]=3; var_dump(QUX); $n=["a"=>["b"=>&$x]]; define("N", $n); $x=9; var_dump(N);"##, r##"array(1) {
  [0]=>
  int(7)
}
array(1) {
  ["a"]=>
  array(1) {
    ["b"]=>
    int(3)
  }
}"##, 0);
}

#[test]
fn lot8df_df_b() {
    check(r##"$r=[]; $r[0]=&$r; try { define("REC",$r); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } $r2=[]; $r2["k"]=["self"=>&$r2]; try { define("REC2",$r2); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } var_dump(defined("REC"), defined("REC2"));"##, r##"define(): Argument #2 ($value) cannot be a recursive array
define(): Argument #2 ($value) cannot be a recursive array
bool(false)
bool(false)"##, 0);
}

#[test]
fn lot8df_df_c() {
    check(r##"foreach (["foo::bar", "::", "a::", ":", "a:b", "ok"] as $n) { try { var_dump(define($n, 1)); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } }"##, r##"define(): Argument #1 ($constant_name) cannot be a class constant
define(): Argument #1 ($constant_name) cannot be a class constant
define(): Argument #1 ($constant_name) cannot be a class constant
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn lot8df_df_d() {
    check(r##"define("A", [1,[2,3],"k"=>["x"=>new stdClass]]); var_dump(A); define("B", 5); var_dump(define("B", 6)); $a=[1,2]; $b=&$a[0]; define("C", $a); $b=9; var_dump(C, $a);"##, r##"array(3) {
  [0]=>
  int(1)
  [1]=>
  array(2) {
    [0]=>
    int(2)
    [1]=>
    int(3)
  }
  ["k"]=>
  array(1) {
    ["x"]=>
    object(stdClass)#1 (0) {
    }
  }
}

Warning: Constant B already defined, this will be an error in PHP 9 in Command line code on line 1
bool(false)
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
array(2) {
  [0]=>
  &int(9)
  [1]=>
  int(2)
}"##, 0);
}
