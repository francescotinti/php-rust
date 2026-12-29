<?php
namespace Foo;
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
t('not shadowed', function () { $v = [2, 1]; rsort(array: $v); echo json_encode($v), strtoupper(string: 'abc'), preg_match(pattern: '/b/', subject: 'abc', matches: $m), json_encode($m); });
