<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(string $a,$b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s1(string $a,$b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m2(int|string $a,string $b,$c,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s2(int|string $a,string $b,$c,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m3(array $a,int|string $b=9,?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s3(array $a,int|string $b=9,?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m4($a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s4($a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m5($a=9,$b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s5($a=9,$b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
}
function f0($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct($a=9,...$r){$this->o=(function($a=9,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(string $a,$b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(string $a,$b=9,?int $c=9){$this->o=(function(string $a,$b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(int|string $a,string $b,$c,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(int|string $a,string $b,$c,...$r){$this->o=(function(int|string $a,string $b,$c,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(array $a,int|string $b=9,?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(array $a,int|string $b=9,?int $c=9,...$r){$this->o=(function(array $a,int|string $b=9,?int $c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4($a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct($a=9,string ...$r){$this->o=(function($a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5($a=9,$b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct($a=9,$b=9,string ...$r){$this->o=(function($a=9,$b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $f='f3'; return $f(4.5,...[2,4.5,1]); });
t(function(){ $f='f4'; return $f(4.5,...["3",[7]],...[]); });
t(function(){ $f=[new F,'m3']; return $f(true,...[2,null,4.5],...['zz'=>"x"],...[null,4.5]); });
t(function(){ $c='F'; return $c::s3(...[true],...["x"],...[4.5,'b'=>1,'p'=>"5.0"]); });
t(function(){  return (new F)->m3(...[2,true],...['q'=>4.5,'c'=>"3"]); });
t(function(){  return F::s1(...['c'=>4.5,'zz'=>1]); });
t(function(){ $f=[new F,'m3']; return $f(null,...['q'=>null],...['a'=>"x"],...[1]); });
t(function(){ $f='f0'; return $f(...[],...['a'=>"5.0",'p'=>1],...['zz'=>"5.0",'p'=>[7],'a'=>[7]]); });
t(function(){ $c='F'; return $c::s4(...['r'=>"5.0"]); });
t(function(){  return (new F)->m4(...[1],...[null],...["5.0",[7],1]); });
t(function(){  return (new N3(...['a'=>null]))->o; });
t(function(){ $o=new F;$m='m3'; return $o->$m(4.5,...[true]); });
t(function(){  return f3(...[4.5,1,'zz'=>true],...["3","5.0",4.5]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(...['zz'=>true,'r'=>"x",'a'=>4.5],...['r'=>"x"]); });
t(function(){ $c='F'; return $c::s3(...['q'=>"5.0",'r'=>"x"]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...['c'=>[7]]); });
t(function(){  return F::s4(2,...[[7]],...["x",null]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...[true,"x","5.0"],...[true],...['p'=>"3"]); });
t(function(){ $c='F'; return $c::s5(...[[7],null]); });
t(function(){  return (new F)->m4("5.0",...[1],...[4.5,"x","5.0"],...["x",'r'=>"3"]); });
t(function(){  return (new N5(...[4.5,null],...[[7],1,[7]]))->o; });
t(function(){ $f=[new F,'m0']; return $f(1,...['a'=>4.5],...["x"]); });
t(function(){  return f3(...['b'=>null],...['b'=>4.5,'r'=>true],...[1,null]); });
t(function(){ $c='F'; return $c::s5(...['zz'=>[7]],...["5.0"]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...['c'=>true,'a'=>2],...['q'=>2],...['a'=>[7]]); });
t(function(){  return (new F)->m5(...["x","x","5.0"]); });
t(function(){  return (new N3(...['c'=>"5.0",'zz'=>"5.0"],...['p'=>2,'zz'=>2],...['b'=>"5.0"]))->o; });
t(function(){ $f=[new F,'m4']; return $f(...[1,2]); });
t(function(){  return (new N4(2,...[4.5,1,1],...['p'=>[7]],...['p'=>4.5]))->o; });
t(function(){ $o=new F;$m='m2'; return $o->$m("5.0",...['b'=>true],...['zz'=>true,'c'=>4.5]); });
t(function(){ $f=[new F,'m5']; return $f(...['q'=>"3",'b'=>1]); });
t(function(){ $f='f2'; return $f(...[null,true],...["5.0","5.0"]); });
t(function(){  return (new N5(...[[7],4.5,4.5],...["x","5.0"]))->o; });
t(function(){  return F::s2("3",...[4.5,"3","5.0"],...[]); });
t(function(){ $c='F'; return $c::s2(...[4.5,"5.0"]); });
t(function(){  return (new F)->m0(...[],...[null,'r'=>"x"],...['q'=>[7]]); });
t(function(){ $f=[new F,'m5']; return $f(1,...[2,1]); });
t(function(){  return (new N4(...['p'=>"x"],...[2,1],...['zz'=>true,'p'=>true]))->o; });
t(function(){  return (new F)->m5(null,...['r'=>"5.0",'b'=>1,'a'=>"5.0"]); });
t(function(){  return (new F)->m5(...[null,null,4.5],...['b'=>null]); });
