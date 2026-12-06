<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
 static function s0(int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
 function m1(float $a,$b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s1(float $a,$b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m3(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s3(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m4(int $a,?int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 static function s4(int $a,?int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 function m5(string $a='d',string $b='d',?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s5(string $a='d',string $b='d',?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
}
function f0(int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(int $a=9){$this->o=(function(int $a=9){return asp([$a],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(float $a,$b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(float $a,$b,...$r){$this->o=(function(float $a,$b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(?int $a,...$r){$this->o=(function(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(int $a,?int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(int $a,?int $b=9){$this->o=(function(int $a,?int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(string $a='d',string $b='d',?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(string $a='d',string $b='d',?int $c=9,...$r){$this->o=(function(string $a='d',string $b='d',?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $f=[new F,'m1']; return $f(...['zz'=>1,'a'=>true],...[[7]]); });
t(function(){  return F::s1("3",...['a'=>2]); });
t(function(){  return (new N4(...['b'=>"x",'a'=>[7]],...['zz'=>2,'b'=>4.5],...[1,'p'=>"x"]))->o; });
t(function(){ $f=[new F,'m1']; return $f(...[1,"x"]); });
t(function(){ $c='F'; return $c::s2(...['zz'=>1],...['q'=>true,'r'=>[7]]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(4.5,...['a'=>"3",'p'=>2],...[true,null,true],...['a'=>true,'b'=>true,'p'=>4.5]); });
t(function(){  return (new N4(...[[7],true,[7]]))->o; });
t(function(){  return (new N1(1,...['a'=>4.5,'b'=>null],...['q'=>1],...['p'=>[7]]))->o; });
t(function(){ $f=[new F,'m3']; return $f(2,...["3"],...['q'=>"x"],...['a'=>2]); });
t(function(){  return F::s1(...[[7],"x",4.5],...["3",'zz'=>null],...[[7],'zz'=>"3"]); });
t(function(){ $f=[new F,'m4']; return $f(...["5.0",1],...['q'=>"x"]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(...[]); });
t(function(){ $f=[new F,'m5']; return $f([7],...[null],...[1,2]); });
t(function(){ $c='F'; return $c::s1("x",...['b'=>"3",'r'=>[7]],...[4.5,1,2],...[2,"3",4.5]); });
t(function(){ $f='f2'; return $f(...['p'=>null,'r'=>"5.0"],...['zz'=>1,'r'=>"3",'q'=>null],...[[7],'p'=>[7]]); });
t(function(){  return (new F)->m4(...['b'=>"5.0"],...['b'=>null]); });
t(function(){  return F::s2("3",...['p'=>[7],'r'=>2],...[4.5],...['p'=>4.5,'zz'=>2]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...[4.5],...[true]); });
t(function(){  return (new N0("x",...['r'=>null,'a'=>"3"],...['q'=>"3"],...["3"]))->o; });
t(function(){ $f=[new F,'m1']; return $f(1,...[[7],"x",2],...[true]); });
t(function(){ $f='f2'; return $f(null,...['r'=>1]); });
t(function(){ $f=[new F,'m5']; return $f("5.0",...[true,1],...['a'=>4.5]); });
t(function(){  return f2(...["5.0","x","5.0"]); });
t(function(){ $c='F'; return $c::s2(...['zz'=>"5.0"]); });
t(function(){ $f=[new F,'m3']; return $f(...['r'=>[7],'p'=>1],...["5.0",'zz'=>"x"]); });
t(function(){  return (new N4(...['b'=>4.5]))->o; });
t(function(){ $f=[new F,'m0']; return $f(...[]); });
t(function(){  return F::s3(...[4.5,'a'=>"5.0"]); });
t(function(){ $f=[new F,'m0']; return $f(...[2],...[2]); });
t(function(){ $c='F'; return $c::s4("3",...['p'=>4.5],...['r'=>true],...[true,'p'=>true,'b'=>1]); });
t(function(){  return f2(...[2,true],...[true]); });
t(function(){  return (new N4(...[4.5],...[1],...[2]))->o; });
t(function(){  return F::s4(...["3"],...['a'=>"5.0"],...['b'=>2]); });
t(function(){ $c='F'; return $c::s0(4.5,...[[7],2,4.5],...["3",null,"x"],...['q'=>4.5,'a'=>"5.0"]); });
t(function(){ $f=[new F,'m4']; return $f(true,...[2],...['a'=>"x",'p'=>"x"]); });
t(function(){  return (new F)->m3(2,...['zz'=>[7]]); });
t(function(){  return F::s3(2,...[[7],"x",null],...[[7],"5.0"]); });
t(function(){  return f2("x",...['zz'=>[7],'r'=>4.5],...['p'=>1,'r'=>true]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...["x",true],...[1],...[]); });
t(function(){ $f='f0'; return $f(...['q'=>null,'a'=>4.5]); });
