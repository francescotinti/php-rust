<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(int $a=9,string $b='d',string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s1(int $a=9,string $b='d',string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m2(array $a=[],...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s2(array $a=[],...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m3(float $a=1.5,$b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s3(float $a=1.5,$b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m4(array $a=[],$b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 static function s4(array $a=[],$b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 function m5(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s5(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
}
function f0(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(?int $a,...$r){$this->o=(function(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(int $a=9,string $b='d',string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(int $a=9,string $b='d',string $c='d',int ...$r){$this->o=(function(int $a=9,string $b='d',string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(array $a=[],...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(array $a=[],...$r){$this->o=(function(array $a=[],...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(float $a=1.5,$b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(float $a=1.5,$b=9,array $c=[]){$this->o=(function(float $a=1.5,$b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(array $a=[],$b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(array $a=[],$b=9){$this->o=(function(array $a=[],$b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $c='F'; return $c::s5(null,...[4.5,null],...[4.5,[7],1]); });
t(function(){  return (new F)->m0(...[2,"5.0"],...['a'=>2],...['p'=>2]); });
t(function(){ $c='F'; return $c::s3(...['b'=>null],...[4.5,"3"]); });
t(function(){ $f='f4'; return $f(...[true],...['p'=>[7]]); });
t(function(){  return (new N5(...["5.0"],...[1,"x"]))->o; });
t(function(){ $f='f5'; return $f(1,...['p'=>"5.0"],...['p'=>"x"]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(true,...[4.5,[7],null],...['b'=>2]); });
t(function(){ $c='F'; return $c::s0(2,...[]); });
t(function(){ $f=[new F,'m2']; return $f(...['a'=>[7],'q'=>1],...[2,4.5],...['a'=>2]); });
t(function(){  return f4("5.0",...[],...['p'=>1,'q'=>"3"]); });
t(function(){ $f='f3'; return $f(...[null,null],...[]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['c'=>4.5,'a'=>null],...[null,"x"]); });
t(function(){  return f3("5.0",...[2,[7],true],...['c'=>4.5,'b'=>2,'r'=>"3"]); });
t(function(){ $f=[new F,'m5']; return $f(...['p'=>1,'q'=>1]); });
t(function(){  return (new N1(...[4.5],...["3"],...[]))->o; });
t(function(){ $f='f5'; return $f(...[]); });
t(function(){  return F::s4(...['zz'=>4.5,'a'=>2],...[2,'b'=>2]); });
t(function(){ $f=[new F,'m0']; return $f(...['p'=>"3",'a'=>true],...['a'=>[7]]); });
t(function(){  return (new F)->m3(...['r'=>"3",'q'=>2]); });
t(function(){ $f=[new F,'m4']; return $f(null,...['r'=>null]); });
t(function(){  return f2(...[],...["3"]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['a'=>4.5],...[4.5,'zz'=>1]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(4.5,...['zz'=>4.5,'a'=>4.5]); });
t(function(){  return F::s0(...['r'=>1],...[[7],'a'=>true]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...[1],...[2,true,[7]]); });
t(function(){  return (new F)->m0(...['a'=>true]); });
t(function(){  return F::s0(true,...["5.0",'a'=>"x"],...["3",null,true],...['q'=>2]); });
t(function(){ $f='f1'; return $f(null,...['a'=>"3",'c'=>"5.0"],...[true],...['b'=>"3",'a'=>2]); });
t(function(){ $c='F'; return $c::s1(null,...['c'=>"5.0",'a'=>2]); });
t(function(){  return F::s0("5.0",...[null],...[true,'q'=>2]); });
t(function(){ $f='f0'; return $f(...['r'=>"5.0",'zz'=>[7],'a'=>true],...[2,'r'=>"3",'q'=>"x"],...[null,"x","5.0"]); });
t(function(){  return f4([7],...[null,"5.0"],...['q'=>true,'r'=>[7],'b'=>1],...['b'=>[7],'r'=>true]); });
t(function(){ $f=[new F,'m1']; return $f(4.5,...[2],...['a'=>"5.0"]); });
t(function(){ $f=[new F,'m5']; return $f(1,...["x",'r'=>true],...[[7],'p'=>[7]]); });
t(function(){  return (new N3("x",...["5.0",true,2]))->o; });
t(function(){ $o=new F;$m='m0'; return $o->$m(...[1],...[1,4.5,1]); });
t(function(){  return (new N3(...[[7],[7]],...[4.5,'c'=>2,'p'=>[7]],...[true,2,"x"]))->o; });
t(function(){ $f=[new F,'m2']; return $f("3",...['a'=>"5.0"],...[2],...["x"]); });
t(function(){ $c='F'; return $c::s0(...['p'=>"x"]); });
t(function(){ $c='F'; return $c::s2(...[2],...[2,"x"],...["5.0",true]); });
