//! S-195, lot 29: parse errors: Zend's text and line for what the parser refuses, ParseError / CompileError thrown by eval and include, scanner errors (brackets, comments), heredoc indentation, reserved words as names
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a() {
    check(r##"echo ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn b() {
    check(r##"function f( { }"##, r##"Parse error: syntax error, unexpected token "{", expecting variable in Command line code on line 1"##, 255);
}

#[test]
fn c() {
    check(r##"$a = ;
echo 1;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn e() {
    check(r##"if (1) { echo 1;"##, r##"Parse error: Unclosed '{' in Command line code on line 1"##, 255);
}

#[test]
fn g() {
    check(r##"$x = [1, 2;"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn h() {
    check(r##"foo(;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn l() {
    check(r##"namespace;"##, r##"Parse error: syntax error, unexpected token ";", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn m() {
    check(r##"use ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn n() {
    check(r##"echo 1 +;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn o() {
    check(r##"<<<A
 x
 A . ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 3"##, 255);
}

#[test]
fn r() {
    check(r##"class A { public function }"##, r##"Parse error: syntax error, unexpected token "}" in Command line code on line 1"##, 255);
}

#[test]
fn s() {
    check(r##"echo 08;"##, r##"Parse error: Invalid numeric literal in Command line code on line 1"##, 255);
}

#[test]
fn t() {
    check(r##"$a = 1_;"##, r##"Parse error: syntax error, unexpected identifier "_" in Command line code on line 1"##, 255);
}

#[test]
fn v() {
    check(r##"fn($x);"##, r##"Parse error: syntax error, unexpected token ";", expecting "=>" in Command line code on line 1"##, 255);
}

#[test]
fn x() {
    check(r##"echo <<<EOT
abc"##, r##"Parse error: syntax error, unexpected end of file, expecting variable or heredoc end or "${" or "{$" in Command line code on line 2"##, 255);
}

#[test]
fn y() {
    check(r##""unterminated"##, r##"Parse error: syntax error, unexpected end of file, expecting variable or "${" or "{$" in Command line code on line 1"##, 255);
}

#[test]
fn z() {
    check(r##"/* unterminated"##, r##"Parse error: Unterminated comment starting line 1 in Command line code on line 1"##, 255);
}

#[test]
fn e1() {
    check(r##"try { eval("echo 1; \$a = ;"); } catch (ParseError $e) { echo get_class($e), "|", $e->getMessage(), "|", $e->getLine(), "|", basename($e->getFile()); }"##, r##"ParseError|syntax error, unexpected token ";"|1|Command line code(1) : eval()'d code"##, 0);
}

#[test]
fn e2() {
    check(r##"eval("echo 1; \$a = ;");
echo "after";"##, r##"Parse error: syntax error, unexpected token ";" in Command line code(1) : eval()'d code on line 1"##, 255);
}

#[test]
fn e5() {
    check(r##"try { eval("abstract final class A {}"); } catch (Throwable $e) { echo get_class($e), "|", $e->getMessage(); }
echo " after";"##, r##"CompileError|Cannot use the final modifier on an abstract class after"##, 0);
}

#[test]
fn e9() {
    check(r##"try { eval("function f( {"); } catch (Error $e) { echo get_class($e), "|", $e->getMessage(), "|", $e->getLine(); }"##, r##"ParseError|syntax error, unexpected token "{", expecting variable|1"##, 0);
}

#[test]
fn e10() {
    check(r##"var_dump(@eval("1 +"));"##, r##"Parse error: syntax error, unexpected end of file in Command line code(1) : eval()'d code on line 1"##, 255);
}

#[test]
fn e12() {
    check(r##"function g() { eval("\n\n1 2;"); }
try { g(); } catch (ParseError $e) { echo $e->getMessage(), "|", $e->getLine(), "|", $e->getTraceAsString(); }"##, r##"syntax error, unexpected integer "2"|3|#0 Command line code(2): g()
#1 {main}"##, 0);
}

#[test]
fn e13() {
    check(r##"eval("\n\nclass A { public public \$a; }");"##, r##"Fatal error: Multiple access type modifiers are not allowed in Command line code(1) : eval()'d code on line 3"##, 255);
}

#[test]
fn e14() {
    check(r##"set_error_handler(function($n,$s){ echo "H:$s"; });
try { eval("1 2;"); } catch (ParseError $e) { echo "caught"; } finally { echo " fin"; }"##, r##"caught fin"##, 0);
}

#[test]
fn e15() {
    check(r##"register_shutdown_function(function(){ echo "shutdown"; });
echo "x";
eval("foo(;");"##, r##"x
Parse error: syntax error, unexpected token ";" in Command line code(3) : eval()'d code on line 1
shutdown"##, 255);
}

#[test]
fn p2() {
    check(r##"$a = [1 2];"##, r##"Parse error: syntax error, unexpected integer "2", expecting "]" in Command line code on line 1"##, 255);
}

#[test]
fn p4() {
    check(r##"if ($a) echo 1; else else;"##, r##"Parse error: syntax error, unexpected token "else" in Command line code on line 1"##, 255);
}

#[test]
fn p6() {
    check(r##"class A extends { }"##, r##"Parse error: syntax error, unexpected token "{" in Command line code on line 1"##, 255);
}

#[test]
fn p7() {
    check(r##"class A { const X; }"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn p8() {
    check(r##"$a = 1 2.5;"##, r##"Parse error: syntax error, unexpected floating-point number "2.5" in Command line code on line 1"##, 255);
}

#[test]
fn p10() {
    check(r##"foreach ($a as) {}"##, r##"Parse error: syntax error, unexpected token ")" in Command line code on line 1"##, 255);
}

#[test]
fn p12() {
    check(r##"echo 1;;
}"##, r##"Parse error: Unmatched '}' in Command line code on line 2"##, 255);
}

#[test]
fn p14() {
    check(r##"$x = ) ;"##, r##"Parse error: Unmatched ')' in Command line code on line 1"##, 255);
}

#[test]
fn p15() {
    check(r##"A\B C;"##, r##"Parse error: syntax error, unexpected identifier "C" in Command line code on line 1"##, 255);
}

#[test]
fn p18() {
    check(r##"class A { function f() { } function }"##, r##"Parse error: syntax error, unexpected token "}" in Command line code on line 1"##, 255);
}

#[test]
fn p20() {
    check(r##"echo 1 ?>x<?php 2 3;"##, r##"Parse error: syntax error, unexpected integer "3" in Command line code on line 1"##, 255);
}

#[test]
fn p23() {
    check(r##"echo ECHO;"##, r##"Parse error: syntax error, unexpected token "echo" in Command line code on line 1"##, 255);
}

#[test]
fn p24() {
    check(r##"$a = DIE DIE;"##, r##"Parse error: syntax error, unexpected token "exit" in Command line code on line 1"##, 255);
}

#[test]
fn p29() {
    check(r##"echo "a"


  ;;;  foo bar;"##, r##"Parse error: syntax error, unexpected identifier "bar" in Command line code on line 4"##, 255);
}

#[test]
fn p30() {
    check(r##"static fn() => 1 2;"##, r##"Parse error: syntax error, unexpected integer "2" in Command line code on line 1"##, 255);
}

#[test]
fn p33() {
    check(r##"enum E: { }"##, r##"Parse error: syntax error, unexpected token "{" in Command line code on line 1"##, 255);
}

#[test]
fn p37() {
    check(r##"list($a, $b) = ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn p39() {
    check(r##"{ { echo 1; }"##, r##"Parse error: Unclosed '{' in Command line code on line 1"##, 255);
}

#[test]
fn p40() {
    check(r##"( 1;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn p41() {
    check(r##"echo [1, 2);"##, r##"Parse error: Unclosed '[' does not match ')' in Command line code on line 1"##, 255);
}

#[test]
fn p42() {
    check(r##"echo (1];"##, r##"Parse error: Unclosed '(' does not match ']' in Command line code on line 1"##, 255);
}

#[test]
fn p43() {
    check(r##"}"##, r##"Parse error: Unmatched '}' in Command line code on line 1"##, 255);
}

#[test]
fn p44() {
    check(r##")"##, r##"Parse error: Unmatched ')' in Command line code on line 1"##, 255);
}

#[test]
fn p45() {
    check(r##"]"##, r##"Parse error: Unmatched ']' in Command line code on line 1"##, 255);
}

#[test]
fn q2() {
    check(r##"echo "abc $x;"##, r##"Parse error: syntax error, unexpected end of file in Command line code on line 1"##, 255);
}

#[test]
fn q4() {
    check(r##"function f() {
 if (1) {
  echo 1;
 }
"##, r##"Parse error: Unclosed '{' on line 1 in Command line code on line 5"##, 255);
}

#[test]
fn q5() {
    check(r##"$a = [1,
 2;
"##, r##"Parse error: syntax error, unexpected token ";", expecting "]" in Command line code on line 2"##, 255);
}

#[test]
fn q7() {
    check(r##"echo "a{$b}c" . (1;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn q8() {
    check(r##"#[A(1]
class C {}"##, r##"Parse error: Unclosed '(' does not match ']' in Command line code on line 1"##, 255);
}

#[test]
fn q10() {
    check(r##"echo 1; /* open
 more"##, r##"Parse error: Unterminated comment starting line 1 in Command line code on line 1"##, 255);
}

#[test]
fn q14() {
    check(r##"if (1) {
 echo 1;
} }
echo 2;"##, r##"Parse error: Unmatched '}' in Command line code on line 3"##, 255);
}

#[test]
fn q15() {
    check(r##"$a = [ (1 + 2 ] );"##, r##"Parse error: Unclosed '(' does not match ']' in Command line code on line 1"##, 255);
}

#[test]
fn q16() {
    check(r##"function f() {


"##, r##"Parse error: Unclosed '{' on line 1 in Command line code on line 4"##, 255);
}

#[test]
fn q17() {
    check(r##"echo "{$a[1}";"##, r##"Parse error: Unclosed '[' does not match '}' in Command line code on line 1"##, 255);
}

#[test]
fn q18() {
    check(r##"echo 09.5;"##, r##"9.5"##, 0);
}

#[test]
fn q20() {
    check(r##"match(1) { 1 => [ };"##, r##"Parse error: Unclosed '[' does not match '}' in Command line code on line 1"##, 255);
}

#[test]
fn r1() {
    check(r##"echo <<<END"##, r##"Parse error: syntax error, unexpected token "<<" in Command line code on line 1"##, 255);
}

#[test]
fn r2() {
    check(r##"echo <<<'END'"##, r##"Parse error: syntax error, unexpected token "<<" in Command line code on line 1"##, 255);
}

#[test]
fn r3() {
    check(r##"echo <<<END
"##, r##"Parse error: syntax error, unexpected end of file in Command line code on line 2"##, 255);
}

#[test]
fn r4() {
    check(r##"echo <<<END

"##, r##"Parse error: syntax error, unexpected end of file, expecting variable or heredoc end or "${" or "{$" in Command line code on line 3"##, 255);
}

#[test]
fn r5() {
    check(r##"$a = [<<<X
 a
"##, r##"Parse error: Unclosed '[' on line 1 in Command line code on line 3"##, 255);
}

#[test]
fn r6() {
    check(r##"echo 1; <<<"mylabel"
x
mylabel;
<<<"mylabel"
x"##, r##"Parse error: syntax error, unexpected end of file, expecting variable or heredoc end or "${" or "{$" in Command line code on line 5"##, 255);
}

#[test]
fn r7() {
    check(r##"function f(
  $a,
  {"##, r##"Parse error: syntax error, unexpected token "{", expecting variable in Command line code on line 3"##, 255);
}

#[test]
fn h1() {
    check(r##"echo <<<END
	   a
	  b
	 c
		END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 2"##, 255);
}

#[test]
fn h2() {
    check(r##"echo <<<END
      a
     b
    c
     END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 5) in Command line code on line 4"##, 255);
}

#[test]
fn h3() {
    check(r##"echo <<<END
	 END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 2"##, 255);
}

#[test]
fn h4() {
    check(r##"echo <<<END
 a
	b
 END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 3"##, 255);
}

#[test]
fn h5() {
    check(r##"echo <<<END
 a
b
 END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 1) in Command line code on line 3"##, 255);
}

#[test]
fn h6() {
    check(r##"$foo = 1;
var_dump(<<<BAR
 $foo
$foo
 BAR);"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 1) in Command line code on line 4"##, 255);
}

#[test]
fn h7() {
    check(r##"<<<X
%0$a
 X;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 1) in Command line code on line 2"##, 255);
}

#[test]
fn h8() {
    check(r##"echo <<<'END'
  a
 b
  END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 2) in Command line code on line 3"##, 255);
}

#[test]
fn h9() {
    check(r##"echo <<<'END'
 a
 	 END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 2"##, 255);
}

#[test]
fn h10() {
    check(r##"echo <<<END
  a

  b
  END;
echo "ok";"##, r##"a

bok"##, 0);
}

#[test]
fn h11() {
    check(r##"echo <<<END
  a
 
  b
  END;
echo "ok";"##, r##"a

bok"##, 0);
}

#[test]
fn h12() {
    check(r##"$v=1;
echo <<<END
  a $v b
  c
  END;
echo "ok";"##, r##"a 1 b
cok"##, 0);
}

#[test]
fn h13() {
    check(r##"$v=1;
echo <<<END
  a $v
 c
  END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 2) in Command line code on line 4"##, 255);
}

#[test]
fn h14() {
    check(r##"$v=1;
echo <<<END
  {$v}
	{$v}
  END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 4"##, 255);
}

#[test]
fn h15() {
    check(r##"echo <<<END
		a
		END;
echo "ok";"##, r##"aok"##, 0);
}

#[test]
fn h16() {
    check(r##"echo <<<END
  a
	b
  END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 3"##, 255);
}

#[test]
fn h17() {
    check(r##"echo <<<END


   a
  b
   END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 3) in Command line code on line 5"##, 255);
}

#[test]
fn h19() {
    check(r##"$v=1;
echo <<<END
  x
  $v
$v
  END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 2) in Command line code on line 5"##, 255);
}

#[test]
fn h20() {
    check(r##"echo <<<END
 a
	 	END;"##, r##"Parse error: Invalid indentation - tabs and spaces cannot be mixed in Command line code on line 2"##, 255);
}

#[test]
fn h21() {
    check(r##"echo <<<END
    a
  END
 . "ok";"##, r##"aok"##, 0);
}

#[test]
fn h22() {
    check(r##"$x = [<<<A
  a
 b
  A, 1];"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 2) in Command line code on line 3"##, 255);
}

#[test]
fn k1() {
    check(r##"const die = 5;"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k2() {
    check(r##"namespace Foo;
const exit = 5;"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 2"##, 255);
}

#[test]
fn k3() {
    check(r##"function die() { }"##, r##"Parse error: syntax error, unexpected token "exit", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k4() {
    check(r##"function exit() { }"##, r##"Parse error: syntax error, unexpected token "exit", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k5() {
    check(r##"echo "B";
die:
echo "A";"##, r##"Parse error: syntax error, unexpected token ":" in Command line code on line 2"##, 255);
}

#[test]
fn k6() {
    check(r##"echo "B";
goto die;
echo "I";
die:
echo "A";"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 2"##, 255);
}

#[test]
fn k7() {
    check(r##"echo "B";
exit:
echo "A";"##, r##"Parse error: syntax error, unexpected token ":" in Command line code on line 2"##, 255);
}

#[test]
fn k8() {
    check(r##"goto exit;"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k9() {
    check(r##"class Obj { function echo(){} function return(){} }
function echo(){}"##, r##"Parse error: syntax error, unexpected token "echo", expecting "(" in Command line code on line 2"##, 255);
}

#[test]
fn k10() {
    check(r##"class Obj { const return = 'yep'; }
const return = 'nope';"##, r##"Parse error: syntax error, unexpected token "return", expecting identifier in Command line code on line 2"##, 255);
}

#[test]
fn k11() {
    check(r##"const class = 1;"##, r##"Parse error: syntax error, unexpected token "class", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k12() {
    check(r##"const enum = 1; echo enum;"##, r##"1"##, 0);
}

#[test]
fn k13() {
    check(r##"const list = 1;"##, r##"Parse error: syntax error, unexpected token "list", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k14() {
    check(r##"function list() {}"##, r##"Parse error: syntax error, unexpected token "list", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k15() {
    check(r##"function &print() {}"##, r##"Parse error: syntax error, unexpected token "print", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k16() {
    check(r##"const A = 1, die = 2;"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k17() {
    check(r##"function match() {}"##, r##"Parse error: syntax error, unexpected token "match", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k18() {
    check(r##"const fn = 1;"##, r##"Parse error: syntax error, unexpected token "fn", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k19() {
    check(r##"const __LINE__ = 1;"##, r##"Parse error: syntax error, unexpected token "__LINE__", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k20() {
    check(r##"function __CLASS__() {}"##, r##"Parse error: syntax error, unexpected token "__CLASS__", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k21() {
    check(r##"const self = 1; echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn k22() {
    check(r##"function readonly() {} echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn k23() {
    check(r##"const static = 1;"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k24() {
    check(r##"function static() {}"##, r##"Parse error: syntax error, unexpected token "static", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k25() {
    check(r##"function array() {}"##, r##"Parse error: syntax error, unexpected token "array", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k26() {
    check(r##"const true = 1;"##, r##"Fatal error: Cannot redeclare constant 'true' in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn k28() {
    check(r##"const from = 1; echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn k29() {
    check(r##"class static {}"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k30() {
    check(r##"interface static {}"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k31() {
    check(r##"trait static {}"##, r##"Parse error: syntax error, unexpected token "static", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k32() {
    check(r##"class echo {}"##, r##"Parse error: syntax error, unexpected token "echo", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k33() {
    check(r##"enum die {}"##, r##"Parse error: syntax error, unexpected token "exit", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k34() {
    check(r##"function namespace() {}"##, r##"Parse error: syntax error, unexpected token "namespace", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k35() {
    check(r##"const private = 1;"##, r##"Parse error: syntax error, unexpected token "private", expecting identifier in Command line code on line 1"##, 255);
}

#[test]
fn k36() {
    check(r##"function isset() {}"##, r##"Parse error: syntax error, unexpected token "isset", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn k37() {
    check(r##"function exit() {}
const die = 1;"##, r##"Parse error: syntax error, unexpected token "exit", expecting "(" in Command line code on line 1"##, 255);
}

#[test]
fn s1() {
    check(r##"echo ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn s2() {
    check(r##"namespace;"##, r##"Parse error: syntax error, unexpected token ";", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn s3() {
    check(r##"use Baz\{};"##, r##"Parse error: syntax error, unexpected token "}", expecting identifier or namespaced name or "function" or "const" in Command line code on line 1"##, 255);
}

#[test]
fn s4() {
    check(r##"use Foo\Bar\{\Baz};"##, r##"Parse error: syntax error, unexpected fully qualified name "\Baz", expecting identifier or namespaced name or "function" or "const" in Command line code on line 1"##, 255);
}

#[test]
fn s5() {
    check(r##"namespace NAMEspace\xyz;"##, r##"Parse error: syntax error, unexpected namespace-relative name "NAMEspace\xyz", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn s8() {
    check(r##"var_dump((real) 42);"##, r##"Parse error: The (real) cast has been removed, use (float) instead in Command line code on line 1"##, 255);
}

#[test]
fn s10() {
    check(r##"class Test {
 public ?static $foo;
}"##, r##"Parse error: syntax error, unexpected token "static" in Command line code on line 2"##, 255);
}

#[test]
fn s11() {
    check(r##"function x(){
 #[Attr] const X = 1;
}"##, r##"Parse error: syntax error, unexpected token "const" in Command line code on line 2"##, 255);
}

#[test]
fn s12() {
    check(r##"function x(){
 const X = 1;
}"##, r##"Parse error: syntax error, unexpected token "const" in Command line code on line 2"##, 255);
}

#[test]
fn s13() {
    check(r##"print ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn s14() {
    check(r##"return ;echo ;"##, r##"Parse error: syntax error, unexpected token ";" in Command line code on line 1"##, 255);
}

#[test]
fn s15() {
    check(r##"use A\{B,};
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn s16() {
    check(r##"use A\{B, \C};"##, r##"Parse error: syntax error, unexpected fully qualified name "\C", expecting "}" in Command line code on line 1"##, 255);
}

#[test]
fn s17() {
    check(r##"namespace namespace\a { }"##, r##"Parse error: syntax error, unexpected namespace-relative name "namespace\a", expecting "{" in Command line code on line 1"##, 255);
}

#[test]
fn s19() {
    check(r##"unset((new A)->b); echo "ok";"##, r##"Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn s21() {
    check(r##"$a = (REAL) 1;"##, r##"Parse error: The (real) cast has been removed, use (float) instead in Command line code on line 1"##, 255);
}

#[test]
fn s22() {
    check(r##"class T { public static ?static $x; }"##, r##"Parse error: syntax error, unexpected token "static" in Command line code on line 1"##, 255);
}

#[test]
fn s23() {
    check(r##"class T { function f(?static $x) {} }"##, r##"Parse error: syntax error, unexpected token "static" in Command line code on line 1"##, 255);
}

#[test]
fn s24() {
    check(r##"namespace A; echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn h24() {
    check(r##"$v=1;
echo <<<END
    a

    {$v} b

    c $v
    END;
echo "ok";"##, r##"a

1 b

c 1ok"##, 0);
}

#[test]
fn h25() {
    check(r##"echo <<<END
	a
		b

	c
	END;
echo "ok";"##, r##"a
	b

cok"##, 0);
}

#[test]
fn h26() {
    check(r##"echo <<<'END'
  a

   b
  END . 'ok';"##, r##"a

 bok"##, 0);
}

#[test]
fn h27() {
    check(r##"$a=["x"=>1];
echo <<<END
      {$a["x"]}
      $a[x] y
     z
     END;
echo "ok";"##, r##"1
 1 y
zok"##, 0);
}

#[test]
fn h29() {
    check(r##"function f() {
    return <<<SQL
        SELECT *
          FROM t

        WHERE 1
        SQL;
}
echo f(), "ok";"##, r##"SELECT *
  FROM t

WHERE 1ok"##, 0);
}

#[test]
fn h30() {
    check(r##"echo <<<END
  END;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn h31() {
    check(r##"echo <<<END

  END;
echo "ok";"##, r##"ok"##, 0);
}

#[test]
fn h32() {
    check(r##"$v=1;
echo <<<END
  $v$v
  $v
  END;
echo "ok";"##, r##"11
1ok"##, 0);
}

#[test]
fn h33() {
    check(r##"echo <<<END
plain
END;
echo "ok";"##, r##"plainok"##, 0);
}

#[test]
fn h34() {
    check(r##"$v=1;
echo <<<END
  a
  {$v}
 b
  END;"##, r##"Parse error: Invalid body indentation level (expecting an indentation level of at least 2) in Command line code on line 5"##, 255);
}
