<?php
function g($a,$b){yield 1;}
function f($a,$b){return 1;}
function ft(int $a,$b=1){return 1;}
function fr(&$a,&...$r){return 1;}
class K{function gm($a,$b){yield 1;} static function gs($a,$b){yield 1;} function m($a,$b){return 1;} function __invoke($a,$b){yield 1;}}
#[\Deprecated("x")] function dp(){return 1;}
try{g(1);}catch(ArgumentCountError $e){echo $e->getLine(),"|",$e->getFile()===__FILE__?'same':'diff',"|",$e->getTrace()[0]['line']??'-',"\n";} echo (string)(function(){try{g(1);}catch(Error $e){return $e->getLine();}})(),"\n";
