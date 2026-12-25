<?php
$a = function() {}; $b = function() {}; $c = $a; $d = $a->bindTo(null); $e = clone $a;
var_dump($a == $b, $a == $c, $a == $d, $a == $e, $a != $b, $a <=> $c, $a < $b, $a > $b, $a == 1, $a == null, $a == "x", [$a] == [$c], [$a] == [$b], in_array($c, [$a]), in_array($b, [$a]), array_search($a, [$b, $c]));
class K { function m() {} static function s() {} }
$k = new K; $k2 = new K;
var_dump($k->m(...) == $k->m(...), $k->m(...) == $k2->m(...), K::s(...) == K::s(...), strlen(...) == strlen(...), strlen(...) == 'strlen'(...), strlen(...) == STRLEN(...), strlen(...) === strlen(...), Closure::fromCallable('K::s') == K::s(...), Closure::fromCallable([$k, 'm']) == $k->m(...));
var_dump(array_unique([strlen(...), strlen(...), strrev(...)], SORT_REGULAR) == [strlen(...), 2 => strrev(...)]);

