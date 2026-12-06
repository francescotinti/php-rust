<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0(array $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0(array $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1($a,string $b,array $c=[],string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s1($a,string $b,array $c=[],string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m2(){return asp([],func_get_args(),func_num_args(),see());}
 static function s2(){return asp([],func_get_args(),func_num_args(),see());}
 function m3(array $a=[],int|string $b=9,float $c=1.5,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s3(array $a=[],int|string $b=9,float $c=1.5,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m4(string $a='d',?int $b=9,array $c=[],int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s4(string $a='d',?int $b=9,array $c=[],int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m5(string $a,int|string $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s5(string $a,int|string $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
}
function f0(array $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct(array $a,...$r){$this->o=(function(array $a,...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1($a,string $b,array $c=[],string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct($a,string $b,array $c=[],string ...$r){$this->o=(function($a,string $b,array $c=[],string ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(){return asp([],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(){$this->o=(function(){return asp([],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(array $a=[],int|string $b=9,float $c=1.5,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(array $a=[],int|string $b=9,float $c=1.5,int ...$r){$this->o=(function(array $a=[],int|string $b=9,float $c=1.5,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(string $a='d',?int $b=9,array $c=[],int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(string $a='d',?int $b=9,array $c=[],int ...$r){$this->o=(function(string $a='d',?int $b=9,array $c=[],int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(string $a,int|string $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(string $a,int|string $b=9,int ...$r){$this->o=(function(string $a,int|string $b=9,int ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return F::s1(true,...['a'=>2,'r'=>1]); });
t(function(){  return f1([7],...['a'=>1]); });
t(function(){  return f0(2,...['r'=>4.5]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...[[7],1],...['b'=>"3",'c'=>1],...["3","x"]); });
t(function(){  return (new F)->m3(...['b'=>"5.0",'c'=>2,'a'=>2],...['c'=>1]); });
t(function(){  return (new F)->m2(...['q'=>"x",'zz'=>1]); });
t(function(){ $f='f0'; return $f("x",...['r'=>"x",'p'=>4.5],...[1],...['q'=>null]); });
t(function(){ $f=[new F,'m4']; return $f("5.0",...['p'=>1],...[null,4.5,null]); });
t(function(){ $o=new F;$m='m2'; return $o->$m([7],...['r'=>true]); });
t(function(){  return (new N0(1,...["x",4.5],...["3","x",2]))->o; });
t(function(){  return (new F)->m3(...['zz'=>"x",'b'=>"5.0",'a'=>4.5],...['zz'=>"x",'q'=>true],...['a'=>true]); });
t(function(){  return (new N4(...['c'=>4.5]))->o; });
t(function(){ $f='f2'; return $f(...['q'=>null,'zz'=>2],...[[7],"5.0",4.5]); });
t(function(){ $c='F'; return $c::s3(...["3","5.0",'p'=>1],...[null,"3"],...["x","x"]); });
t(function(){ $f='f3'; return $f(...["x"],...["3",true],...['a'=>true]); });
t(function(){ $c='F'; return $c::s2(...[],...['r'=>"5.0",'p'=>null]); });
t(function(){ $f=[new F,'m3']; return $f(...[null,true,'c'=>1],...['zz'=>null,'c'=>null]); });
t(function(){ $f='f2'; return $f(...["x",'q'=>null],...[1],...["3",true]); });
t(function(){ $o=new F;$m='m5'; return $o->$m(true,...['zz'=>1,'a'=>1],...[]); });
t(function(){  return (new F)->m5(...['b'=>"3",'p'=>null],...["3"]); });
t(function(){ $f=[new F,'m4']; return $f(4.5,...["3",true,"x"]); });
t(function(){  return (new N1("5.0",...["x",1,4.5]))->o; });
t(function(){  return (new F)->m1(true,...['c'=>"3",'zz'=>true]); });
t(function(){  return F::s2(...[true,2],...['zz'=>2,'p'=>"3",'r'=>"x"]); });
t(function(){  return F::s2("5.0",...['zz'=>[7]],...['zz'=>"3",'r'=>2]); });
t(function(){  return f5(1,...['zz'=>1],...[4.5,'a'=>"3"],...[[7],"3"]); });
t(function(){ $o=new F;$m='m1'; return $o->$m([7],...[],...['q'=>4.5,'c'=>2,'a'=>"3"],...[null]); });
t(function(){  return (new N4(...[[7]],...['q'=>"3",'b'=>2]))->o; });
t(function(){ $f='f4'; return $f("5.0",...[4.5],...[[7],4.5]); });
t(function(){ $f='f5'; return $f(true,...['a'=>"x"],...['q'=>2]); });
t(function(){  return (new N5(...['p'=>"5.0"],...[],...['q'=>[7]]))->o; });
t(function(){  return f3(4.5,...[],...["x"],...["3"]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['a'=>true,'c'=>"x"],...[[7],'b'=>true],...["5.0",2]); });
t(function(){  return (new F)->m1(...[4.5,1,"3"]); });
t(function(){ $c='F'; return $c::s5(...[null,true],...['a'=>"x",'p'=>1],...["x",null]); });
t(function(){  return (new N5(...[null,true]))->o; });
t(function(){ $f='f2'; return $f(...[2,true],...["5.0"],...['q'=>4.5,'r'=>2]); });
t(function(){ $f=[new F,'m1']; return $f(...[1,null,'b'=>4.5]); });
t(function(){  return (new N1(...['c'=>4.5,'r'=>2]))->o; });
t(function(){  return F::s0(1,...['a'=>4.5],...[[7],"3"],...["x",[7],"5.0"]); });
