<?php
function val($x){ return $x; }
$f='val';
$f($u1);
$c = function($x){ return 1; };
$c($u4);
$b = &$f($u3);
call_user_func($f, $u7);
