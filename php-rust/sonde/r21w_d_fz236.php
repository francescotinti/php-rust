<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(int|string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(int|string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s1(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m2($a,int $b=9,?int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s2($a,int $b=9,?int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m3(float $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s3(float $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m4($a,?int $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s4($a,?int $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m5($a,int|string $b,float $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s5($a,int|string $b,float $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
}
function f0(int|string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(int|string $a,string ...$r){$this->o=(function(int|string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(?int ...$r){$this->o=(function(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2($a,int $b=9,?int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct($a,int $b=9,?int ...$r){$this->o=(function($a,int $b=9,?int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(float $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(float $a,float $b,...$r){$this->o=(function(float $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4($a,?int $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct($a,?int $b,int ...$r){$this->o=(function($a,?int $b,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5($a,int|string $b,float $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct($a,int|string $b,float $c){$this->o=(function($a,int|string $b,float $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $c='F'; return $c::s0(1,...['zz'=>true]); });
t(function(){ $f=[new F,'m3']; return $f(...['q'=>2,'b'=>[7]]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(4.5,...["x",1,"x"]); });
t(function(){ $f=[new F,'m1']; return $f(...["3"]); });
t(function(){  return F::s0(...['p'=>2,'a'=>4.5,'q'=>"x"]); });
t(function(){ $o=new F;$m='m3'; return $o->$m("x",...["x"],...[[7]]); });
t(function(){  return (new F)->m2(...[1,null,1],...[true]); });
t(function(){  return F::s2(...['zz'=>"5.0"]); });
t(function(){ $f='f2'; return $f(...['zz'=>"3",'a'=>null],...['a'=>"x",'r'=>"x"],...['r'=>4.5]); });
t(function(){  return (new F)->m1(...["5.0"],...[[7],'q'=>2],...['zz'=>4.5]); });
t(function(){  return F::s4(...["5.0","x",2],...['a'=>null]); });
t(function(){  return F::s4(...['r'=>4.5,'q'=>"3"]); });
t(function(){ $c='F'; return $c::s0([7],...[[7],[7]],...["x"],...['a'=>"5.0",'p'=>[7]]); });
t(function(){ $c='F'; return $c::s5(...[1,'r'=>4.5,'zz'=>null],...[2]); });
t(function(){ $f=[new F,'m2']; return $f(...["3"]); });
t(function(){ $c='F'; return $c::s3(...['zz'=>4.5]); });
t(function(){ $f='f4'; return $f(...[1]); });
t(function(){  return F::s1(...['p'=>"5.0"]); });
t(function(){  return f2(4.5,...[true]); });
t(function(){ $c='F'; return $c::s0(...[2],...[true,null,2]); });
t(function(){  return F::s2(...[2,'a'=>1]); });
t(function(){  return f4(...['a'=>"5.0"]); });
t(function(){ $f=[new F,'m5']; return $f(...[true]); });
t(function(){ $c='F'; return $c::s2(...['a'=>[7],'zz'=>2]); });
t(function(){ $f=[new F,'m3']; return $f(...["x",2],...['b'=>null],...[true,'q'=>2]); });
t(function(){  return (new N0(...['zz'=>2,'r'=>4.5],...[true],...[4.5,"3"]))->o; });
t(function(){ $o=new F;$m='m0'; return $o->$m(...["3",[7],1],...[null,4.5,[7]]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...[true],...['r'=>2,'a'=>true],...['zz'=>2,'b'=>true]); });
t(function(){ $c='F'; return $c::s5(...['a'=>true]); });
t(function(){  return f3(...[4.5,true,4.5],...["5.0",2,"5.0"]); });
t(function(){  return (new N0(...['a'=>null,'q'=>4.5]))->o; });
t(function(){  return F::s3(1,...['r'=>4.5,'p'=>"x"],...['b'=>"x"],...["3"]); });
t(function(){  return (new N3(...['a'=>"x"],...[4.5,"5.0"],...["x"]))->o; });
t(function(){  return f5(...['a'=>null,'q'=>4.5],...[true,true]); });
t(function(){ $f=[new F,'m0']; return $f(...['p'=>2]); });
t(function(){ $f='f1'; return $f(1,...[1],...['zz'=>2,'q'=>2],...[[7],1]); });
t(function(){  return F::s5(...[[7]],...["3"]); });
t(function(){  return (new F)->m1("3",...['q'=>"3"]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...[1,4.5,2],...[1,true]); });
t(function(){  return (new F)->m4(...['a'=>4.5],...["5.0","3"]); });
