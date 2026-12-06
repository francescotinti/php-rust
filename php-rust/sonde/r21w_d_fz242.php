<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(int|string $a=9,?int $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s1(int|string $a=9,?int $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m2($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s2($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m3(array $a,$b,int|string $c,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s3(array $a,$b,int|string $c,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m5(?int $a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s5(?int $a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
}
function f0($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct($a,string ...$r){$this->o=(function($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(int|string $a=9,?int $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(int|string $a=9,?int $b=9,int ...$r){$this->o=(function(int|string $a=9,?int $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct($a=9,...$r){$this->o=(function($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(array $a,$b,int|string $c,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(array $a,$b,int|string $c,int ...$r){$this->o=(function(array $a,$b,int|string $c,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(?int $a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(?int $a,int ...$r){$this->o=(function(?int $a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $o=new F;$m='m0'; return $o->$m(...[1]); });
t(function(){  return (new F)->m2(...["x",'r'=>"3"]); });
t(function(){  return (new N3("5.0",...['a'=>1,'b'=>"3"],...['c'=>"3"],...["3",true,"3"]))->o; });
t(function(){  return (new F)->m3(...["5.0",'b'=>4.5],...['zz'=>2],...["5.0",'c'=>"x"]); });
t(function(){  return (new N4(...[1,null],...[[7],4.5],...[1]))->o; });
t(function(){ $o=new F;$m='m2'; return $o->$m(...['r'=>"3"],...['a'=>1]); });
t(function(){  return (new F)->m0(true,...['a'=>4.5]); });
t(function(){ $f=[new F,'m0']; return $f(...[],...['a'=>4.5,'r'=>2]); });
t(function(){ $f='f1'; return $f(...['r'=>null],...[[7]],...['a'=>null]); });
t(function(){  return (new F)->m4(...[true,true],...["5.0","5.0"]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['a'=>true],...[1,[7],"3"],...['a'=>"x",'r'=>4.5]); });
t(function(){ $c='F'; return $c::s3(...[]); });
t(function(){  return (new N2([7],...[1,'zz'=>[7]],...['a'=>"3"]))->o; });
t(function(){  return (new F)->m2(...['r'=>2,'zz'=>"3"],...[true,[7]]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['b'=>4.5],...[true,'zz'=>true]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...[]); });
t(function(){  return F::s0("5.0",...[1]); });
t(function(){ $f='f1'; return $f(...['q'=>"3"],...['b'=>4.5,'r'=>"3",'zz'=>2]); });
t(function(){  return (new F)->m1(...['b'=>[7]],...['p'=>"5.0"],...['b'=>[7],'a'=>"5.0"]); });
t(function(){  return (new N3(...['c'=>[7],'zz'=>4.5],...['c'=>1,'p'=>"5.0"],...[4.5,"5.0"]))->o; });
t(function(){ $f='f2'; return $f([7],...['r'=>"x",'a'=>[7]]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(...['zz'=>"5.0",'p'=>"5.0"]); });
t(function(){ $o=new F;$m='m2'; return $o->$m(...['a'=>1],...[true,'zz'=>1],...[1,[7]]); });
t(function(){ $f=[new F,'m2']; return $f(...["3","x"]); });
t(function(){  return (new F)->m0(...[1,"3",true],...['zz'=>[7]]); });
t(function(){  return (new N1(...[null,"5.0"],...["3",[7],'a'=>[7]]))->o; });
t(function(){ $f=[new F,'m0']; return $f(...[]); });
t(function(){  return (new N5(2,...[],...[null,"3"],...[]))->o; });
t(function(){ $f=[new F,'m0']; return $f(...['q'=>"5.0"]); });
t(function(){  return F::s0(...['zz'=>[7]],...['q'=>[7]]); });
t(function(){  return f0(...['a'=>2],...['r'=>4.5],...["5.0","5.0"]); });
t(function(){  return (new N0(...["5.0"],...[[7]],...[1,"5.0"]))->o; });
t(function(){  return (new F)->m1(...["5.0","3","3"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...[4.5,null,true]); });
t(function(){ $f='f4'; return $f(...[null,1]); });
t(function(){ $f='f3'; return $f("5.0",...['q'=>[7]],...["x"]); });
t(function(){  return F::s2(...['zz'=>"x",'a'=>"5.0"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...['zz'=>true,'p'=>2],...["3"]); });
t(function(){ $f='f4'; return $f([7],...["5.0","3","x"]); });
t(function(){ $f='f4'; return $f(...["x",2]); });
