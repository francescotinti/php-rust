<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",$e->getMessage(),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n";}}
class F{ static function s($a,$b){return [$a,$b];} function m($a,$b){return [$a,$b];} function __construct($a=1,$b=2){} }
class G{ function __construct($a,$b){} }
function f($a,$b){return [$a,$b];}
t(fn()=>F::s(...['b'=>1],...['b'=>2]));
t(fn()=>(new F)->m(...['b'=>1],...['b'=>2]));
t(fn()=>new G(...['b'=>1],...['b'=>2]));
t(fn()=>F::s(...['a'=>1],...['a'=>2]));
t(fn()=>(new F)->m(...['a'=>1],...['a'=>2]));
t(fn()=>new G(...['a'=>1],...['a'=>2]));
t(fn()=>f(...['b'=>1],...['b'=>2]));
t(fn()=>f(...['a'=>1],...['a'=>2]));
t(function(){$f='f';return $f(...['b'=>1],...['b'=>2]);});
t(function(){$f='f';return $f(...['a'=>1],...['a'=>2]);});
t(function(){$f=[new F,'m'];return $f(...['b'=>1],...['b'=>2]);});
t(fn()=>F::s(...['a'=>1,'b'=>1],...['b'=>2]));
t(fn()=>F::s(...['b'=>1]));
t(fn()=>F::s(...['a'=>1]));
t(fn()=>(new F)->m(...['b'=>1]));
t(fn()=>new G(...['b'=>1]));
