//! S-195, lot 16: a clone keeps the unset state of a typed property
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ctu_a() {
    check(r##"class Test { public int $foo; public $u; public readonly int $r; function __construct(){ $this->r = 1; } public function __set($n,$v){ echo "__set $n "; } public function __get($n){ echo "__get $n "; return 1; } } $t = new Test; unset($t->foo); unset($t->u); $c = clone $t; $c->foo = 42; $c->u = 1; $c->foo; $c->u; var_dump($c); $t2 = new Test; $c2 = clone $t2; try { $c2->foo; } catch (Error $e) { echo $e->getMessage(), " "; } $c2->foo = 5; var_dump($c2); try { $c2->r = 9; } catch (Error $e) { echo $e->getMessage(), " "; }"##, r##"__set foo __set u __get foo __get u object(Test)#2 (1) {
  ["foo"]=>
  uninitialized(int)
  ["r"]=>
  int(1)
}
Typed property Test::$foo must not be accessed before initialization object(Test)#4 (3) {
  ["foo"]=>
  int(5)
  ["u"]=>
  NULL
  ["r"]=>
  int(1)
}
Cannot modify readonly property Test::$r"##, 0);
}
