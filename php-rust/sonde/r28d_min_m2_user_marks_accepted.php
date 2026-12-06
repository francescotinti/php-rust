<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class N { static function pub($q=1){return 'N::pub';} private function j(){} function __call($n,$a){return ['__call',$n,$a];} }
t('#1 three-element array with NUL class', fn()=>Closure::fromCallable(['N','pub',"\0N"])(1));
t('#2 hidden method, two arguments', fn()=>Closure::fromCallable([new N,'j'], true)(1));
t('#3 static, 3-array and two arguments', fn()=>Closure::fromCallable(['N','pub',"\0N"], true)(1));
