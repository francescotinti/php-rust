<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(float $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(float $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s1(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m2(?int $a,int|string $b=9,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s2(?int $a,int|string $b=9,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m3(float $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s3(float $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m4(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s4(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m5(int $a,array $b=[],string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s5(int $a,array $b=[],string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
}
function f0(float $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(float $a,...$r){$this->o=(function(float $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(?int ...$r){$this->o=(function(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(?int $a,int|string $b=9,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(?int $a,int|string $b=9,float $c=1.5){$this->o=(function(?int $a,int|string $b=9,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(float $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(float $a,string ...$r){$this->o=(function(float $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(string ...$r){$this->o=(function(string ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(int $a,array $b=[],string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(int $a,array $b=[],string $c='d'){$this->o=(function(int $a,array $b=[],string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return (new N0(...['p'=>"3"]))->o; });
t(function(){ $c='F'; return $c::s1(true,...['q'=>2],...[2,"3",1]); });
t(function(){  return f0(...['q'=>4.5],...['r'=>1],...[true,4.5,null]); });
t(function(){  return F::s2(...[null,1]); });
t(function(){ $o=new F;$m='m5'; return $o->$m([7],...['q'=>4.5],...['p'=>[7],'a'=>"x",'b'=>[7]]); });
t(function(){ $f=[new F,'m1']; return $f(1,...['zz'=>true,'p'=>"5.0"],...['r'=>null,'q'=>2],...["3",null]); });
t(function(){ $f='f4'; return $f(...['zz'=>null],...['q'=>"x"]); });
t(function(){  return F::s2(1,...['r'=>[7],'a'=>true]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...[],...["x"],...[2]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...[],...['zz'=>[7]]); });
t(function(){  return F::s4(true,...['q'=>[7]],...["3",2],...[null,1,1]); });
t(function(){  return F::s2(...['a'=>"3"]); });
t(function(){ $f='f5'; return $f(...["5.0",4.5,4.5],...['a'=>1],...['q'=>"x"]); });
t(function(){  return f3(...[1,"x"]); });
t(function(){ $f='f0'; return $f(...['a'=>"x",'p'=>true],...['p'=>null],...[[7]]); });
t(function(){  return f5(...[]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['r'=>"5.0",'p'=>null,'q'=>[7]],...[[7],null,"x"],...['r'=>"5.0",'q'=>"3"]); });
t(function(){ $f=[new F,'m1']; return $f(...['r'=>[7],'zz'=>"3"],...[],...['p'=>"3"]); });
t(function(){ $f='f1'; return $f(...['zz'=>4.5],...["x"]); });
t(function(){  return F::s5("5.0",...[],...[],...['b'=>[7]]); });
t(function(){ $c='F'; return $c::s4(2,...['q'=>"x"],...['r'=>"5.0",'p'=>1],...['q'=>true]); });
t(function(){ $o=new F;$m='m1'; return $o->$m([7],...['q'=>"3"],...[null,'q'=>4.5],...['p'=>"5.0",'r'=>null]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(...[4.5]); });
t(function(){  return f2(...[2]); });
t(function(){ $f=[new F,'m1']; return $f(4.5,...['p'=>"3"],...['r'=>4.5,'p'=>4.5]); });
t(function(){  return (new F)->m5(...[true],...['r'=>"5.0",'q'=>4.5],...['a'=>"3",'b'=>"x"]); });
t(function(){  return (new F)->m2(...[],...['c'=>null,'p'=>"3"]); });
t(function(){  return (new F)->m0(...['p'=>[7]],...['r'=>"x"],...['a'=>null,'q'=>"5.0"]); });
t(function(){ $c='F'; return $c::s1(...['p'=>"5.0"]); });
t(function(){  return (new N4([7],...[true,true,[7]],...[4.5,4.5,4.5],...[null]))->o; });
t(function(){ $c='F'; return $c::s2(1,...[],...['zz'=>1,'c'=>1,'a'=>null],...[4.5]); });
t(function(){ $f='f5'; return $f(1,...[2],...["5.0"],...["5.0"]); });
t(function(){ $f='f4'; return $f("x",...[4.5]); });
t(function(){  return (new N5(...['zz'=>2],...[]))->o; });
t(function(){ $f='f2'; return $f(...["5.0","5.0",1],...[[7],1]); });
t(function(){ $f=[new F,'m4']; return $f(...['p'=>"3"],...[[7],'zz'=>true]); });
t(function(){ $c='F'; return $c::s3(...["x",4.5,1]); });
t(function(){  return f0(...["3",true]); });
t(function(){ $f='f0'; return $f("x",...['r'=>null]); });
t(function(){ $c='F'; return $c::s1(2,...['zz'=>true],...[4.5,true],...[4.5]); });
