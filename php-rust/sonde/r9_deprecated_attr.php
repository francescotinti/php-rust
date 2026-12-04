<?php #[\Deprecated('old', since: '1.2')] function fd($a) { return $a; }
class K { #[\Deprecated] function m() { return 1; } #[\Deprecated(since: '3')] static function s() { return 2; } }
set_error_handler(function($n, $s, $f, $l) { echo "$n:$s@$l", PHP_EOL; return true; });
fd(1);
$f = 'fd'; $f(1);
call_user_func('fd', 1);
array_map('fd', [1]);
(new K)->m();
K::s();
$c = fd(...); $c(1);
echo 'end';
