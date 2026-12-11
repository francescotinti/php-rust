//! S-195, cure 79 — the `static` variables of the body of a closure (or of the function a closure names) show in its
//! dump after the captured ones, with their current value.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c79_closure_body_statics_0() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = (new A)->mk(); var_dump($c); echo "\n"; unset($c); $c = (new A)->mk(); print_r($c); echo "\n"; unset($c); $c = function () { static $a = 1, $b; }; var_dump($c); echo "\n"; unset($c); $c = function () { static $a = 1, $b; }; print_r($c); echo "\n"; unset($c); $c = uf(...); var_dump($c); echo "\n"; unset($c);"##, r##"object(Closure)#2 (6) {
  ["name"]=>
  string(19) "{closure:A::mk():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(3) {
    ["x"]=>
    int(5)
    ["y"]=>
    array(1) {
      [0]=>
      int(1)
    }
    ["s"]=>
    int(3)
  }
  ["this"]=>
  object(A)#1 (1) {
    ["p"]=>
    int(1)
  }
  ["parameter"]=>
  array(2) {
    ["$a"]=>
    string(10) "<required>"
    ["&$b"]=>
    string(10) "<optional>"
  }
}

Closure Object
(
    [name] => {closure:A::mk():1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [x] => 5
            [y] => Array
                (
                    [0] => 1
                )

            [s] => 3
        )

    [this] => A Object
        (
            [p] => 1
        )

    [parameter] => Array
        (
            [$a] => <required>
            [&$b] => <optional>
        )

)

object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(2) {
    ["a"]=>
    int(1)
    ["b"]=>
    NULL
  }
}

Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [a] => 1
            [b] => 
        )

)

object(Closure)#1 (3) {
  ["function"]=>
  string(2) "uf"
  ["static"]=>
  array(1) {
    ["n"]=>
    int(0)
  }
  ["parameter"]=>
  array(1) {
    ["$z"]=>
    string(10) "<required>"
  }
}"##, 0);
}

#[test]
fn c79_closure_body_statics_1() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = uf(...); print_r($c); echo "\n"; unset($c); $c = (new A)->mk()->bindTo(null); var_dump($c); echo "\n"; unset($c); $c = (new A)->mk()->bindTo(null); print_r($c); echo "\n"; unset($c); $c = (function () { $f = function ($v) { static $k = []; $k[] = $v; return count($k); }; $f(1); $f(2); return $f; })(); print_r($c); echo "\n"; unset($c); $c = (function () { uf(1); return Closure::fromCallable("uf"); })(); print_r($c); echo "\n"; unset($c);"##, r##"Closure Object
(
    [function] => uf
    [static] => Array
        (
            [n] => 0
        )

    [parameter] => Array
        (
            [$z] => <required>
        )

)

object(Closure)#3 (5) {
  ["name"]=>
  string(19) "{closure:A::mk():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(3) {
    ["x"]=>
    int(5)
    ["y"]=>
    array(1) {
      [0]=>
      int(1)
    }
    ["s"]=>
    int(3)
  }
  ["parameter"]=>
  array(2) {
    ["$a"]=>
    string(10) "<required>"
    ["&$b"]=>
    string(10) "<optional>"
  }
}

Closure Object
(
    [name] => {closure:A::mk():1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [x] => 5
            [y] => Array
                (
                    [0] => 1
                )

            [s] => 3
        )

    [parameter] => Array
        (
            [$a] => <required>
            [&$b] => <optional>
        )

)

Closure Object
(
    [name] => {closure:{closure:Command line code:1}:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [k] => Array
                (
                    [0] => 1
                    [1] => 2
                )

        )

    [parameter] => Array
        (
            [$v] => <required>
        )

)

Closure Object
(
    [function] => uf
    [static] => Array
        (
            [n] => 0
        )

    [parameter] => Array
        (
            [$z] => <required>
        )

)"##, 0);
}

#[test]
fn c79_closure_body_statics_2() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = strlen(...); var_dump($c); echo "\n"; unset($c); $c = strlen(...); print_r($c); echo "\n"; unset($c); $c = (new A)->fcc(); var_dump($c); echo "\n"; unset($c); $c = (new A)->fcc(); print_r($c); echo "\n"; unset($c); $c = (new A)->mk(); var_dump($c); echo "\n"; unset($c);"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(6) "strlen"
  ["parameter"]=>
  array(1) {
    ["$string"]=>
    string(10) "<required>"
  }
}

Closure Object
(
    [function] => strlen
    [parameter] => Array
        (
            [$string] => <required>
        )

)

object(Closure)#2 (3) {
  ["function"]=>
  string(4) "A::m"
  ["this"]=>
  object(A)#1 (1) {
    ["p"]=>
    int(1)
  }
  ["parameter"]=>
  array(1) {
    ["$a"]=>
    string(10) "<required>"
  }
}

Closure Object
(
    [function] => A::m
    [this] => A Object
        (
            [p] => 1
        )

    [parameter] => Array
        (
            [$a] => <required>
        )

)

object(Closure)#2 (6) {
  ["name"]=>
  string(19) "{closure:A::mk():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(3) {
    ["x"]=>
    int(5)
    ["y"]=>
    array(1) {
      [0]=>
      int(1)
    }
    ["s"]=>
    int(3)
  }
  ["this"]=>
  object(A)#1 (1) {
    ["p"]=>
    int(1)
  }
  ["parameter"]=>
  array(2) {
    ["$a"]=>
    string(10) "<required>"
    ["&$b"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c79_closure_body_statics_3() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = strlen(...); print_r($c); echo "\n"; unset($c); $c = fn() => 1; var_dump($c); echo "\n"; unset($c); $c = fn() => 1; print_r($c); echo "\n"; unset($c);"##, r##"Closure Object
(
    [function] => strlen
    [parameter] => Array
        (
            [$string] => <required>
        )

)

object(Closure)#1 (3) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
}

Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
)"##, 0);
}

#[test]
fn c79_closure_body_statics_4() {
    check(r##"$c = (function () use (&$g) {}); var_dump($c);"##, r##"object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(1) {
    ["g"]=>
    &NULL
  }
}"##, 0);
}

#[test]
fn c79_closure_body_statics_5() {
    check(r##"$g = 5; $c = (function () use (&$g) {}); var_dump($c);"##, r##"object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(1) {
    ["g"]=>
    &int(5)
  }
}"##, 0);
}

#[test]
fn c79_closure_body_statics_6() {
    check(r##"$y = [1]; $c = function () use (&$y) {}; var_dump($c);"##, r##"object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(1) {
    ["y"]=>
    &array(1) {
      [0]=>
      int(1)
    }
  }
}"##, 0);
}

#[test]
fn c79_closure_body_statics_7() {
    check(r##"class A { function mk() { $y = [1]; return function () use (&$y) {}; } } var_dump((new A)->mk());"##, r##"object(Closure)#2 (5) {
  ["name"]=>
  string(19) "{closure:A::mk():1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(1) {
    ["y"]=>
    array(1) {
      [0]=>
      int(1)
    }
  }
  ["this"]=>
  object(A)#1 (0) {
  }
}"##, 0);
}

#[test]
fn c79_closure_body_statics_8() {
    check(r##"$y = [1]; $c = function () use (&$y) {}; $y[] = 2; print_r($c); unset($y); var_dump($c);"##, r##"Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [y] => Array
                (
                    [0] => 1
                    [1] => 2
                )

        )

)
object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["static"]=>
  array(1) {
    ["y"]=>
    array(2) {
      [0]=>
      int(1)
      [1]=>
      int(2)
    }
  }
}"##, 0);
}
