<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(array $a=[],?int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s1(array $a=[],?int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m2(array $a=[],float $b=1.5){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 static function s2(array $a=[],float $b=1.5){return asp([$a,$b],func_get_args(),func_num_args(),see());}
 function m3(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s3(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m4(string $a='d',...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s4(string $a='d',...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m5($a=9,string $b='d',float $c=1.5,string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s5($a=9,string $b='d',float $c=1.5,string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
}
function f0($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct($a,...$r){$this->o=(function($a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(array $a=[],?int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(array $a=[],?int ...$r){$this->o=(function(array $a=[],?int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(array $a=[],float $b=1.5){return asp([$a,$b],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(array $a=[],float $b=1.5){$this->o=(function(array $a=[],float $b=1.5){return asp([$a,$b],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(?int ...$r){$this->o=(function(?int ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(string $a='d',...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(string $a='d',...$r){$this->o=(function(string $a='d',...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5($a=9,string $b='d',float $c=1.5,string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct($a=9,string $b='d',float $c=1.5,string ...$r){$this->o=(function($a=9,string $b='d',float $c=1.5,string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){ $c='F'; return $c::s0(...['a'=>null,'p'=>4.5],...[true,'a'=>4.5],...[2]); });
t(function(){ $f=[new F,'m2']; return $f(...['a'=>null,'b'=>[7]],...[true],...[[7],"x",true]); });
t(function(){ $f=[new F,'m1']; return $f(...['zz'=>[7],'r'=>true],...[[7]],...['p'=>"3",'zz'=>1,'q'=>4.5]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...[true,2],...['p'=>[7]],...[null]); });
t(function(){ $c='F'; return $c::s5(...[1,"5.0",null]); });
t(function(){  return F::s4("5.0",...['r'=>"3",'q'=>[7]],...[2],...[2,"x"]); });
t(function(){  return (new N2(...['zz'=>"3",'a'=>null]))->o; });
t(function(){ $c='F'; return $c::s0(...['r'=>1,'q'=>"5.0"]); });
t(function(){ $c='F'; return $c::s0(...["x",'p'=>true,'zz'=>[7]],...['q'=>"3"],...['r'=>[7],'a'=>4.5]); });
t(function(){ $c='F'; return $c::s2(...['b'=>"3",'zz'=>2,'q'=>4.5],...['b'=>true,'r'=>true]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...['r'=>"3"],...[2,[7],1]); });
t(function(){ $f=[new F,'m4']; return $f(4.5,...['q'=>null],...['r'=>"x",'a'=>"x"],...['a'=>"3"]); });
t(function(){  return f5(true,...['zz'=>4.5]); });
t(function(){  return (new N1(...[2,'zz'=>"3"],...[[7],1]))->o; });
t(function(){  return (new N3(...["3",1],...['r'=>null]))->o; });
t(function(){  return f2(...[true,"x"],...['b'=>true]); });
t(function(){  return (new N3(...[null]))->o; });
t(function(){ $c='F'; return $c::s3(...['p'=>[7],'zz'=>"x"],...[4.5],...[2]); });
t(function(){ $c='F'; return $c::s5(...["x"]); });
t(function(){ $c='F'; return $c::s2(...[]); });
t(function(){  return F::s2(...['b'=>true]); });
t(function(){  return (new F)->m0([7],...["x",4.5,1],...[]); });
t(function(){ $c='F'; return $c::s3(...[],...[1,"5.0"]); });
t(function(){ $f=[new F,'m0']; return $f(...['r'=>null,'q'=>null]); });
t(function(){  return (new N5(...['p'=>true,'c'=>null],...['b'=>"x",'a'=>null],...['b'=>"x"]))->o; });
t(function(){  return f3(...["x","3","3"]); });
t(function(){  return f1(...["5.0"],...['zz'=>"3"]); });
t(function(){  return (new F)->m0(...[],...[null,'a'=>null],...[4.5]); });
t(function(){  return (new N1(...[],...[1,'q'=>"5.0",'r'=>true]))->o; });
t(function(){ $f=[new F,'m3']; return $f(...[4.5,true,true],...['p'=>"3"]); });
t(function(){  return (new F)->m1(null,...[null],...[true]); });
t(function(){  return F::s1(...[2],...[null,'a'=>1]); });
t(function(){ $c='F'; return $c::s2(...['b'=>[7]],...['p'=>null],...[[7],'q'=>"5.0",'a'=>"5.0"]); });
t(function(){ $f=[new F,'m4']; return $f(...[null,"5.0"],...['p'=>2],...['p'=>null,'zz'=>[7]]); });
t(function(){ $f='f1'; return $f(...[true],...['zz'=>2,'r'=>2],...["x",4.5,"5.0"]); });
t(function(){ $f='f4'; return $f(...[true,"3","3"]); });
t(function(){  return F::s4(...['a'=>"5.0",'q'=>4.5],...[[7],1,[7]]); });
t(function(){  return f5(...[[7]],...['zz'=>1,'q'=>[7]],...['b'=>"5.0",'q'=>2,'zz'=>1]); });
t(function(){ $c='F'; return $c::s5(...[true,"3"],...[true,2,"3"],...[2,2]); });
t(function(){ $f=[new F,'m0']; return $f(...['r'=>1],...[true,1,"3"]); });
