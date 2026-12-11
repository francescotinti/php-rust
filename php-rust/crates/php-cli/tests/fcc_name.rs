//! S-195 p.97 — a closure from a function name: refused where it is made when no such function exists, and an
//! unqualified `f(...)` in a namespace is decided at run time (the namespaced function, else the global one).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p97_fcc_name_0() {
    check(r##"try { $c = strlen(...); echo $c('ab'); $n = 'nofunc'; $d = $n(...); echo 'made'; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }"##, r##"2Error: Call to undefined function nofunc()"##, 0);
}

#[test]
fn p97_fcc_name_1() {
    check(r##"try { $d = nofunc(...); echo 'made'; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }"##, r##"Error: Call to undefined function nofunc()"##, 0);
}

#[test]
fn p97_fcc_name_2() {
    check(r##"try { $d = 'nofunc'(...); echo 'made'; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }"##, r##"Error: Call to undefined function nofunc()"##, 0);
}

#[test]
fn p97_fcc_name_3() {
    check(r##"try { $d = Closure::fromCallable('nofunc'); echo 'made'; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }"##, r##"TypeError: Failed to create closure from callable: function "nofunc" not found or invalid function name"##, 0);
}

#[test]
fn p97_fcc_name_4() {
    check(r##"namespace N; $c = strlen(...); echo $c("ab"); function f(){return 7;} $d = f(...); echo $d(); try { $e = nope(...); echo "made"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }"##, r##"27Error: Call to undefined function N\nope()"##, 0);
}

#[test]
fn p97_fcc_name_5() {
    check(r##"namespace N; try { $n = "strlen"; $e = $n(...); echo $e("abc"); $n = "N\\nope"; $e = $n(...); echo "made"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }"##, r##"3Error: Call to undefined function N\nope()"##, 0);
}

#[test]
fn p97_fcc_name_6() {
    check(r##"try { $e = \Closure::fromCallable("\\strlen"); echo $e("abc"); $e = \Closure::fromCallable("\\nope"); } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }"##, r##"3TypeError: Failed to create closure from callable: function "\nope" not found or invalid function name"##, 0);
}

#[test]
fn p97_fcc_name_7() {
    check(r##"try { $n = "\\nope"; $e = $n(...); } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); } try { $e = \Closure::fromCallable("array_map"); echo count($e(null, [1])); $e = \Closure::fromCallable("preg_match"); echo "ok"; $e = \Closure::fromCallable("usort"); echo "ok"; $e = sscanf(...); echo "ok"; $e = array_multisort(...); echo "ok"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }"##, r##"Error: Call to undefined function \nope()1okokokok"##, 0);
}

#[test]
fn p97_fcc_name_8() {
    check(r##"namespace N; try { $n = "N\\strlen"; $e = $n(...); echo "made"; } catch (\Throwable $t) { echo get_class($t), ": ", $t->getMessage(); }"##, r##"Error: Call to undefined function N\strlen()"##, 0);
}

#[test]
fn p97_fcc_name_9() {
    check(r##"try { $d = Closure::fromCallable(""); echo "made"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"TypeError: Failed to create closure from callable: function "" not found or invalid function name"##, 0);
}

#[test]
fn p97_fcc_name_10() {
    check(r##"if (true) { function late() { return 3; } } $c = late(...); echo $c(); $s = "LATE"; $d = $s(...); echo $d();"##, r##"33"##, 0);
}

#[test]
fn p97_fcc_name_11() {
    check(r##"try { $c = later(...); echo "made"; } catch (Error $e) { echo $e->getMessage(); } if (true) { function later() {} }"##, r##"Call to undefined function later()"##, 0);
}

#[test]
fn p97_fcc_name_12() {
    check(r##"function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}} t(28, fn()=>Closure::fromCallable("nofunc")); t(29, fn()=>"nofunc"(...)); t(30, fn()=>is_callable("nofunc"));"##, r##"#28 TypeError: Failed to create closure from callable: function "nofunc" not found or invalid function name
#29 Error: Call to undefined function nofunc()
#30 false"##, 0);
}

#[test]
fn p97_fcc_name_13() {
    check(r##"namespace A\B; function g() { return 1; } $c = g(...); echo $c(), (\A\B\g(...))(), (namespace\g(...))(); try { $x = \A\nog(...); } catch (\Error $e) { echo $e->getMessage(); }"##, r##"111Call to undefined function A\nog()"##, 0);
}

#[test]
fn p97_fcc_name_14() {
    check(r##"namespace N; function f() { try { $x = nope2(...); } catch (\Error $e) { echo $e->getMessage(); } } f(); use function strtoupper as up; echo (up(...))("a"), (\strtolower(...))("B");"##, r##"Call to undefined function N\nope2()Ab"##, 0);
}

#[test]
fn p97_fcc_name_15() {
    check(r##"namespace N; $c = late(...); echo "made"; function late() { return 5; } echo $c();"##, r##"made5"##, 0);
}

#[test]
fn p97_fcc_name_16() {
    check(r##"namespace N { function strlen($s) { return "mine"; } echo (strlen(...))("x"), (\strlen(...))("xy"); } namespace M { echo (strlen(...))("xyz"); }"##, r##"mine23"##, 0);
}

/// The namespaced function lives in a file included after the closure's function was compiled.
#[test]
fn p97_fcc_name_included() {
    let dir = std::env::temp_dir().join(format!("phpr-p97-{}", std::process::id()));
    std::fs::create_dir_all(&dir).unwrap();
    std::fs::write(dir.join("lib.php"), "<?php namespace N; function helper() { return \"ns-helper\"; }\n").unwrap();
    std::fs::write(dir.join("main.php"), "<?php namespace N; function go() { $c = helper(...); return $c(); } require __DIR__ . \"/lib.php\"; echo go();\n").unwrap();
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg(dir.join("main.php")).output().expect("run phpr");
    let _ = std::fs::remove_dir_all(&dir);
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), "ns-helper");
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_0() {
    check(r##"var_dump(function_exists("exit"), function_exists("die"), is_callable("exit"), is_callable("die"));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)"##, 0);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_1() {
    check(r##"$e = exit(...); echo "a"; $e(3);"##, r##"a"##, 3);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_2() {
    check(r##"$e = die(...); echo "a"; $e("bye");"##, r##"abye"##, 0);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_3() {
    check(r##"$n = "exit"; $e = $n(...); echo "a"; $e(4);"##, r##"a"##, 4);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_4() {
    check(r##"$e = Closure::fromCallable("die"); echo "a"; $e(5);"##, r##"a"##, 5);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_5() {
    check(r##"echo implode(",", array_map("exit", [7]));"##, r##""##, 7);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_6() {
    check(r##"namespace N; $e = exit(...); echo "a"; $e(6);"##, r##"a"##, 6);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_7() {
    check(r##"function f() { try { call_user_func("exit", "x"); } finally { echo "fin"; } } register_shutdown_function(function () { echo "sd"; }); f();"##, r##"xsd"##, 0);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_8() {
    check(r##"$n = "die"; $n();"##, r##""##, 0);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_9() {
    check(r##"try { $e = exit(...); $e(new stdClass); } catch (TypeError $t) { echo $t->getMessage(); }"##, r##"exit(): Argument #1 ($status) must be of type string|int, stdClass given"##, 0);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_10() {
    check(r##"echo "a"; exit(2);"##, r##"a"##, 2);
}

/// S-195 p.98: `exit` / `die` are functions (PHP 8.4).
#[test]
fn p98_exit_function_11() {
    check(r##"echo in_array("exit", get_defined_functions()["internal"]) ? "y" : "n";"##, r##"y"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_0() {
    check(r##"$it = new ArrayIterator([1,2,3]); var_dump(iterator_apply($it, function () use ($it) { echo $it->current(); return true; }), iterator_apply($it, fn() => false), iterator_apply($it, fn($a, $b) => print("$a$b") && true, [7, 8]));"##, r##"123111int(3)
int(1)
int(3)"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_1() {
    check(r##"function g() { yield 1; yield 2; } var_dump(iterator_apply(g(), fn() => true)); try { iterator_apply(new ArrayIterator([1]), fn() => true, [1], 2); } catch (Error $e) { echo get_class($e), $e->getMessage(); } try { iterator_apply([1], fn() => true); } catch (Error $e) { echo get_class($e), $e->getMessage(); }"##, r##"int(2)
ArgumentCountErroriterator_apply() expects at most 3 arguments, 4 givenTypeErroriterator_apply(): Argument #1 ($iterator) must be of type Traversable, array given"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_2() {
    check(r##"class A implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([1, 2]); } } var_dump(iterator_apply(new A, fn() => 1), iterator_apply(new A, fn() => true), function_exists("iterator_apply"));"##, r##"int(2)
int(2)
bool(true)"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_3() {
    check(r##"class I implements Iterator { public $i = 0; function current(): mixed { echo "c"; return $this->i; } function key(): mixed { echo "k"; return $this->i; } function next(): void { echo "n"; $this->i++; } function rewind(): void { echo "r"; $this->i = 0; } function valid(): bool { echo "v"; return $this->i < 2; } } var_dump(iterator_apply(new I, fn() => true)); try { iterator_apply(new I, function () { throw new Exception("x"); }); } catch (Exception $e) { echo $e->getTraceAsString(); }"##, r##"rvnvnvint(2)
rv#0 [internal function]: {closure:Command line code:1}()
#1 Command line code(1): iterator_apply(Object(I), Object(Closure))
#2 {main}"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_4() {
    check(r##"$x = iterator_apply(...); echo get_class($x), $x(new ArrayIterator([1, 2]), fn() => true);"##, r##"Closure2"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_5() {
    check(r##"echo iterator_apply(callback: fn() => true, iterator: new ArrayIterator([1]));"##, r##"1"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_6() {
    check(r##"try { iterator_apply(); } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); }"##, r##"ArgumentCountError: iterator_apply() expects at least 2 arguments, 0 given"##, 0);
}

/// S-195 p.99: `iterator_apply()` exists.
#[test]
fn p99_iterator_apply_7() {
    check(r##"echo iterator_apply(new ArrayIterator([]), fn() => true), iterator_apply(new ArrayIterator([1, 2, 3]), fn() => null), iterator_apply(new EmptyIterator, "strlen");"##, r##"010"##, 0);
}
