<?php
function g($a,$b){yield 1;}
function f($a,$b){return 1;}
function ft(int $a,$b=1){return 1;}
function fr(&$a,&...$r){return 1;}
class K{function gm($a,$b){yield 1;} static function gs($a,$b){yield 1;} function m($a,$b){return 1;} function __invoke($a,$b){yield 1;}}
#[\Deprecated("x")] function dp(){return 1;}
set_error_handler(function($n,$s,$f,$l){throw new ErrorException($s,0,$n,$f,$l);});dp();
