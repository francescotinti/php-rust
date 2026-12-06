<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s0($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m1($a,$b=9,?int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s1($a,$b=9,?int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m3(array $a=[],float $b=1.5,string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s3(array $a=[],float $b=1.5,string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m4(int $a=9,int $b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 static function s4(int $a=9,int $b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
 function m5(int $a=9,float $b=1.5,$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s5(int $a=9,float $b=1.5,$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
}
function f0($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct($a,string ...$r){$this->o=(function($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1($a,$b=9,?int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct($a,$b=9,?int $c=9,int ...$r){$this->o=(function($a,$b=9,?int $c=9,int ...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(array $a=[],float $b=1.5,string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(array $a=[],float $b=1.5,string $c='d'){$this->o=(function(array $a=[],float $b=1.5,string $c='d'){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(int $a=9,int $b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(int $a=9,int $b=9,?int $c=9){$this->o=(function(int $a=9,int $b=9,?int $c=9){return asp([$a,$b,$c],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(int $a=9,float $b=1.5,$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(int $a=9,float $b=1.5,$c=9,...$r){$this->o=(function(int $a=9,float $b=1.5,$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return f4(...[1,"5.0","3"],...[1,'a'=>"5.0",'b'=>2]); });
t(function(){ $f='f4'; return $f(2,...['b'=>1],...['r'=>2,'c'=>"3",'a'=>"5.0"]); });
t(function(){ $f='f4'; return $f(1,...['q'=>"5.0",'r'=>4.5]); });
t(function(){ $f=[new F,'m3']; return $f(...['a'=>"5.0"],...[null]); });
t(function(){ $f='f0'; return $f(...["5.0"]); });
t(function(){ $f='f4'; return $f(...['q'=>"3"],...[[7]]); });
t(function(){ $f='f3'; return $f(...['a'=>null],...["5.0","3","x"],...["x","5.0"]); });
t(function(){ $f=[new F,'m1']; return $f([7],...['p'=>true]); });
t(function(){  return f4(1,...[],...[4.5]); });
t(function(){ $f='f1'; return $f(...['b'=>true,'p'=>null],...[],...['a'=>null]); });
t(function(){  return f1(...[2]); });
t(function(){ $f=[new F,'m3']; return $f(...[2],...['zz'=>null,'b'=>1],...["x"]); });
t(function(){  return f5(...['b'=>"5.0"],...["x",'b'=>2]); });
t(function(){  return f3(...[null,"5.0"]); });
t(function(){ $f=[new F,'m5']; return $f(1,...["x",4.5],...[2,"3",2],...[null,[7]]); });
t(function(){ $f='f4'; return $f(...['q'=>1,'zz'=>null,'b'=>4.5],...[true,'c'=>"3"],...['r'=>"x",'q'=>"3"]); });
t(function(){  return f5(...[4.5],...[null,4.5,"x"]); });
t(function(){ $f=[new F,'m1']; return $f(1,...['b'=>2,'c'=>1],...[2]); });
t(function(){ $f='f1'; return $f(...["3"]); });
t(function(){ $f=[new F,'m1']; return $f(...['c'=>null],...[]); });
t(function(){  return f0(...['a'=>"5.0"],...[]); });
t(function(){  return f1(null,...[null],...[]); });
t(function(){  return f5(...[[7],"3"],...[2,4.5,"3"],...["5.0",1,null]); });
t(function(){ $f='f5'; return $f("x",...['a'=>true],...["x","3",true],...["5.0"]); });
t(function(){ $f='f1'; return $f(...["x",[7],4.5],...[],...['a'=>"3",'r'=>"5.0"]); });
t(function(){ $f=[new F,'m4']; return $f(...['b'=>null],...['b'=>true],...[4.5,"3"]); });
t(function(){ $f='f5'; return $f("3",...['zz'=>[7],'a'=>true],...['zz'=>true]); });
t(function(){ $f='f3'; return $f(...[true,"3"],...["x",true,"5.0"],...[null,[7],null]); });
t(function(){ $f=[new F,'m1']; return $f(true,...[4.5,"3"],...['zz'=>"3"],...[]); });
t(function(){ $f='f1'; return $f(...['c'=>1,'p'=>2],...['a'=>true,'p'=>"5.0"],...['a'=>[7]]); });
t(function(){ $f='f0'; return $f(...["x",null,4.5],...['a'=>2]); });
t(function(){ $f='f5'; return $f(...["x","5.0"],...["x"]); });
t(function(){ $f='f0'; return $f(...[]); });
t(function(){  return f5([7],...[[7],[7]],...[2,[7],[7]]); });
t(function(){ $f=[new F,'m4']; return $f(...['b'=>2,'r'=>"5.0"],...[1,[7]]); });
t(function(){ $f=[new F,'m4']; return $f(...['q'=>1]); });
t(function(){ $f=[new F,'m1']; return $f(...["x",true,"5.0"]); });
t(function(){ $f='f5'; return $f(...[null],...[null,4.5]); });
t(function(){ $f=[new F,'m2']; return $f("5.0",...['p'=>1],...[],...['zz'=>"3",'p'=>[7]]); });
t(function(){  return f5([7],...['c'=>true],...['zz'=>"x",'c'=>true],...['r'=>"x",'b'=>"3",'c'=>1]); });
