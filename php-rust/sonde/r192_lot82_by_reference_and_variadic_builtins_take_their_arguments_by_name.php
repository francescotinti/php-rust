<?php
$v = [3, 1, 2]; var_dump(sort(array: $v)); echo json_encode($v), "\n";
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
echo htmlspecialchars('<a> &amp;', double_encode: false), "\n";
