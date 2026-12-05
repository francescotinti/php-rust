<?php
function uf(&$a,$b,$c=0){$a=5;return [$a,$b,$c];}
function ug(int &$a,string $b,&...$r){return [$a,$b,count($r)];}
class K{function __construct(public $z=0){} function m(&$a,$b,$c=0){$a=6;return [$a,$b,$c];} static function s(&$a,$b,$c=0){$a=7;return [$a,$b,$c];} function __invoke(&$a,$b){return [$a,$b];}}
class C2{function __construct(&$a,$b,$c=0){$a=8;}}
$cl=function(&$a,$b,$c=0){$a=9;return [$a,$b,$c];};
call_user_func_array("uf",["c"=>1,"a"=>1]);
