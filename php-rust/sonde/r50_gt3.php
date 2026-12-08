<?php
function g(){ $x = yield 1; yield 2; return 3; }
$g = g();
foreach (['current','key','next','valid','rewind','send','throw','getReturn','nope'] as $m) echo $m, ':', json_encode([method_exists($g,$m), is_callable([$g,$m]), method_exists('Generator',$m)]), ' ';
echo "\n", json_encode([call_user_func([$g,'current']), call_user_func_array([$g,'send'], ['v']), is_callable(['Generator','current']), is_callable('Generator::current')]), "\n";
$c = [$g, 'valid']; var_dump($c());
var_dump(array_map([g(), 'send'], [1]));
