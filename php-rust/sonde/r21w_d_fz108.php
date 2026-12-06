<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(array $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s1(array $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m2(int|string $a=9,int|string $b=9,int|string $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s2(int|string $a=9,int|string $b=9,int|string $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m3(){return asp([],func_get_args(),func_num_args(),see());}
 static function s3(){return asp([],func_get_args(),func_num_args(),see());}
 function m4(string $a='d',int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 static function s4(string $a='d',int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 function m5(int|string $a,int|string $b,array $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s5(int|string $a,int|string $b,array $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
}
function f0($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct($a,...$r){$this->o=(function($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(array $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(array $a,string ...$r){$this->o=(function(array $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(int|string $a=9,int|string $b=9,int|string $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(int|string $a=9,int|string $b=9,int|string $c=9){$this->o=(function(int|string $a=9,int|string $b=9,int|string $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(){return asp([],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(){$this->o=(function(){return asp([],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(string $a='d',int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(string $a='d',int $b=9){$this->o=(function(string $a='d',int $b=9){return asp([$a,$b],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(int|string $a,int|string $b,array $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(int|string $a,int|string $b,array $c){$this->o=(function(int|string $a,int|string $b,array $c){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return F::s4(...[],...["x"]); });
t(function(){  return F::s0(...['r'=>"5.0",'p'=>true,'a'=>4.5],...[],...[]); });
t(function(){  return (new F)->m3(...['r'=>"x",'p'=>1],...[1]); });
t(function(){  return (new F)->m2("3",...['p'=>"3",'c'=>null]); });
t(function(){ $f='f3'; return $f(...["5.0"]); });
t(function(){  return (new N2(...["5.0",'b'=>4.5]))->o; });
t(function(){ $f=[new F,'m3']; return $f(...[[7],null,null],...["3","5.0","x"],...[[7]]); });
t(function(){ $f='f4'; return $f(...["5.0"],...['b'=>"3",'a'=>"3"]); });
t(function(){  return f2(...[true]); });
t(function(){  return f3(...['p'=>4.5],...['q'=>4.5,'p'=>"5.0"],...["3",true,2]); });
t(function(){  return (new F)->m4(...[1,true]); });
t(function(){  return (new F)->m0(...['p'=>true,'zz'=>null]); });
t(function(){  return (new N1(4.5,...['q'=>"5.0"],...[2,[7],2]))->o; });
t(function(){  return f0(4.5,...["x"],...['r'=>2]); });
t(function(){  return F::s0(...[null]); });
t(function(){ $f=[new F,'m2']; return $f(...[2,1]); });
t(function(){  return (new N0(...[null,2]))->o; });
t(function(){  return F::s5(...[[7],"5.0"],...['a'=>1],...['a'=>"5.0"]); });
t(function(){ $f=[new F,'m1']; return $f(...[true],...[1],...['zz'=>"3"]); });
t(function(){  return F::s2("x",...[null,1,'p'=>4.5],...['b'=>"3"]); });
t(function(){ $f='f5'; return $f(...[[7]],...['q'=>"5.0",'p'=>2],...["3"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...['zz'=>true]); });
t(function(){ $o=new F;$m='m3'; return $o->$m("x",...["3",2,"x"],...[1,null,[7]]); });
t(function(){  return F::s2(...[4.5,'c'=>[7]],...['c'=>2,'a'=>"x"]); });
t(function(){  return (new N5(...[1],...[true]))->o; });
t(function(){ $c='F'; return $c::s5(...['c'=>"5.0",'r'=>true],...['a'=>[7]],...[2,true,"5.0"]); });
t(function(){  return f0(...[[7],null],...["5.0"],...['zz'=>4.5,'a'=>2]); });
t(function(){ $o=new F;$m='m3'; return $o->$m("3",...[4.5,"3","x"],...[true,1],...['zz'=>true,'p'=>[7]]); });
t(function(){  return (new N0([7],...['r'=>"5.0",'q'=>[7]],...['r'=>"x"],...[2,'a'=>null]))->o; });
t(function(){ $c='F'; return $c::s5(...[[7],4.5,"5.0"]); });
t(function(){ $f='f3'; return $f(...[2,"3",1],...['zz'=>null,'q'=>2]); });
t(function(){  return F::s3(...[],...['q'=>null,'zz'=>2]); });
t(function(){  return F::s3(...['r'=>4.5]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(true,...['a'=>"3"],...[1],...[2]); });
t(function(){ $f=[new F,'m0']; return $f(...[2]); });
t(function(){ $f='f4'; return $f("x",...['a'=>2],...[2],...['zz'=>null]); });
t(function(){  return F::s5(...['c'=>"x"],...[2,'q'=>2]); });
t(function(){  return (new N3(...["3","3",'r'=>true]))->o; });
t(function(){ $c='F'; return $c::s5(...['zz'=>"x",'b'=>true],...[1]); });
t(function(){  return (new N2(...["x"],...[true,2,true],...['b'=>"5.0",'a'=>"3"]))->o; });
