<?php
function f($a,$b=2,$c=3){return "f:$a:$b:$c";}
$g='f'; $n=['a'=>1]; $p=[2]; $mix=['a'=>1,0=>2];
foreach([fn()=>$g(...$n,...$p), fn()=>$g(...$mix), fn()=>call_user_func_array($g,$mix), fn()=>$g(...['b'=>1],...$p)] as $i=>$c){
 try { echo $i,' ',$c(),"\n"; } catch (Error $e) { echo $i,' ',get_class($e),': ',$e->getMessage(),"\n"; } }
