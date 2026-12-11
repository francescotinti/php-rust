//! S-195, cure 72 — a closure made from the name of an internal function shows its canonical name and the parameters of its
//! stub; a by-reference parameter is rendered `&$x`.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c72_builtin_closure_0() {
    check(r##"var_dump(strlen(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(6) "strlen"
  ["parameter"]=>
  array(1) {
    ["$string"]=>
    string(10) "<required>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_1() {
    check(r##"var_dump(str_replace(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(11) "str_replace"
  ["parameter"]=>
  array(4) {
    ["$search"]=>
    string(10) "<required>"
    ["$replace"]=>
    string(10) "<required>"
    ["$subject"]=>
    string(10) "<required>"
    ["&$count"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_2() {
    check(r##"var_dump(array_map(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(9) "array_map"
  ["parameter"]=>
  array(3) {
    ["$callback"]=>
    string(10) "<required>"
    ["$array"]=>
    string(10) "<required>"
    ["$arrays"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_3() {
    check(r##"var_dump(sort(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(4) "sort"
  ["parameter"]=>
  array(2) {
    ["&$array"]=>
    string(10) "<required>"
    ["$flags"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_4() {
    check(r##"var_dump(Closure::fromCallable("StrRev"));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(6) "strrev"
  ["parameter"]=>
  array(1) {
    ["$string"]=>
    string(10) "<required>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_5() {
    check(r##"var_dump(printf(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(6) "printf"
  ["parameter"]=>
  array(2) {
    ["$format"]=>
    string(10) "<required>"
    ["$values"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_6() {
    check(r##"var_dump(preg_match(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(10) "preg_match"
  ["parameter"]=>
  array(5) {
    ["$pattern"]=>
    string(10) "<required>"
    ["$subject"]=>
    string(10) "<required>"
    ["&$matches"]=>
    string(10) "<optional>"
    ["$flags"]=>
    string(10) "<optional>"
    ["$offset"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_7() {
    check(r##"var_dump(usort(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(5) "usort"
  ["parameter"]=>
  array(2) {
    ["&$array"]=>
    string(10) "<required>"
    ["$callback"]=>
    string(10) "<required>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_8() {
    check(r##"var_dump(max(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(3) "max"
  ["parameter"]=>
  array(2) {
    ["$value"]=>
    string(10) "<required>"
    ["$values"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_9() {
    check(r##"var_dump(time(...));"##, r##"object(Closure)#1 (1) {
  ["function"]=>
  string(4) "time"
}"##, 0);
}

#[test]
fn c72_builtin_closure_10() {
    check(r##"var_dump((array) strlen(...));"##, r##"array(1) {
  [0]=>
  object(Closure)#1 (2) {
    ["function"]=>
    string(6) "strlen"
    ["parameter"]=>
    array(1) {
      ["$string"]=>
      string(10) "<required>"
    }
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_11() {
    check(r##"var_dump(function (&$x, $y = 1, ...$r) {}); function uf(&$a, ...$b) {} var_dump(uf(...));"##, r##"object(Closure)#1 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["parameter"]=>
  array(3) {
    ["&$x"]=>
    string(10) "<required>"
    ["$y"]=>
    string(10) "<optional>"
    ["$r"]=>
    string(10) "<optional>"
  }
}
object(Closure)#1 (2) {
  ["function"]=>
  string(2) "uf"
  ["parameter"]=>
  array(2) {
    ["&$a"]=>
    string(10) "<required>"
    ["$b"]=>
    string(10) "<optional>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_12() {
    check(r##"function Foo($a, &$b = null) {} var_dump(FOO(...), Closure::fromCallable("foo"));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(3) "Foo"
  ["parameter"]=>
  array(2) {
    ["$a"]=>
    string(10) "<required>"
    ["&$b"]=>
    string(10) "<optional>"
  }
}
object(Closure)#2 (2) {
  ["function"]=>
  string(3) "Foo"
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
fn c72_builtin_closure_13() {
    check(r##"var_dump(Closure::fromCallable("STR_REPLACE"), \strlen(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(11) "str_replace"
  ["parameter"]=>
  array(4) {
    ["$search"]=>
    string(10) "<required>"
    ["$replace"]=>
    string(10) "<required>"
    ["$subject"]=>
    string(10) "<required>"
    ["&$count"]=>
    string(10) "<optional>"
  }
}
object(Closure)#2 (2) {
  ["function"]=>
  string(6) "strlen"
  ["parameter"]=>
  array(1) {
    ["$string"]=>
    string(10) "<required>"
  }
}"##, 0);
}

#[test]
fn c72_builtin_closure_14() {
    check(r##"print_r(array_map(...)); print_r(function (&$r, ...$v) {});"##, r##"Closure Object
(
    [function] => array_map
    [parameter] => Array
        (
            [$callback] => <required>
            [$array] => <required>
            [$arrays] => <optional>
        )

)
Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
    [parameter] => Array
        (
            [&$r] => <required>
            [$v] => <optional>
        )

)"##, 0);
}

#[test]
fn c72_builtin_closure_15() {
    check(r##"var_dump(array_multisort(...), compact(...), extract(...), func_get_args(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(15) "array_multisort"
  ["parameter"]=>
  array(2) {
    ["&$array"]=>
    string(10) "<required>"
    ["&$rest"]=>
    string(10) "<optional>"
  }
}
object(Closure)#2 (2) {
  ["function"]=>
  string(7) "compact"
  ["parameter"]=>
  array(2) {
    ["$var_name"]=>
    string(10) "<required>"
    ["$var_names"]=>
    string(10) "<optional>"
  }
}
object(Closure)#3 (2) {
  ["function"]=>
  string(7) "extract"
  ["parameter"]=>
  array(3) {
    ["&$array"]=>
    string(10) "<required>"
    ["$flags"]=>
    string(10) "<optional>"
    ["$prefix"]=>
    string(10) "<optional>"
  }
}
object(Closure)#4 (1) {
  ["function"]=>
  string(13) "func_get_args"
}"##, 0);
}

#[test]
fn c72_builtin_closure_16() {
    check(r##"var_dump(count(...), is_callable(...), iterator_apply(...), define(...));"##, r##"object(Closure)#1 (2) {
  ["function"]=>
  string(5) "count"
  ["parameter"]=>
  array(2) {
    ["$value"]=>
    string(10) "<required>"
    ["$mode"]=>
    string(10) "<optional>"
  }
}
object(Closure)#2 (2) {
  ["function"]=>
  string(11) "is_callable"
  ["parameter"]=>
  array(3) {
    ["$value"]=>
    string(10) "<required>"
    ["$syntax_only"]=>
    string(10) "<optional>"
    ["&$callable_name"]=>
    string(10) "<optional>"
  }
}
object(Closure)#3 (2) {
  ["function"]=>
  string(14) "iterator_apply"
  ["parameter"]=>
  array(3) {
    ["$iterator"]=>
    string(10) "<required>"
    ["$callback"]=>
    string(10) "<required>"
    ["$args"]=>
    string(10) "<optional>"
  }
}
object(Closure)#4 (2) {
  ["function"]=>
  string(6) "define"
  ["parameter"]=>
  array(3) {
    ["$constant_name"]=>
    string(10) "<required>"
    ["$value"]=>
    string(10) "<required>"
    ["$case_insensitive"]=>
    string(10) "<optional>"
  }
}"##, 0);
}
