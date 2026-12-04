<?php
namespace Lib;
function lf($a,$b='B'){return "lf:$a:$b";}
function strlen($string,$x=1){return "Lib\\strlen:$string:$x";}
#[\Deprecated("lib")] function old($a=1){return "old:$a";}
class LC{ static function s($a,$b='B'){return "LC::s:$a:$b";} function m($a,$b='B'){return "LC::m:$a:$b";} #[\Deprecated] function dm(){return "dm";} }
function viaCufa($n,$args){return \call_user_func_array($n,$args);}
function viaSpread($n,$args){return $n(...$args);}
function unq($args){return lf(...$args);}
function unqb($args){return strtoupper(...$args);}
function unqs($args){return strlen(...$args);}
function unqp($args){return str_pad(...$args);}
