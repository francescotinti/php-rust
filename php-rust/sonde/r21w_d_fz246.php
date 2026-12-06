<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
 static function s0(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
 function m1(?int $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s1(?int $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m2(string $a='d',array $b=[],...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s2(string $a='d',array $b=[],...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m3(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s3(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m4(float $a,array $b=[],array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s4(float $a,array $b=[],array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m5(string $a='d',int|string $b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s5(string $a='d',int|string $b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
}
function f0(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(?int $a=9){$this->o=(function(?int $a=9){return asp([$a],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(?int $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(?int $a,string ...$r){$this->o=(function(?int $a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(string $a='d',array $b=[],...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(string $a='d',array $b=[],...$r){$this->o=(function(string $a='d',array $b=[],...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(float $a,array $b=[],array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(float $a,array $b=[],array $c=[]){$this->o=(function(float $a,array $b=[],array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(string $a='d',int|string $b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(string $a='d',int|string $b=9,array $c=[]){$this->o=(function(string $a='d',int|string $b=9,array $c=[]){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $f=[new F,'m1']; return $f(...["x","5.0"],...["3",[7]]); });
t(function(){ $f=[new F,'m5']; return $f(...['a'=>[7],'q'=>true],...[],...[]); });
t(function(){ $f=[new F,'m1']; return $f(2,...['zz'=>"5.0"]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...["5.0","x"],...['r'=>"x"]); });
t(function(){ $f='f4'; return $f(...['zz'=>true,'a'=>4.5],...["5.0","3"]); });
t(function(){  return f2(...[true,'p'=>[7]],...[null,'p'=>null,'a'=>[7]],...['r'=>4.5,'a'=>2]); });
t(function(){  return (new F)->m1(...['zz'=>"x"],...['r'=>"x"]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(null,...['zz'=>"5.0",'b'=>[7]],...[1],...["3",1]); });
t(function(){ $f='f3'; return $f("3",...["5.0",1],...[1,"5.0","3"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...["5.0",'a'=>2],...['zz'=>2],...[1,"3"]); });
t(function(){ $f='f3'; return $f(...['r'=>[7]],...['zz'=>true]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(null,...[true],...['zz'=>true,'a'=>4.5],...[[7],2]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...[true]); });
t(function(){ $c='F'; return $c::s4(4.5,...['b'=>null]); });
t(function(){  return (new N5(2,...['p'=>2,'a'=>1],...[[7],"x"]))->o; });
t(function(){  return (new F)->m0(...[1,null],...['a'=>2],...["3","x"]); });
t(function(){ $f=[new F,'m4']; return $f(2,...['a'=>1,'q'=>null]); });
t(function(){ $f=[new F,'m0']; return $f([7],...['r'=>4.5]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(4.5,...['zz'=>"5.0"]); });
t(function(){ $f=[new F,'m3']; return $f(...['p'=>[7]],...['q'=>"x",'zz'=>null,'p'=>4.5],...[[7],"3",[7]]); });
t(function(){ $o=new F;$m='m1'; return $o->$m("3",...['a'=>2]); });
t(function(){ $c='F'; return $c::s4(...['p'=>"x",'zz'=>"5.0"]); });
t(function(){ $f='f3'; return $f(...["3"],...[2,2,2]); });
t(function(){  return (new F)->m1(...['a'=>4.5,'r'=>1]); });
t(function(){  return f1(...[4.5],...['r'=>1,'q'=>2]); });
t(function(){ $f='f2'; return $f(...["5.0","x"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...["5.0","3"],...['zz'=>"3",'a'=>1]); });
t(function(){  return (new F)->m1("3",...[4.5],...['zz'=>"5.0",'r'=>"3"]); });
t(function(){ $c='F'; return $c::s0([7],...['p'=>2,'r'=>"3"],...["3",2,2]); });
t(function(){ $f='f4'; return $f(...[2,"5.0","3"],...[[7],4.5],...[true,"3"]); });
t(function(){ $f='f3'; return $f(null,...["x","x"]); });
t(function(){  return (new F)->m4(...[2],...["x"],...["x",'q'=>4.5]); });
t(function(){  return F::s4(...[null],...['a'=>4.5]); });
t(function(){  return f2(...[2]); });
t(function(){ $f='f5'; return $f(...["3",'b'=>4.5]); });
t(function(){ $f=[new F,'m0']; return $f(...[true],...[1,"5.0",2],...['q'=>"3"]); });
t(function(){  return F::s2(...['b'=>"5.0"],...[true],...[2,4.5]); });
t(function(){  return f1(...['r'=>"3",'zz'=>"3",'p'=>"3"],...['a'=>"x"],...[]); });
t(function(){ $f=[new F,'m2']; return $f(...['b'=>true,'p'=>1],...['b'=>[7],'zz'=>[7]]); });
t(function(){  return (new F)->m2(...['a'=>"x",'b'=>"5.0"],...['a'=>"5.0"]); });
