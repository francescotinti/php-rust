<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1($a=9,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s1($a=9,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m2(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s2(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m3(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s3(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m4($a,$b,int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s4($a,$b,int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m5(?int $a=9,$b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s5(?int $a=9,$b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
}
function f0(int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(int $a=9,...$r){$this->o=(function(int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1($a=9,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct($a=9,int ...$r){$this->o=(function($a=9,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(?int ...$r){$this->o=(function(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(string ...$r){$this->o=(function(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4($a,$b,int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct($a,$b,int $c=9,int ...$r){$this->o=(function($a,$b,int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(?int $a=9,$b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(?int $a=9,$b=9,...$r){$this->o=(function(?int $a=9,$b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $f='f4'; return $f(...["3",'c'=>"3",'a'=>true],...[[7],4.5]); });
t(function(){  return (new N0(...[4.5,"3"]))->o; });
t(function(){  return f2(2,...['p'=>2],...["5.0"]); });
t(function(){ $f=[new F,'m2']; return $f(true,...["3"]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(...['p'=>"5.0",'r'=>"x"],...["x",true,"x"],...['r'=>2,'zz'=>"x"]); });
t(function(){  return (new F)->m4(...[true,null,"3"]); });
t(function(){ $f='f3'; return $f(...[4.5,1,"3"]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(...['r'=>[7]],...[null]); });
t(function(){ $f=[new F,'m0']; return $f(null,...["x","5.0"],...["3",'r'=>"3"],...['a'=>4.5,'zz'=>"x",'q'=>[7]]); });
t(function(){ $f='f3'; return $f(...[2,4.5]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...["3","x","3"]); });
t(function(){ $f='f0'; return $f(null,...[[7],true,null],...['q'=>"5.0"]); });
t(function(){ $c='F'; return $c::s4(...[4.5,4.5],...['b'=>2]); });
t(function(){ $f='f5'; return $f(...[],...[4.5]); });
t(function(){  return f0(2,...['a'=>"3"]); });
t(function(){ $f='f4'; return $f(2,...[4.5],...['q'=>"3",'c'=>"3"]); });
t(function(){  return (new N1(...['zz'=>[7]]))->o; });
t(function(){  return (new F)->m0(...[true,true],...['q'=>4.5]); });
t(function(){ $f='f5'; return $f(...['r'=>"x"],...["5.0"]); });
t(function(){  return (new F)->m5(...[4.5,'a'=>null,'b'=>2]); });
t(function(){ $f=[new F,'m4']; return $f(...["3",null,"5.0"],...['c'=>2],...['q'=>"5.0"]); });
t(function(){ $c='F'; return $c::s5(...['p'=>"5.0",'r'=>"3"],...[[7],2]); });
t(function(){  return F::s1(...['a'=>"5.0"],...[true,null]); });
t(function(){ $f='f5'; return $f(...[2,null]); });
t(function(){ $f=[new F,'m1']; return $f(...[1,true,null]); });
t(function(){  return (new F)->m0(...["5.0"]); });
t(function(){ $c='F'; return $c::s4(...[]); });
t(function(){  return F::s0(...['zz'=>"5.0"],...["5.0"]); });
t(function(){ $f='f4'; return $f(...["5.0"],...['r'=>2,'p'=>true,'a'=>"3"]); });
t(function(){  return f2(...[],...['q'=>"5.0",'p'=>true],...['r'=>true,'zz'=>true]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...[[7],'q'=>null]); });
t(function(){  return f4(...[null]); });
t(function(){ $f='f1'; return $f(...[[7]]); });
t(function(){  return (new N5(...[]))->o; });
t(function(){  return (new N5(...[],...['b'=>"x",'q'=>"5.0"],...[null]))->o; });
t(function(){ $o=new F;$m='m3'; return $o->$m("5.0",...[],...["5.0",'zz'=>true,'q'=>1],...[4.5,"5.0","3"]); });
t(function(){ $f='f3'; return $f(...[[7],1],...[[7],"x"]); });
t(function(){  return (new F)->m0(...['q'=>"5.0",'a'=>"3"],...[1,"3"],...["x",'a'=>1,'zz'=>null]); });
t(function(){  return f0(...[1,1],...['q'=>[7]],...["5.0",[7],true]); });
t(function(){ $f=[new F,'m2']; return $f(4.5,...['q'=>null,'zz'=>true],...[null]); });
