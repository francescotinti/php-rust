<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(array $a=[],string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(array $a=[],string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1(string $a,array $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s1(string $a,array $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m2(int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s2(int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m3($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s3($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m4(float $a=1.5){return asp([$a],func_get_args(),func_num_args(),see());}
 static function s4(float $a=1.5){return asp([$a],func_get_args(),func_num_args(),see());}
 function m5(?int $a=9,int|string $b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s5(?int $a=9,int|string $b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
}
function f0(array $a=[],string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(array $a=[],string ...$r){$this->o=(function(array $a=[],string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1(string $a,array $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct(string $a,array $b,...$r){$this->o=(function(string $a,array $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(int ...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(int ...$r){$this->o=(function(int ...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct($a,int ...$r){$this->o=(function($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(float $a=1.5){return asp([$a],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(float $a=1.5){$this->o=(function(float $a=1.5){return asp([$a],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(?int $a=9,int|string $b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(?int $a=9,int|string $b=9,...$r){$this->o=(function(?int $a=9,int|string $b=9,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return F::s1(...['b'=>1,'p'=>"3"],...['p'=>true,'b'=>[7]]); });
t(function(){ $f=[new F,'m1']; return $f(...[[7],null,"x"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m([7],...["5.0",1]); });
t(function(){  return f5(...["x","5.0",true],...[4.5,"x",1]); });
t(function(){  return f4([7],...["3",'r'=>2],...['q'=>2]); });
t(function(){  return (new N2(...[],...["5.0","3","5.0"],...[4.5]))->o; });
t(function(){  return (new F)->m3(...[null],...['p'=>"5.0"],...[]); });
t(function(){ $o=new F;$m='m0'; return $o->$m("5.0",...['r'=>"5.0",'p'=>true]); });
t(function(){  return (new F)->m4(...["3"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...["3",null,null]); });
t(function(){ $c='F'; return $c::s0(...["5.0","5.0"]); });
t(function(){  return f1(...["x"],...['b'=>"3"],...["3",4.5,'zz'=>null]); });
t(function(){  return (new F)->m3("x",...[[7]],...[1,'q'=>"x",'r'=>null]); });
t(function(){  return (new F)->m4(...['r'=>true],...['zz'=>1,'a'=>4.5],...[[7],"x"]); });
t(function(){  return (new F)->m2(1,...[null],...['r'=>"x",'p'=>[7],'zz'=>[7]]); });
t(function(){ $f=[new F,'m1']; return $f(...[1,"3"]); });
t(function(){  return f4(...['a'=>"3"],...[1]); });
t(function(){  return f0(...["3","x","3"],...["3"]); });
t(function(){ $f=[new F,'m1']; return $f(2,...['zz'=>[7],'r'=>1],...['a'=>4.5],...[true,[7]]); });
t(function(){ $c='F'; return $c::s1(...["3",'a'=>1]); });
t(function(){ $f='f1'; return $f(1,...[1,"3"],...["3"]); });
t(function(){ $c='F'; return $c::s3(2,...[2,"5.0"],...[2,2,"x"],...[[7],"3"]); });
t(function(){ $c='F'; return $c::s5(...[2,"3",true],...['a'=>[7],'b'=>null],...[true,"3","x"]); });
t(function(){ $f='f0'; return $f(...['r'=>1,'a'=>"5.0"],...['p'=>"3"],...['a'=>"x"]); });
t(function(){ $c='F'; return $c::s4(...[1,null]); });
t(function(){ $o=new F;$m='m5'; return $o->$m("5.0",...[1,2],...[[7],'b'=>null],...[null]); });
t(function(){  return (new N1(...[[7]]))->o; });
t(function(){ $f='f1'; return $f(...["3",null,null],...['a'=>1],...['b'=>true]); });
t(function(){ $f=[new F,'m1']; return $f(...['q'=>4.5],...['a'=>"5.0"]); });
t(function(){ $f=[new F,'m1']; return $f(...[[7]]); });
t(function(){ $c='F'; return $c::s1(...['r'=>true]); });
t(function(){ $f='f4'; return $f("5.0",...["5.0"]); });
t(function(){ $f=[new F,'m4']; return $f(...["x","5.0"],...['q'=>true],...["5.0",'p'=>"5.0"]); });
t(function(){ $c='F'; return $c::s2(...[2,1],...[1,'q'=>4.5,'p'=>true]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...[2,4.5,"5.0"],...["3",[7],4.5],...['a'=>[7]]); });
t(function(){ $c='F'; return $c::s3(...[null,1,'zz'=>2],...[null,[7],"3"],...[[7],"x"]); });
t(function(){  return F::s0("x",...[true,"x"],...['q'=>"3",'r'=>null,'p'=>true],...[2,null,2]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...[null,[7]],...["x","5.0"]); });
t(function(){ $f='f4'; return $f(4.5,...["3"]); });
t(function(){  return (new F)->m2(2,...["3",'q'=>1,'r'=>4.5],...['zz'=>null]); });
