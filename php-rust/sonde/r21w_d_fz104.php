<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(int|string $a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(int|string $a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s1($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m2(array $a=[],float $b=1.5,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s2(array $a=[],float $b=1.5,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m3(array $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s3(array $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m4($a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s4($a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m5(string $a='d',int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s5(string $a='d',int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
}
function f0(int|string $a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(int|string $a=9,string ...$r){$this->o=(function(int|string $a=9,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct($a,int ...$r){$this->o=(function($a,int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(array $a=[],float $b=1.5,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(array $a=[],float $b=1.5,float $c=1.5){$this->o=(function(array $a=[],float $b=1.5,float $c=1.5){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(array $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(array $a,float $b,...$r){$this->o=(function(array $a,float $b,...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4($a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct($a=9,int $b=9,string ...$r){$this->o=(function($a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(string $a='d',int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(string $a='d',int ...$r){$this->o=(function(string $a='d',int ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return (new N1(...["x",4.5],...[1,"x",4.5]))->o; });
t(function(){  return (new F)->m2(...['q'=>2,'b'=>"5.0"]); });
t(function(){ $o=new F;$m='m3'; return $o->$m(...["5.0","5.0"]); });
t(function(){  return (new N5(true,...['a'=>[7]],...['a'=>2,'zz'=>"5.0"]))->o; });
t(function(){ $f='f2'; return $f(2,...[4.5,"3","x"],...[null,"3"]); });
t(function(){  return (new N0(...['p'=>true],...['q'=>[7]],...["5.0",true,[7]]))->o; });
t(function(){ $o=new F;$m='m0'; return $o->$m("5.0",...["5.0","x",null],...["5.0","5.0",[7]],...['q'=>"x"]); });
t(function(){ $o=new F;$m='m0'; return $o->$m(...[],...[4.5,"3","x"],...['p'=>1]); });
t(function(){  return f2(2,...[true,[7]]); });
t(function(){  return f0(...[],...['p'=>"x",'q'=>"x"],...['a'=>1]); });
t(function(){  return F::s2(...['c'=>"5.0",'a'=>1]); });
t(function(){ $o=new F;$m='m1'; return $o->$m("5.0",...['p'=>4.5],...[true,null,4.5],...[null,'a'=>"5.0"]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(...['b'=>"x",'q'=>2,'a'=>"5.0"],...[4.5,null,"3"],...[null]); });
t(function(){ $c='F'; return $c::s0(...['a'=>true],...[],...[]); });
t(function(){ $f=[new F,'m2']; return $f([7],...['c'=>1],...[1,null,[7]],...["5.0"]); });
t(function(){  return F::s2(...['a'=>true,'b'=>null],...['a'=>2,'b'=>"3"],...['p'=>null]); });
t(function(){ $c='F'; return $c::s5(...['zz'=>"x",'p'=>1,'a'=>"x"]); });
t(function(){  return F::s2(...['zz'=>null],...[4.5],...['r'=>[7],'c'=>"x"]); });
t(function(){  return F::s1(1,...["3",'zz'=>"3"],...['a'=>"x",'p'=>true,'r'=>"x"]); });
t(function(){ $c='F'; return $c::s1(...[true,"x"]); });
t(function(){ $c='F'; return $c::s3([7],...['p'=>"x"],...["3",4.5,'zz'=>true]); });
t(function(){ $o=new F;$m='m4'; return $o->$m("3",...['a'=>4.5,'b'=>true],...["3",'b'=>true]); });
t(function(){  return F::s0(...['zz'=>true,'q'=>"x"]); });
t(function(){  return F::s5(...["3"],...[]); });
t(function(){  return f1(2,...[]); });
t(function(){  return (new F)->m0(...[2,'zz'=>2,'q'=>"3"],...['r'=>true,'zz'=>"5.0",'q'=>[7]],...[]); });
t(function(){ $c='F'; return $c::s1(1,...['zz'=>[7],'p'=>true]); });
t(function(){ $c='F'; return $c::s2([7],...[null],...[1,2],...["5.0",'c'=>4.5]); });
t(function(){  return f4("x",...[true,'b'=>1,'p'=>"x"],...['r'=>4.5,'b'=>"5.0"],...['a'=>4.5]); });
t(function(){ $f='f5'; return $f(...['r'=>null,'q'=>"x"],...[4.5,"5.0"]); });
t(function(){  return F::s0(...[2,'p'=>4.5],...['r'=>1]); });
t(function(){ $f=[new F,'m1']; return $f(...["x",[7],4.5],...[true]); });
t(function(){  return F::s0(2,...[4.5]); });
t(function(){  return f5(...[[7]],...["5.0"],...['zz'=>1]); });
t(function(){ $f=[new F,'m0']; return $f(...['zz'=>[7],'r'=>2,'a'=>"5.0"],...["3","x","x"]); });
t(function(){  return F::s2(2,...[]); });
t(function(){  return f4(...[[7],null],...['q'=>"x",'b'=>4.5]); });
t(function(){  return f3(1,...['zz'=>"x"],...['p'=>null],...[1,"x"]); });
t(function(){  return F::s1(...[4.5,[7]],...["3",1,1],...[1]); });
t(function(){ $f='f2'; return $f(...["3"],...['c'=>null,'p'=>1,'q'=>2],...[[7]]); });
