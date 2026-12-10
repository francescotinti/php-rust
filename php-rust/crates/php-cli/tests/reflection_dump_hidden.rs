//! S-195 p.87 — a dump of a Reflection object shows what Zend shows (`name`, `class`), not the properties the
//! prelude keeps its state in.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn p87_reflection_dump_0() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionClass("K"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionClass)#1 (1) {
  ["name"]=>
  string(1) "K"
}
ReflectionClass Object
(
    [name] => K
)

\ReflectionClass::__set_state(array(
   'name' => 'K',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_1() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionObject(new K); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionObject)#1 (1) {
  ["name"]=>
  string(1) "K"
}
ReflectionObject Object
(
    [name] => K
)

\ReflectionObject::__set_state(array(
   'name' => 'K',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_2() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionMethod("K", "m"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionMethod)#1 (2) {
  ["name"]=>
  string(1) "m"
  ["class"]=>
  string(1) "K"
}
ReflectionMethod Object
(
    [name] => m
    [class] => K
)

\ReflectionMethod::__set_state(array(
   'name' => 'm',
   'class' => 'K',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_3() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionProperty("K", "p"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionProperty)#1 (2) {
  ["name"]=>
  string(1) "p"
  ["class"]=>
  string(1) "K"
}
ReflectionProperty Object
(
    [name] => p
    [class] => K
)

\ReflectionProperty::__set_state(array(
   'name' => 'p',
   'class' => 'K',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_4() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionClassConstant("K", "C"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionClassConstant)#1 (2) {
  ["name"]=>
  string(1) "C"
  ["class"]=>
  string(1) "K"
}
ReflectionClassConstant Object
(
    [name] => C
    [class] => K
)

\ReflectionClassConstant::__set_state(array(
   'name' => 'C',
   'class' => 'K',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_5() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionFunction("uf"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionFunction)#1 (1) {
  ["name"]=>
  string(2) "uf"
}
ReflectionFunction Object
(
    [name] => uf
)

\ReflectionFunction::__set_state(array(
   'name' => 'uf',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_6() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionFunction("strlen"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionFunction)#1 (1) {
  ["name"]=>
  string(6) "strlen"
}
ReflectionFunction Object
(
    [name] => strlen
)

\ReflectionFunction::__set_state(array(
   'name' => 'strlen',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_7() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = (new ReflectionMethod("K", "m"))->getParameters()[0]; var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionParameter)#2 (1) {
  ["name"]=>
  string(1) "a"
}
ReflectionParameter Object
(
    [name] => a
)

\ReflectionParameter::__set_state(array(
   'name' => 'a',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_8() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = (new ReflectionMethod("K", "m"))->getReturnType(); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionNamedType)#2 (0) {
}
ReflectionNamedType Object
(
)

\ReflectionNamedType::__set_state(array(
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_9() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionEnum("E"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionEnum)#1 (1) {
  ["name"]=>
  string(1) "E"
}
ReflectionEnum Object
(
    [name] => E
)

\ReflectionEnum::__set_state(array(
   'name' => 'E',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_10() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionGenerator(gen()); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionGenerator)#1 (0) {
}
ReflectionGenerator Object
(
)

\ReflectionGenerator::__set_state(array(
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_11() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionExtension("standard"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionExtension)#1 (1) {
  ["name"]=>
  string(8) "standard"
}
ReflectionExtension Object
(
    [name] => standard
)

\ReflectionExtension::__set_state(array(
   'name' => 'standard',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_12() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionConstant("PHP_VERSION"); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionConstant)#1 (1) {
  ["name"]=>
  string(11) "PHP_VERSION"
}
ReflectionConstant Object
(
    [name] => PHP_VERSION
)

\ReflectionConstant::__set_state(array(
   'name' => 'PHP_VERSION',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_reflection_dump_13() {
    let script = r##"class K { const C = 1; public int $p = 1; function m(int $a, ...$r): ?K { return null; } } enum E: string { case A = "a"; } function gen() { yield 1; } function uf(int|string $u, K&Countable $i) {} $x = new ReflectionFunction(function() {}); var_dump($x); print_r($x); echo "\n"; var_export($x); echo "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"object(ReflectionFunction)#1 (1) {
  ["name"]=>
  string(29) "{closure:Command line code:1}"
}
ReflectionFunction Object
(
    [name] => {closure:Command line code:1}
)

\ReflectionFunction::__set_state(array(
   'name' => '{closure:Command line code:1}',
))"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p87_trampoline_dump() {
    let script = r##"class T { public static function __callStatic($n, $a) {} } $r = new ReflectionFunction(T::fail(...)); var_dump($r->getParameters()); $t = $r->getParameters()[0]->getType(); var_dump($t); var_dump($t->getName());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"array(1) {
  [0]=>
  object(ReflectionParameter)#3 (1) {
    ["name"]=>
    string(9) "arguments"
  }
}
object(ReflectionNamedType)#4 (0) {
}
string(5) "mixed""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
