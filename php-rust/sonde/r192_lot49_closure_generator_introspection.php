<?php
$c = function() {}; $g = (function() { yield 1; })();
var_dump(method_exists(Closure::class, "__invoke"), method_exists('closure', "__INVOKE"), method_exists($c, "__INVOKE"), method_exists($c, 'bind'), method_exists($c, 'BINDTO'), method_exists('Closure', 'call'), method_exists('Closure', 'fromCallable'), method_exists($c, 'nope'), method_exists('Closure', 'nope'), method_exists($c, '__construct'), method_exists('Closure', '__construct'));
var_dump(is_a($c, 'closure'), is_a($c, 'Closure'), is_a($c, 'stdClass'), $c instanceof Closure, is_subclass_of($c, 'Closure'), is_a('Closure', 'Closure', true), is_a($g, 'generator'), is_a($g, 'Traversable'), is_a($g, 'iterator'));
foreach ([[$c, '__invoke'], [$c, '__INVOKE'], [$c, 'nope'], $c] as $cb) { var_dump(is_callable($cb, true, $n)); echo $n, "\n"; var_dump(is_callable($cb, false, $n)); echo $n, "\n"; }
var_dump(get_class_methods('Closure'), get_class_methods($c) === get_class_methods('Closure'), get_parent_class($c), get_class($c), class_implements($c));

