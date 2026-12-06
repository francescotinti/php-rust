<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){echo "#$n E ",get_class($e),": ",$e->getMessage(),"\n";}}
function o($a,$b,$r){return ['a'=>$a,'b'=>$b,'r'=>$r];}
class F{ function m($a=9,$b=9,...$r){return o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];}
 static function s($a=9,$b=9,...$r){return o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];}
 public $o; function __construct($a=9,$b=9,...$r){$this->o=o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];} }
function f($a=9,$b=9,...$r){return o($a,$b,$r)+['fna'=>func_num_args(),'fga'=>func_get_args()];}
t(fn()=>(new F)->m(...['b'=>4],...[1,'zz'=>2]));
t(fn()=>F::s(...['b'=>4],...[1,'zz'=>2]));
t(fn()=>(new F(...['b'=>4],...[1,'zz'=>2]))->o);
t(function(){$o=new F;$m='m';return $o->$m(...['b'=>4],...[1,'zz'=>2]);});
t(function(){$c='F';return $c::s(...['b'=>4,'zz'=>2],...[1]);});
t(fn()=>(new F)->m(...['b'=>4],...[1]));
t(fn()=>F::s(...['b'=>4],...[1]));
t(function(){$f='f';return $f(...['b'=>4],...[1,'zz'=>2]);});
t(function(){$f=[new F,'m'];return $f(...['b'=>4],...[1,'zz'=>2]);});
t(fn()=>f(...['b'=>4],...[1,'zz'=>2]));
