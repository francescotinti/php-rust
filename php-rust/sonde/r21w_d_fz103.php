<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(?int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(?int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(int|string $a=9,array $b=[],int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s1(int|string $a=9,array $b=[],int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m2($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s2($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m3(array $a=[]){return asp([$a],func_get_args(),func_num_args(),see());}
 static function s3(array $a=[]){return asp([$a],func_get_args(),func_num_args(),see());}
 function m4(?int $a,int|string $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 static function s4(?int $a,int|string $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 function m5(?int $a,int|string $b){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 static function s5(?int $a,int|string $b){return asp([$a,$b],func_get_args(),func_num_args(),see());}
}
function f0(?int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(?int $a=9,...$r){$this->o=(function(?int $a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(int|string $a=9,array $b=[],int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(int|string $a=9,array $b=[],int ...$r){$this->o=(function(int|string $a=9,array $b=[],int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct($a,int ...$r){$this->o=(function($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(array $a=[]){return asp([$a],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(array $a=[]){$this->o=(function(array $a=[]){return asp([$a],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(?int $a,int|string $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(?int $a,int|string $b=9){$this->o=(function(?int $a,int|string $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(?int $a,int|string $b){return asp([$a,$b],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(?int $a,int|string $b){$this->o=(function(?int $a,int|string $b){return asp([$a,$b],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return f3(...[null,4.5,[7]],...[],...["5.0"]); });
t(function(){ $o=new F;$m='m5'; return $o->$m("5.0",...[4.5,null,"5.0"],...[null],...[]); });
t(function(){ $f=[new F,'m5']; return $f("5.0",...["3",true,"x"]); });
t(function(){  return f1(...[],...['b'=>"x",'zz'=>4.5]); });
t(function(){  return F::s3(...[1,"5.0",2],...['a'=>"5.0",'r'=>"3"],...[null,2]); });
t(function(){  return f3(...[[7]],...['r'=>1],...['r'=>1,'zz'=>null]); });
t(function(){  return (new F)->m1(...[4.5,"5.0",true]); });
t(function(){ $f=[new F,'m4']; return $f(...[true,"5.0",null]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...[[7],"3","x"],...['a'=>[7],'r'=>"5.0"]); });
t(function(){ $c='F'; return $c::s1(...['q'=>null]); });
t(function(){ $f=[new F,'m0']; return $f(...[],...['q'=>4.5,'a'=>true]); });
t(function(){ $f='f4'; return $f(1,...["3","3","3"]); });
t(function(){  return F::s0(...["x",[7]],...['p'=>true,'q'=>"5.0"]); });
t(function(){ $f='f3'; return $f(...['a'=>"5.0"],...[4.5,"3",1]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(true,...[],...['p'=>4.5]); });
t(function(){  return (new N2(...[4.5,'q'=>"x"],...[],...[]))->o; });
t(function(){  return (new N5([7],...[1],...[2,'a'=>[7]],...[]))->o; });
t(function(){  return F::s2(...[true],...[],...[2]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(...["3",[7]],...[]); });
t(function(){ $f='f2'; return $f(...[2,'r'=>"3"],...["5.0",true,"x"]); });
t(function(){ $f=[new F,'m2']; return $f(true,...[null],...[2,true,2],...["x",null,4.5]); });
t(function(){  return F::s4(...['r'=>"x",'a'=>"3"],...[null]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...["5.0"],...['zz'=>2],...[true,1]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(...['a'=>"5.0"]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(...['r'=>null]); });
t(function(){  return (new N1(...[null]))->o; });
t(function(){  return (new F)->m4(...[4.5],...['b'=>"x",'r'=>4.5],...[]); });
t(function(){ $f=[new F,'m3']; return $f(...[true]); });
t(function(){  return (new F)->m3("x",...[2,"x",1],...[true,"5.0"]); });
t(function(){  return f1(...[2,[7],4.5],...['p'=>4.5]); });
t(function(){  return (new F)->m1(...[null,'zz'=>"x"],...['a'=>[7],'zz'=>1],...[2,'p'=>null]); });
t(function(){ $f='f4'; return $f(1,...[1],...[null,1]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(4.5,...['zz'=>"x",'a'=>1]); });
t(function(){  return f4("5.0",...['zz'=>"5.0"],...[4.5,'a'=>"3"]); });
t(function(){  return (new N5(...['p'=>"x"],...[null],...["x","x","x"]))->o; });
t(function(){  return F::s4(...[],...["x","5.0",'zz'=>"5.0"]); });
t(function(){ $f='f1'; return $f(true,...[],...['b'=>[7],'a'=>2,'zz'=>4.5]); });
t(function(){  return f5(2,...[4.5,4.5,"5.0"],...['a'=>"x",'q'=>"5.0"]); });
t(function(){  return (new N3(...["5.0",1]))->o; });
t(function(){  return (new F)->m4(...['a'=>1,'b'=>"3"],...["3","3"]); });
