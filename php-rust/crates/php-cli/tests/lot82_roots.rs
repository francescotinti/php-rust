//! S-195, lot 82: builtins called with named arguments — by-reference and variadic builtins, builtins compiled in a
//! form of their own, and the order in which the arguments are evaluated.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn by_reference_and_variadic_builtins_take_their_arguments_by_name() {
    check(r##"$v = [3, 1, 2]; var_dump(sort(array: $v)); echo json_encode($v), "\n";
$v = [3, 1, 2]; rsort(flags: SORT_NUMERIC, array: $v); echo json_encode($v), "\n";
$v = ['b' => 1, 'a' => 2]; ksort(array: $v); echo json_encode($v), "\n";
$v = [1, 2, 3]; echo array_pop(array: $v), json_encode($v), "\n";
$v = [1, 2, 3]; echo json_encode(array_splice(array: $v, offset: 1, length: 1)), json_encode($v), "\n";
echo preg_match(pattern: '/(b)/', subject: 'abc', matches: $m), json_encode($m), "\n";
echo preg_match(subject: 'abc', pattern: '/(c)/', matches: $m2), json_encode($m2), "\n";
echo preg_match_all(pattern: '/./', subject: 'abc', matches: $m3), json_encode($m3), "\n";
echo str_replace(search: 'a', replace: 'b', subject: 'aaa', count: $c), $c, "\n";
echo similar_text(string1: 'World', string2: 'Word', percent: $pc), ' ', round($pc, 2), "\n";
parse_str(string: 'a=1&b=2', result: $ps); echo json_encode($ps), "\n";
$o = ['x' => 1, 'y' => 2]; echo current(array: $o), key(array: $o), next(array: $o), reset(array: $o), end(array: $o), "\n";
$w = [1, 2]; array_walk(array: $w, callback: function (&$x, $k) { $x *= 2; }); echo json_encode($w), "\n";
$u = [3, 1, 2]; usort(array: $u, callback: fn($a, $b) => $a <=> $b); echo json_encode($u), "\n";
echo json_encode(array_map(callback: 'strtoupper', array: ['a', 'b'])), array_push(array: $v), "\n";
echo sprintf(format: 'x'), "|", max(value: [1, 5, 2]), "|", min(value: [4, 2]), "|", json_encode(compact(var_name: 'c')), "\n";
echo bcadd(num1: '1.5', num2: '2.25', scale: 2), ' ', bcmul(num2: '3', num1: '2'), ' ', bcpow(num: '2', exponent: '8'), "\n";
$ob = new stdClass; $ob->a = [3, 1]; sort(array: $ob->a); $ix = ['k' => [3, 1]]; sort(array: $ix['k']); echo json_encode($ob->a), json_encode($ix), "\n";
function f() { static $s = [2, 1]; sort(array: $s); return json_encode($s); } echo f(), STRLEN(string: 'abc'), \strlen(string: 'ab'), "\n";
try { echo strlen(str: 'a'); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { echo strlen('a', string: 'b'); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
try { echo str_replace(replace: 'a', subject: 'b'); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; }
echo htmlspecialchars('<a> &amp;', double_encode: false), "\n";"##, r##"bool(true)
[1,2,3]
[3,2,1]
{"a":2,"b":1}
3[1,2]
[2][1,3]
1["b","b"]
1["c","c"]
3[["a","b","c"]]
bbb3
4 88.89
{"a":"1","b":"2"}
1x212
[2,4]
[1,2,3]
["A","B"]2
x|5|2|{"c":3}
3.75 6 256
[1,3]{"k":[1,3]}
[1,2]32
Error: Unknown named parameter $str
Error: Named parameter $string overwrites previous argument
ArgumentCountError: str_replace(): Argument #1 ($search) not passed
&lt;a&gt; &amp;"##, 0);
}

#[test]
fn named_arguments_are_evaluated_in_the_order_they_are_written() {
    check(r##"function say($x) { echo "[$x]"; return $x; }
echo str_pad(string: say('a'), length: say(5), pad_string: say('-')), "\n";
echo str_pad(pad_string: say('-'), length: say(5), string: say('a')), "\n";
$q = [2, 1]; echo json_encode(array_slice(length: say(1), offset: say(0), array: $q)), "\n";
echo substr(offset: say(1), string: say('hello')), "\n";
echo json_encode(in_array(haystack: [say(1)], needle: say(1), strict: true)), "\n";
echo implode(array: [say('x'), say('y')], separator: say(',')), "\n";
$k = [2, 1]; echo json_encode(array_slice(length: 1, offset: 0, array: $k)), "\n";"##, r##"[a][5][-]a----
[-][5][a]a----
[1][0][2]
[1][hello]ello
[1][1]true
[x][y][,]x,y
[2]"##, 0);
}

#[test]
fn a_namespaced_function_declared_late_is_the_callee_of_a_call_by_name() {
    check(r##"namespace Foo;
function t($l, $f) { echo $l, ': '; try { $f(); } catch (\Throwable $e) { echo get_class($e), ' ', $e->getMessage(); } echo "\n"; }
t('builtin before', fn() => print(ucfirst(string: 'abc') . str_pad(string: 'a', length: 3, pad_string: '*')));
if (true) { function ucfirst(string $mine) { return "late:$mine"; } function str_pad(string $mine, $n = 0) { return "late:$mine"; } function sort(array &$mine) { $mine[] = 'late'; return true; } }
t('late', fn() => print(ucfirst(mine: 'abc')));
t('late, the name of the builtin', fn() => print(ucfirst(string: 'abc')));
t('late, positional', fn() => print(ucfirst('abc')));
t('late, hand table', fn() => print(str_pad(mine: 'abc')));
t('late, hand table, the names of the builtin', fn() => print(str_pad(string: 'abc', length: 5)));
t('late, by reference', function () { $v = [2, 1]; sort(mine: $v); echo json_encode($v); });
t('qualified', function () { $v = [2, 1]; \sort(array: $v); echo json_encode($v), \ucfirst(string: 'abc'); });
t('not shadowed', function () { $v = [2, 1]; rsort(array: $v); echo json_encode($v), strtoupper(string: 'abc'), preg_match(pattern: '/b/', subject: 'abc', matches: $m), json_encode($m); });"##, r##"builtin before: Abca**
late: late:abc
late, the name of the builtin: Error Unknown named parameter $string
late, positional: late:abc
late, hand table: late:abc
late, hand table, the names of the builtin: Error Unknown named parameter $string
late, by reference: [2,1,"late"]
qualified: [1,2]Abc
not shadowed: [2,1]ABC1["b"]"##, 0);
}
