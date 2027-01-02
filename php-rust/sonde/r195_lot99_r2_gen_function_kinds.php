<?php
function foo(){yield;}
class C{function m(){yield;} static function s(){yield;}}
$gs=[foo(),(new C)->m(),C::s(),(function(){yield;})(),(static fn()=>yield)(),(new class{function a(){yield from foo();}})->a()];
foreach($gs as $g){$f=(new ReflectionGenerator($g))->getFunction();echo get_class($f)," ",preg_replace("~:.*:~",":F:",$f->getName()),"\n";foreach($g as $_);$f=(new ReflectionGenerator($g))->getFunction();echo " after: ",get_class($f),"\n";}
