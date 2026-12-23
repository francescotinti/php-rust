<?php
function ev($s){ return eval($s); }
echo ev("return __FILE__;"),"\n";
echo eval("return __LINE__ . __FUNCTION__;"),"\n";
eval("eval('echo __FILE__, PHP_EOL;');");
try { eval("\n +;"); } catch (ParseError $e) { echo $e->getFile(),":",$e->getLine(),"\n"; }
eval("function ff(){ return (new ReflectionFunction('ff'))->getFileName(); } function th(){ throw new Exception('x'); }"); echo ff(),"\n"; try { th(); } catch (Exception $e) { echo $e->getFile(), "|", $e->getTraceAsString(), "\n"; } eval("trigger_error('w');"); eval("class Foo {}"); eval("class Foo {}");
