//! S-195 — arguments of builtins: checked and converted like Zend's parameter parsing (weak and strict), and laid
//! out by name when a callable, a spread or the call itself passes them named. Expected output = PHP 8.5.7 on the
//! same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn the_forty_ninth_matrix_builtin_arguments_are_checked_like_zend_parameter_parsing_and_named_ones_are_laid_out_stays_cured() {
    let script = r##"class Foo { function __toString(){ return 'bar'; } }
class Thr { function __toString(){ throw new LogicException('ts'); } }
set_error_handler(function($no,$s){ echo "[E$no $s]"; return true; });
function t($f){ static $n=0; echo "#",++$n," "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(fn() => strlen(new Foo));
t(fn() => str_repeat(new Foo, 2));
t(fn() => array_map('strlen', [new Foo]));
t(fn() => call_user_func('strlen', new Foo));
t(fn() => strlen(5));
t(fn() => str_replace('a', new Foo, 'aa'));
t(fn() => number_format(1.5, 1, new Foo));
t(fn() => htmlspecialchars(new Foo));
t(fn() => strlen(new stdClass));
t(fn() => str_replace('a', new stdClass, 'aa'));
t(fn() => trim(null));
t(fn() => strtoupper(1.5));
t(fn() => str_repeat('a', '3'));
t(fn() => str_repeat('a', 2.5));
t(fn() => str_repeat('a', 'x'));
t(fn() => str_repeat('a', null));
t(fn() => str_repeat('a', []));
t(fn() => str_repeat([], 2));
t(fn() => abs('5'));
t(fn() => abs(null));
t(fn() => abs('x'));
t(fn() => round('1.5'));
t(fn() => array_sum(5));
t(fn() => count(null));
t(fn() => in_array('a', ['a'], 1));
t(fn() => in_array('a', ['a'], []));
t(fn() => ucfirst(true));
t(fn() => substr('abc', '1'));
t(fn() => substr('abc', 1, null));
t(fn() => md5(new Thr));
t(fn() => ucwords(new Thr));
t(fn() => array_map('ucfirst', [5, null]));
t(fn() => array_map('str_repeat', ['a'], ['2']));
t(fn() => array_map('str_repeat', ['a'], [new stdClass]));
t(fn() => call_user_func('str_repeat', 'a', '2'));
t(fn() => call_user_func_array('str_repeat', ['a', '2']));
$f = 'str_repeat'; t(fn() => $f('a', '2'));
t(fn() => $f(new stdClass, 2));
t(fn() => STRLEN(new stdClass));
t(fn() => preg_quote(new stdClass));
t(fn() => preg_quote(null));
t(fn() => preg_match('/a/', []));
t(fn() => max(1, 'a'));
t(fn() => sprintf('%s', null));
t(fn() => intdiv('6', 2));
t(fn() => chr(65.0));
t(fn() => chr('65'));
t(fn() => dechex(1.5));
t(fn() => str_pad('a', 3, 0));
t(fn() => explode(',', 'a,b', '1'));
t(fn() => call_user_func_array('print_r', ['return'=>true,'value'=>[1]]));
t(fn() => call_user_func_array('json_decode', ['json'=>'{"a":1}','flags'=>JSON_OBJECT_AS_ARRAY]));
t(fn() => call_user_func_array('str_pad', ['string'=>'a','length'=>3,'pad_type'=>STR_PAD_LEFT]));
t(fn() => call_user_func_array('array_slice', ['array'=>[1,2,3,4],'offset'=>1,'preserve_keys'=>true]));
t(fn() => call_user_func_array('htmlspecialchars', ['string'=>'<a> &amp;','double_encode'=>false]));
t(fn() => call_user_func_array('str_pad', ['length'=>3,'pad_type'=>STR_PAD_LEFT]));
t(fn() => call_user_func_array('str_pad', ['string'=>'a','length'=>3,'nope'=>1]));
t(fn() => call_user_func_array('str_pad', ['a','string'=>'b','length'=>3]));
t(fn() => call_user_func_array('explode', ['string'=>'a,b,c','separator'=>',']));
t(fn() => call_user_func_array('explode', ['string'=>'a,b,c','separator'=>',','limit'=>2]));
t(fn() => call_user_func_array('round', ['num'=>2.567,'precision'=>1]));
t(fn() => call_user_func_array('number_format', ['num'=>1234.5,'thousands_separator'=>' ']));
t(fn() => call_user_func_array('number_format', ['num'=>1234.5,'decimals'=>1,'thousands_separator'=>'']));
t(fn() => call_user_func_array('in_array', ['haystack'=>['1'],'needle'=>1,'strict'=>true]));
t(fn() => call_user_func_array('array_keys', ['array'=>['a'=>1,'b'=>2],'strict'=>true]));
t(fn() => call_user_func_array('json_encode', ['value'=>[1=>'a'],'depth'=>3]));
t(fn() => call_user_func_array('implode', ['array'=>[1,2],'separator'=>'-']));
t(fn() => call_user_func_array('trim', ['characters'=>'x','string'=>'xax']));
t(fn() => call_user_func_array('mb_substr', ['string'=>'abcdef','start'=>1,'encoding'=>'UTF-8']));
t(fn() => call_user_func_array('str_repeat', ['times'=>'2','string'=>new stdClass]));
t(fn() => call_user_func_array('str_repeat', ['times'=>[],'string'=>'a']));
$g = 'str_pad'; t(fn() => $g(...['string'=>'a','length'=>3,'pad_type'=>STR_PAD_BOTH]));
t(fn() => str_pad(...['a', 'length'=>4, 'pad_string'=>'-']));
t(fn() => array_slice(...['array'=>['x'=>1,5=>2,3],'offset'=>1,'preserve_keys'=>true]));
t(fn() => call_user_func_array('sprintf', ['format'=>'%s-%s','values'=>1]));
t(fn() => call_user_func_array('array_fill', ['count'=>2,'value'=>'v','start_index'=>5]));
t(fn() => call_user_func_array('range', ['end'=>3,'start'=>1]));
t(fn() => call_user_func_array('date', ['timestamp'=>0,'format'=>'Y']));
t(fn() => call_user_func_array('substr_count', ['needle'=>'a','haystack'=>'banana','length'=>3]));
t(fn() => str_pad('a', 3, pad_type: STR_PAD_LEFT));
t(fn() => json_decode('{"a":1}', flags: JSON_OBJECT_AS_ARRAY));
t(fn() => htmlspecialchars('<a> &amp;', double_encode: false));
t(fn() => array_keys(['a'=>1], strict: true));
t(fn() => str_pad(length: 3));
t(fn() => str_pad('a', 3, nope: 1));
t(fn() => array_slice([1,2,3,4], 1, preserve_keys: true));
t(fn() => number_format(1234.5, thousands_separator: ' '));
t(fn() => round(2.567, precision: 1));
t(fn() => ucwords(string: 'a b', separators: 'x'));
t(fn() => strrev(string: new stdClass));
t(fn() => (new ReflectionFunction('strlen'))->invoke(args: 1));
t(fn() => call_user_func_array([new ReflectionFunction('str_pad'), 'invoke'], ['string'=>'a','length'=>2,'pad_type'=>STR_PAD_LEFT]));
t(fn() => mb_strtoupper(encoding: 'UTF-8', string: 'a'));
t(fn() => array_slice(...['array'=>[1,2,3]]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 3
#2 "barbar"
#3 [3]
#4 3
#5 1
#6 "barbar"
#7 "1bar5"
#8 "bar"
#9 TypeError:strlen(): Argument #1 ($string) must be of type string, stdClass given
#10 TypeError:str_replace(): Argument #2 ($replace) must be of type array|string, stdClass given
#11 [E8192 trim(): Passing null to parameter #1 ($string) of type string is deprecated]""
#12 "1.5"
#13 "aaa"
#14 [E8192 Implicit conversion from float 2.5 to int loses precision]"aa"
#15 TypeError:str_repeat(): Argument #2 ($times) must be of type int, string given
#16 [E8192 str_repeat(): Passing null to parameter #2 ($times) of type int is deprecated]""
#17 TypeError:str_repeat(): Argument #2 ($times) must be of type int, array given
#18 TypeError:str_repeat(): Argument #1 ($string) must be of type string, array given
#19 5
#20 [E8192 abs(): Passing null to parameter #1 ($num) of type int|float is deprecated]0
#21 TypeError:abs(): Argument #1 ($num) must be of type int|float, string given
#22 2
#23 TypeError:array_sum(): Argument #1 ($array) must be of type array, int given
#24 TypeError:count(): Argument #1 ($value) must be of type Countable|array, null given
#25 true
#26 TypeError:in_array(): Argument #3 ($strict) must be of type bool, array given
#27 "1"
#28 "bc"
#29 "bc"
#30 LogicException:ts
#31 LogicException:ts
#32 [E8192 ucfirst(): Passing null to parameter #1 ($string) of type string is deprecated]["5",""]
#33 ["aa"]
#34 TypeError:str_repeat(): Argument #2 ($times) must be of type int, stdClass given
#35 "aa"
#36 "aa"
#37 "aa"
#38 TypeError:str_repeat(): Argument #1 ($string) must be of type string, stdClass given
#39 TypeError:strlen(): Argument #1 ($string) must be of type string, stdClass given
#40 TypeError:preg_quote(): Argument #1 ($str) must be of type string, stdClass given
#41 [E8192 preg_quote(): Passing null to parameter #1 ($str) of type string is deprecated]""
#42 TypeError:preg_match(): Argument #2 ($subject) must be of type string, array given
#43 "a"
#44 ""
#45 3
#46 "A"
#47 "A"
#48 [E8192 Implicit conversion from float 1.5 to int loses precision]"1"
#49 "a00"
#50 ["a,b"]
#51 "Array\n(\n    [0] => 1\n)\n"
#52 {"a":1}
#53 "  a"
#54 {"1":2,"2":3,"3":4}
#55 "&lt;a&gt; &amp;"
#56 ArgumentCountError:str_pad(): Argument #1 ($string) not passed
#57 Error:Unknown named parameter $nope
#58 Error:Named parameter $string overwrites previous argument
#59 ["a","b","c"]
#60 ["a","b,c"]
#61 2.6
#62 "1 235"
#63 "1234.5"
#64 false
#65 ArgumentCountError:array_keys(): Argument #2 ($filter_value) must be passed explicitly, because the default value is not known
#66 "{\"1\":\"a\"}"
#67 "1-2"
#68 "a"
#69 "bcdef"
#70 TypeError:str_repeat(): Argument #1 ($string) must be of type string, stdClass given
#71 TypeError:str_repeat(): Argument #2 ($times) must be of type int, array given
#72 " a "
#73 "a---"
#74 {"5":2,"6":3}
#75 ArgumentCountError:sprintf() does not accept unknown named parameters
#76 {"5":"v","6":"v"}
#77 [1,2,3]
#78 "1970"
#79 1
#80 "  a"
#81 {"a":1}
#82 "&lt;a&gt; &amp;"
#83 ArgumentCountError:array_keys(): Argument #2 ($filter_value) must be passed explicitly, because the default value is not known
#84 ArgumentCountError:str_pad(): Argument #1 ($string) not passed
#85 Error:Unknown named parameter $nope
#86 {"1":2,"2":3,"3":4}
#87 "1 235"
#88 2.6
#89 "A b"
#90 TypeError:strrev(): Argument #1 ($string) must be of type string, stdClass given
#91 Error:Unknown named parameter $args
#92 " a"
#93 "A"
#94 ArgumentCountError:array_slice() expects at least 2 arguments, 1 given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_builtin_arguments_under_strict_types_stay_cured() {
    let script = r##"declare(strict_types=1);
class Foo { function __toString(){ return 'bar'; } }
class Thr { function __toString(){ throw new LogicException('ts'); } }
set_error_handler(function($no,$s){ echo "[E$no $s]"; return true; });
function t($f){ static $n=0; echo "#",++$n," "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(fn() => strlen(new Foo));
t(fn() => str_repeat(new Foo, 2));
t(fn() => array_map('strlen', [new Foo]));
t(fn() => call_user_func('strlen', new Foo));
t(fn() => strlen(5));
t(fn() => str_replace('a', new Foo, 'aa'));
t(fn() => number_format(1.5, 1, new Foo));
t(fn() => htmlspecialchars(new Foo));
t(fn() => strlen(new stdClass));
t(fn() => str_replace('a', new stdClass, 'aa'));
t(fn() => trim(null));
t(fn() => strtoupper(1.5));
t(fn() => str_repeat('a', '3'));
t(fn() => str_repeat('a', 2.5));
t(fn() => str_repeat('a', 'x'));
t(fn() => str_repeat('a', null));
t(fn() => str_repeat('a', []));
t(fn() => str_repeat([], 2));
t(fn() => abs('5'));
t(fn() => abs(null));
t(fn() => abs('x'));
t(fn() => round('1.5'));
t(fn() => array_sum(5));
t(fn() => count(null));
t(fn() => in_array('a', ['a'], 1));
t(fn() => in_array('a', ['a'], []));
t(fn() => ucfirst(true));
t(fn() => substr('abc', '1'));
t(fn() => substr('abc', 1, null));
t(fn() => md5(new Thr));
t(fn() => ucwords(new Thr));
t(fn() => array_map('ucfirst', [5, null]));
t(fn() => array_map('str_repeat', ['a'], ['2']));
t(fn() => array_map('str_repeat', ['a'], [new stdClass]));
t(fn() => call_user_func('str_repeat', 'a', '2'));
t(fn() => call_user_func_array('str_repeat', ['a', '2']));
$f = 'str_repeat'; t(fn() => $f('a', '2'));
t(fn() => $f(new stdClass, 2));
t(fn() => STRLEN(new stdClass));
t(fn() => preg_quote(new stdClass));
t(fn() => preg_quote(null));
t(fn() => preg_match('/a/', []));
t(fn() => max(1, 'a'));
t(fn() => sprintf('%s', null));
t(fn() => intdiv('6', 2));
t(fn() => chr(65.0));
t(fn() => chr('65'));
t(fn() => dechex(1.5));
t(fn() => str_pad('a', 3, 0));
t(fn() => explode(',', 'a,b', '1'));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 TypeError:strlen(): Argument #1 ($string) must be of type string, Foo given
#2 TypeError:str_repeat(): Argument #1 ($string) must be of type string, Foo given
#3 [3]
#4 TypeError:strlen(): Argument #1 ($string) must be of type string, Foo given
#5 TypeError:strlen(): Argument #1 ($string) must be of type string, int given
#6 TypeError:str_replace(): Argument #2 ($replace) must be of type array|string, Foo given
#7 TypeError:number_format(): Argument #3 ($decimal_separator) must be of type ?string, Foo given
#8 TypeError:htmlspecialchars(): Argument #1 ($string) must be of type string, Foo given
#9 TypeError:strlen(): Argument #1 ($string) must be of type string, stdClass given
#10 TypeError:str_replace(): Argument #2 ($replace) must be of type array|string, stdClass given
#11 TypeError:trim(): Argument #1 ($string) must be of type string, null given
#12 TypeError:strtoupper(): Argument #1 ($string) must be of type string, float given
#13 TypeError:str_repeat(): Argument #2 ($times) must be of type int, string given
#14 TypeError:str_repeat(): Argument #2 ($times) must be of type int, float given
#15 TypeError:str_repeat(): Argument #2 ($times) must be of type int, string given
#16 TypeError:str_repeat(): Argument #2 ($times) must be of type int, null given
#17 TypeError:str_repeat(): Argument #2 ($times) must be of type int, array given
#18 TypeError:str_repeat(): Argument #1 ($string) must be of type string, array given
#19 TypeError:abs(): Argument #1 ($num) must be of type int|float, string given
#20 TypeError:abs(): Argument #1 ($num) must be of type int|float, null given
#21 TypeError:abs(): Argument #1 ($num) must be of type int|float, string given
#22 TypeError:round(): Argument #1 ($num) must be of type int|float, string given
#23 TypeError:array_sum(): Argument #1 ($array) must be of type array, int given
#24 TypeError:count(): Argument #1 ($value) must be of type Countable|array, null given
#25 true
#26 TypeError:in_array(): Argument #3 ($strict) must be of type bool, array given
#27 TypeError:ucfirst(): Argument #1 ($string) must be of type string, true given
#28 TypeError:substr(): Argument #2 ($offset) must be of type int, string given
#29 "bc"
#30 TypeError:md5(): Argument #1 ($string) must be of type string, Thr given
#31 TypeError:ucwords(): Argument #1 ($string) must be of type string, Thr given
#32 [E8192 ucfirst(): Passing null to parameter #1 ($string) of type string is deprecated]["5",""]
#33 ["aa"]
#34 TypeError:str_repeat(): Argument #2 ($times) must be of type int, stdClass given
#35 TypeError:str_repeat(): Argument #2 ($times) must be of type int, string given
#36 TypeError:str_repeat(): Argument #2 ($times) must be of type int, string given
#37 TypeError:str_repeat(): Argument #2 ($times) must be of type int, string given
#38 TypeError:str_repeat(): Argument #1 ($string) must be of type string, stdClass given
#39 TypeError:strlen(): Argument #1 ($string) must be of type string, stdClass given
#40 TypeError:preg_quote(): Argument #1 ($str) must be of type string, stdClass given
#41 TypeError:preg_quote(): Argument #1 ($str) must be of type string, null given
#42 TypeError:preg_match(): Argument #2 ($subject) must be of type string, array given
#43 "a"
#44 ""
#45 TypeError:intdiv(): Argument #1 ($num1) must be of type int, string given
#46 TypeError:chr(): Argument #1 ($codepoint) must be of type int, float given
#47 TypeError:chr(): Argument #1 ($codepoint) must be of type int, string given
#48 TypeError:dechex(): Argument #1 ($num) must be of type int, float given
#49 TypeError:str_pad(): Argument #3 ($pad_string) must be of type string, int given
#50 TypeError:explode(): Argument #3 ($limit) must be of type int, string given"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_call_user_func_unqualified_in_a_namespace_calls_the_weak_way_and_htmlentities_honours_double_encode_stays_cured() {
    let script = r##"declare(strict_types=1);
namespace Foo;
function t($f){ static $n=0; echo "#",++$n," "; try { echo \json_encode($f()); } catch(\Throwable $e){ echo \get_class($e),':',$e->getMessage(); } echo "\n"; }
function typed(int $a){ return $a; }
t(fn() => call_user_func('strlen', false));
t(fn() => \call_user_func('strlen', false));
t(fn() => call_user_func_array('strlen', [5]));
t(fn() => \call_user_func_array('strlen', [5]));
t(fn() => call_user_func('Foo\typed', '5'));
t(fn() => \call_user_func('Foo\typed', '5'));
t(fn() => call_user_func('str_repeat', 'a', '2'));
t(fn() => \strlen(5));
t(fn() => strlen(5));
t(fn() => \htmlentities('a &lt; <', double_encode: false));
t(fn() => \htmlentities('a &lt; &bogus; <', \ENT_QUOTES, 'UTF-8', false));
t(fn() => \htmlentities('a &lt;', \ENT_QUOTES, 'UTF-8', true));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("spawn phpr");
    let expected = r##"#1 0
#2 TypeError:strlen(): Argument #1 ($string) must be of type string, false given
#3 1
#4 TypeError:strlen(): Argument #1 ($string) must be of type string, int given
#5 5
#6 TypeError:Foo\typed(): Argument #1 ($a) must be of type int, string given, called in Command line code on line 10
#7 "aa"
#8 TypeError:strlen(): Argument #1 ($string) must be of type string, int given
#9 TypeError:strlen(): Argument #1 ($string) must be of type string, int given
#10 "a &lt; &lt;"
#11 "a &lt; &amp;bogus; &lt;"
#12 "a &amp;lt;""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn the_forty_ninth_matrix_an_output_handler_that_throws_is_switched_off_and_its_input_passes_through_stays_cured() {
    let script = r##"ob_start(function ($text) { fwrite(STDOUT, "Handler: " . $text); throw new Exception('test'); }, chunk_size: 10);
try { echo "Hello world!\n"; } catch (Throwable $e) { echo $e::class, ': ', $e->getMessage(), PHP_EOL; }
echo "After\n";
ob_end_flush();
ob_start(function ($text) { return strtoupper($text); }, 4);
echo "abcdef"; echo "gh";
ob_end_flush();
echo "\nend\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("spawn phpr");
    let expected = r##"Handler: Hello world!
Hello world!
Exception: test
After
ABCDEFGH
end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
