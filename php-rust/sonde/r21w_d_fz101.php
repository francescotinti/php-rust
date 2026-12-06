<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(){return asp([],func_get_args(),func_num_args(),see());}
 static function s1(){return asp([],func_get_args(),func_num_args(),see());}
 function m2(){return asp([],func_get_args(),func_num_args(),see());}
 static function s2(){return asp([],func_get_args(),func_num_args(),see());}
 function m3(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s3(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m5(?int $a=9,int $b=9,string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s5(?int $a=9,int $b=9,string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
}
function f0(string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(string $a,string ...$r){$this->o=(function(string $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(){return asp([],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(){$this->o=(function(){return asp([],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(){return asp([],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(){$this->o=(function(){return asp([],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(?int $a,...$r){$this->o=(function(?int $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(?int $a=9,int $b=9,string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(?int $a=9,int $b=9,string $c='d',int ...$r){$this->o=(function(?int $a=9,int $b=9,string $c='d',int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $o=new F;$m='m5'; return $o->$m(...['p'=>4.5],...[2],...['zz'=>2,'a'=>1]); });
t(function(){  return (new N1("5.0",...[],...[4.5,null]))->o; });
t(function(){  return f0([7],...[true,"5.0","5.0"]); });
t(function(){  return f2("5.0",...[true,null,2]); });
t(function(){ $f=[new F,'m2']; return $f(...['q'=>[7]],...["x",2,true],...[]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(...[null],...[]); });
t(function(){ $f=[new F,'m2']; return $f(...["5.0",2],...['r'=>2]); });
t(function(){  return (new N4(...[],...['q'=>[7],'r'=>[7]]))->o; });
t(function(){  return F::s1(...[null,"3"],...[true]); });
t(function(){  return (new N2(4.5,...[null,2],...["x"]))->o; });
t(function(){  return F::s2([7],...[[7],null],...[true,'r'=>[7],'q'=>true]); });
t(function(){ $f=[new F,'m1']; return $f(null,...['q'=>true],...[4.5,2,2],...['zz'=>"5.0",'q'=>1]); });
t(function(){  return f1(...['zz'=>null],...['p'=>"x",'q'=>true]); });
t(function(){ $c='F'; return $c::s0(...[]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...["5.0",true,2],...['a'=>"3"]); });
t(function(){ $f=[new F,'m3']; return $f(2,...[true,[7],4.5]); });
t(function(){ $f='f3'; return $f(...['a'=>1,'q'=>"x"],...['a'=>"x"]); });
t(function(){ $f=[new F,'m5']; return $f("5.0",...[1]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...["5.0","x"]); });
t(function(){ $f='f0'; return $f(...['zz'=>"5.0"]); });
t(function(){ $f='f2'; return $f(...['r'=>"3"],...['r'=>"x",'zz'=>"3"],...["x",2]); });
t(function(){  return F::s3(...[1],...['r'=>1,'p'=>true,'q'=>2],...[true,4.5,4.5]); });
t(function(){  return (new N3("3",...['zz'=>[7]],...['p'=>[7]]))->o; });
t(function(){ $f=[new F,'m0']; return $f("5.0",...['a'=>null],...[null,1]); });
t(function(){ $f=[new F,'m2']; return $f(...['zz'=>1],...[2]); });
t(function(){  return (new F)->m0(...['p'=>"3",'r'=>[7]],...['a'=>"5.0",'zz'=>"x"]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...["x","3"],...['zz'=>null,'q'=>"5.0"],...['p'=>"3",'zz'=>true]); });
t(function(){  return (new F)->m3(...['q'=>"3",'a'=>true,'zz'=>1]); });
t(function(){  return (new N2(...[4.5,"3"],...['p'=>"x"],...[]))->o; });
t(function(){ $f='f0'; return $f(...["x"],...['q'=>2],...['q'=>null,'p'=>"x",'a'=>null]); });
t(function(){  return (new N5("x",...[[7]],...[4.5,'b'=>true],...['q'=>"3"]))->o; });
t(function(){ $o=new F;$m='m5'; return $o->$m(...['p'=>"x",'a'=>[7]],...["5.0"],...[2]); });
t(function(){  return (new N0(...[null,2,"5.0"],...['q'=>true,'r'=>true],...['q'=>[7]]))->o; });
t(function(){  return (new N2(...[4.5],...['q'=>null]))->o; });
t(function(){ $c='F'; return $c::s3(null,...[],...[null,'a'=>null]); });
t(function(){  return (new F)->m2(...[true],...[true],...[[7],2]); });
t(function(){  return f5(null,...["5.0",[7],"5.0"],...["3"],...['b'=>"5.0"]); });
t(function(){  return (new N1(...['p'=>1,'r'=>"5.0"]))->o; });
t(function(){  return F::s4(...[null,2,[7]],...[2,[7],null],...['q'=>4.5]); });
t(function(){ $f='f1'; return $f(...['r'=>1]); });
