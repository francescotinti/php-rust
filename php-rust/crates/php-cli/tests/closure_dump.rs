//! S-195, cures 77 and 78 — a dumped closure shows its captured variables (`static`) and its bound object (`this`);
//! `var_export` writes a closure or a generator as an object with no properties.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c77_closure_dump_0() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = A::smk(); var_export($c); echo "\n"; unset($c); $c = function () { static $a = 1, $b; }; var_export($c); echo "\n"; unset($c); $c = static function () {}; var_dump($c); echo "\n"; unset($c); $c = static function () {}; print_r($c); echo "\n"; unset($c); $c = static function () {}; var_export($c); echo "\n"; unset($c); $c = (new A)->fcc(); var_dump($c); echo "\n"; unset($c);"##, r##"\Closure::__set_state(array(
))
\Closure::__set_state(array(
))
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
)

\Closure::__set_state(array(
))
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
}"##, 0);
}

#[test]
fn c77_closure_dump_1() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = (new A)->fcc(); print_r($c); echo "\n"; unset($c); $c = (new A)->fcc(); var_export($c); echo "\n"; unset($c); $c = (new A)->sfcc(); var_dump($c); echo "\n"; unset($c); $c = (new A)->sfcc(); print_r($c); echo "\n"; unset($c); $c = (new A)->sfcc(); var_export($c); echo "\n"; unset($c); $c = A::sm(...); var_dump($c); echo "\n"; unset($c);"##, r##"Closure Object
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

\Closure::__set_state(array(
))
object(Closure)#2 (1) {
  ["function"]=>
  string(5) "A::sm"
}

Closure Object
(
    [function] => A::sm
)

\Closure::__set_state(array(
))
object(Closure)#2 (1) {
  ["function"]=>
  string(5) "A::sm"
}"##, 0);
}

#[test]
fn c77_closure_dump_2() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = A::sm(...); print_r($c); echo "\n"; unset($c); $c = A::sm(...); var_export($c); echo "\n"; unset($c); $c = uf(...); var_export($c); echo "\n"; unset($c); $c = Closure::fromCallable([new A, "m"]); var_dump($c); echo "\n"; unset($c); $c = Closure::fromCallable([new A, "m"]); print_r($c); echo "\n"; unset($c); $c = Closure::fromCallable([new A, "m"]); var_export($c); echo "\n"; unset($c);"##, r##"Closure Object
(
    [function] => A::sm
)

\Closure::__set_state(array(
))
\Closure::__set_state(array(
))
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

\Closure::__set_state(array(
))"##, 0);
}

#[test]
fn c77_closure_dump_3() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = Closure::fromCallable("A::sm"); var_dump($c); echo "\n"; unset($c); $c = Closure::fromCallable("A::sm"); print_r($c); echo "\n"; unset($c); $c = Closure::fromCallable("A::sm"); var_export($c); echo "\n"; unset($c); $c = (function () {})->bindTo(new A); var_dump($c); echo "\n"; unset($c); $c = (function () {})->bindTo(new A); print_r($c); echo "\n"; unset($c); $c = (function () {})->bindTo(new A); var_export($c); echo "\n"; unset($c);"##, r##"object(Closure)#1 (1) {
  ["function"]=>
  string(5) "A::sm"
}

Closure Object
(
    [function] => A::sm
)

\Closure::__set_state(array(
))
object(Closure)#3 (4) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["this"]=>
  object(A)#2 (1) {
    ["p"]=>
    int(1)
  }
}

Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
    [this] => A Object
        (
            [p] => 1
        )

)

\Closure::__set_state(array(
))"##, 0);
}

#[test]
fn c77_closure_dump_4() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = (function () use (&$g) {}); var_dump($c); echo "\n"; unset($c); $c = (function () use (&$g) {}); print_r($c); echo "\n"; unset($c); $c = (function () use (&$g) {}); var_export($c); echo "\n"; unset($c); $c = (function () { $u = 1; $c = function () use ($u) {}; return $c; })(); print_r($c); echo "\n"; unset($c); $c = (function () { $u = 1; $c = function () use ($u) {}; return $c; })(); var_export($c); echo "\n"; unset($c); $c = Closure::bind(function () {}, null, A::class); var_dump($c); echo "\n"; unset($c);"##, r##"object(Closure)#1 (4) {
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
}

Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [g] => 
        )

)

\Closure::__set_state(array(
))
Closure Object
(
    [name] => {closure:{closure:Command line code:1}:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [u] => 1
        )

)

\Closure::__set_state(array(
))
object(Closure)#2 (3) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
}"##, 0);
}

#[test]
fn c77_closure_dump_5() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = Closure::bind(function () {}, null, A::class); print_r($c); echo "\n"; unset($c); $c = Closure::bind(function () {}, null, A::class); var_export($c); echo "\n"; unset($c); $c = (new A)->mk()->bindTo(null); var_export($c); echo "\n"; unset($c); $c = strlen(...); var_dump($c); echo "\n"; unset($c); $c = strlen(...); print_r($c); echo "\n"; unset($c); $c = strlen(...); var_export($c); echo "\n"; unset($c);"##, r##"Closure Object
(
    [name] => {closure:Command line code:1}
    [file] => Command line code
    [line] => 1
)

\Closure::__set_state(array(
))
\Closure::__set_state(array(
))
object(Closure)#3 (2) {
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

\Closure::__set_state(array(
))"##, 0);
}

#[test]
fn c77_closure_dump_6() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = (function ($v) { static $k = []; $k[] = $v; return (new ReflectionFunction(__FUNCTION__ ?: "uf")) ? 1 : 0; }); var_export($c); echo "\n"; unset($c); $c = fn() => 1; var_dump($c); echo "\n"; unset($c); $c = fn() => 1; print_r($c); echo "\n"; unset($c); $c = fn() => 1; var_export($c); echo "\n"; unset($c); $c = [function () {}, [strlen(...)]]; var_dump($c); echo "\n"; unset($c); $c = [function () {}, [strlen(...)]]; print_r($c); echo "\n"; unset($c);"##, r##"\Closure::__set_state(array(
))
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
)

\Closure::__set_state(array(
))
array(2) {
  [0]=>
  object(Closure)#1 (3) {
    ["name"]=>
    string(29) "{closure:Command line code:1}"
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(1)
  }
  [1]=>
  array(1) {
    [0]=>
    object(Closure)#2 (2) {
      ["function"]=>
      string(6) "strlen"
      ["parameter"]=>
      array(1) {
        ["$string"]=>
        string(10) "<required>"
      }
    }
  }
}

Array
(
    [0] => Closure Object
        (
            [name] => {closure:Command line code:1}
            [file] => Command line code
            [line] => 1
        )

    [1] => Array
        (
            [0] => Closure Object
                (
                    [function] => strlen
                    [parameter] => Array
                        (
                            [$string] => <required>
                        )

                )

        )

)"##, 0);
}

#[test]
fn c77_closure_dump_7() {
    check(r##"class A { public $p = 1; function mk() { $x = 5; $y = [1]; return function ($a, &$b = null) use ($x, &$y) { static $s = 3; }; } function mk2() { return fn($q) => $q; } static function smk() { return function () {}; } function m($a) {} static function sm() {} function fcc() { return $this->m(...); } function sfcc() { return static::sm(...); } } function uf($z) { static $n = 0; } $c = [function () {}, [strlen(...)]]; var_export($c); echo "\n"; unset($c); $c = (object) ["c" => fn() => 1]; var_dump($c); echo "\n"; unset($c); $c = (object) ["c" => fn() => 1]; print_r($c); echo "\n"; unset($c); $c = (object) ["c" => fn() => 1]; var_export($c); echo "\n"; unset($c); $c = (function () { $o = new A; $o->p = function () use ($o) {}; return $o; })(); var_export($c); echo "\n"; unset($c); $c = (function () { $x = 1; $y = "s"; $z = [1, 2]; $n = null; return function () use ($x, $y, &$z, $n) {}; })(); print_r($c); echo "\n"; unset($c);"##, r##"array (
  0 => 
  \Closure::__set_state(array(
  )),
  1 => 
  array (
    0 => 
    \Closure::__set_state(array(
    )),
  ),
)
object(stdClass)#1 (1) {
  ["c"]=>
  object(Closure)#2 (3) {
    ["name"]=>
    string(29) "{closure:Command line code:1}"
    ["file"]=>
    string(17) "Command line code"
    ["line"]=>
    int(1)
  }
}

stdClass Object
(
    [c] => Closure Object
        (
            [name] => {closure:Command line code:1}
            [file] => Command line code
            [line] => 1
        )

)

(object) array(
   'c' => 
  \Closure::__set_state(array(
  )),
)
\A::__set_state(array(
   'p' => 
  \Closure::__set_state(array(
  )),
))
Closure Object
(
    [name] => {closure:{closure:Command line code:1}:1}
    [file] => Command line code
    [line] => 1
    [static] => Array
        (
            [x] => 1
            [y] => s
            [z] => Array
                (
                    [0] => 1
                    [1] => 2
                )

            [n] => 
        )

)"##, 0);
}

#[test]
fn c77_closure_dump_8() {
    check(r##"var_export((function () { yield 1; })());"##, r##"\Generator::__set_state(array(
))"##, 0);
}

#[test]
fn c77_closure_dump_9() {
    check(r##"var_export([1, fn() => 1, ["g" => (function () { yield; })()]]);"##, r##"array (
  0 => 1,
  1 => 
  \Closure::__set_state(array(
  )),
  2 => 
  array (
    'g' => 
    \Generator::__set_state(array(
    )),
  ),
)"##, 0);
}

#[test]
fn c77_closure_dump_10() {
    check(r##"class Q { public $c; } $q = new Q; $q->c = function () {}; var_export($q); echo var_export(strlen(...), true);"##, r##"\Q::__set_state(array(
   'c' => 
  \Closure::__set_state(array(
  )),
))\Closure::__set_state(array(
))"##, 0);
}
