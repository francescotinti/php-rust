<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
 static function s0(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
 function m1($a,float $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s1($a,float $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m3(){return asp([],func_get_args(),func_num_args(),see());}
 static function s3(){return asp([],func_get_args(),func_num_args(),see());}
 function m4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m5(int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s5(int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
}
function f0(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(?int $a=9){$this->o=(function(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1($a,float $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct($a,float $b,int ...$r){$this->o=(function($a,float $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(){return asp([],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(){$this->o=(function(){return asp([],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(int $a,...$r){$this->o=(function(int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return F::s1("x",...[[7],2]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...['p'=>"5.0"]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(4.5,...[2,'r'=>[7],'zz'=>null],...[1],...['p'=>null]); });
t(function(){ $o=new F;$m='m5'; return $o->$m("3",...[true,[7]]); });
t(function(){ $f=[new F,'m3']; return $f(...['r'=>1,'zz'=>[7]]); });
t(function(){ $f=[new F,'m4']; return $f(4.5,...[4.5],...['q'=>true,'zz'=>"5.0"],...[true]); });
t(function(){ $c='F'; return $c::s0(...['r'=>null,'p'=>[7],'a'=>1],...['zz'=>"x",'q'=>true],...["x",2]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...['zz'=>[7],'r'=>1]); });
t(function(){  return F::s5("x",...['r'=>4.5,'zz'=>4.5],...['a'=>1],...['a'=>2]); });
t(function(){  return (new N4("3",...[4.5],...['q'=>1,'p'=>"5.0"],...["3"]))->o; });
t(function(){  return F::s0(...[],...['p'=>[7]]); });
t(function(){  return (new N1("5.0",...[1,"3"],...[]))->o; });
t(function(){ $o=new F;$m='m1'; return $o->$m(null,...[1]); });
t(function(){  return f1(2,...["5.0","5.0"]); });
t(function(){  return (new N1(...['r'=>[7],'b'=>4.5],...['q'=>null,'r'=>"x",'p'=>"5.0"]))->o; });
t(function(){  return (new F)->m4(...['p'=>true,'zz'=>4.5]); });
t(function(){  return (new N2(4.5,...["5.0","x"],...["3","5.0"]))->o; });
t(function(){ $f=[new F,'m4']; return $f("5.0",...[[7]],...['zz'=>"3"]); });
t(function(){  return f3(...[2,4.5,2],...['p'=>null],...[]); });
t(function(){ $f='f4'; return $f(...[true,1],...['r'=>"x",'zz'=>4.5],...[2,[7]]); });
t(function(){  return F::s0(...[null],...['p'=>[7]]); });
t(function(){  return F::s3("x",...['q'=>[7]],...["5.0",[7],2]); });
t(function(){  return F::s0(...["x",1],...['p'=>"5.0"]); });
t(function(){ $f='f2'; return $f(...['zz'=>null]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...['p'=>null],...[true]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(4.5,...[],...[[7],[7]],...['r'=>"3"]); });
t(function(){ $f=[new F,'m3']; return $f([7],...[2],...[],...['r'=>"5.0"]); });
t(function(){ $f='f4'; return $f(...['r'=>2,'zz'=>1]); });
t(function(){  return F::s4("5.0",...['p'=>null,'r'=>2,'zz'=>"3"]); });
t(function(){  return f5("x",...['q'=>"5.0"],...["3"],...['a'=>"5.0",'zz'=>4.5,'p'=>"3"]); });
t(function(){ $c='F'; return $c::s2([7],...['q'=>"3",'p'=>1],...["3","5.0"],...['zz'=>true]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...["5.0","3"],...[4.5,true,2],...['zz'=>"x",'p'=>null]); });
t(function(){  return f5(...['r'=>1]); });
t(function(){ $f='f5'; return $f(...['a'=>2]); });
t(function(){ $f=[new F,'m4']; return $f(...["5.0"]); });
t(function(){  return (new F)->m1(...["5.0"]); });
t(function(){ $f='f3'; return $f(...["x",null],...['p'=>[7],'zz'=>"x"],...['zz'=>[7]]); });
t(function(){ $f=[new F,'m4']; return $f(...["3",4.5,'r'=>1],...[2,"5.0","x"]); });
t(function(){ $c='F'; return $c::s1(...[1,2,1],...[]); });
t(function(){ $c='F'; return $c::s5(...[true,"5.0"],...['a'=>"5.0",'r'=>"x"],...["3",4.5,[7]]); });
