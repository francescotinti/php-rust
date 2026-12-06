<?php
function t(callable $f){static $n=0;++$n;try{$r=$f();foreach($r as $k=>$x)echo "#$n $k ",json_encode($x),"\n";}catch(\Throwable $e){$a=$e->getTrace()[0];echo "#$n E ",get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n#$n line ",$e->getLine(),"\n#$n tf ",$a['function'],"\n#$n ta ",json_encode($a['args']??null),"\n#$n tn ",count($a['args']??[]),"\n";}}
set_error_handler(function($no,$s,$f,$l){echo "[E$no $s @$l]\n";return true;});
function srt($a){$a=array_map('json_encode',array_values($a));sort($a);return $a;}
function see(){ $b=debug_backtrace()[1]; return $b['args']; }
function asp($p,$fga,$fna,$tr){$o=[];foreach($p as $k=>$v){$o["p$k"]=$v;} return $o+['fga'=>$fga,'fna'=>$fna,'trs'=>srt($tr),'trn'=>count($tr)];}
class F{
 function m0($a){return asp([$a],func_get_args(),func_num_args(),see());}
 static function s0($a){return asp([$a],func_get_args(),func_num_args(),see());}
 function m1($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 static function s1($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
 function m2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 static function s2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
 function m3(int|string $a,array $b=[],$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 static function s3(int|string $a,array $b=[],$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
 function m4(int $a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 static function s4(int $a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
 function m5(){return asp([],func_get_args(),func_num_args(),see());}
 static function s5(){return asp([],func_get_args(),func_num_args(),see());}
}
function f0($a){return asp([$a],func_get_args(),func_num_args(),see());}
class N0{public $o; function __construct($a){$this->o=(function($a){return asp([$a],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f1($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());}
class N1{public $o; function __construct($a,string ...$r){$this->o=(function($a,string ...$r){return asp([$a,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f2(...$r){return asp([$r],func_get_args(),func_num_args(),see());}
class N2{public $o; function __construct(...$r){$this->o=(function(...$r){return asp([$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f3(int|string $a,array $b=[],$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());}
class N3{public $o; function __construct(int|string $a,array $b=[],$c=9,...$r){$this->o=(function(int|string $a,array $b=[],$c=9,...$r){return asp([$a,$b,$c,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f4(int $a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());}
class N4{public $o; function __construct(int $a=9,int $b=9,string ...$r){$this->o=(function(int $a=9,int $b=9,string ...$r){return asp([$a,$b,$r],func_get_args(),func_num_args(),see());})(...func_get_args());}}
function f5(){return asp([],func_get_args(),func_num_args(),see());}
class N5{public $o; function __construct(){$this->o=(function(){return asp([],func_get_args(),func_num_args(),see());})(...func_get_args());}}
t(function(){  return (new N3(...[],...['a'=>null],...[1]))->o; });
t(function(){  return (new F)->m5(...[4.5,'zz'=>"3",'r'=>1]); });
t(function(){ $c='F'; return $c::s1(4.5,...['a'=>2],...["5.0","3"]); });
t(function(){  return F::s1(...['zz'=>"3"],...["5.0"],...[4.5]); });
t(function(){  return f5(...[]); });
t(function(){  return (new N1(...[1],...[true,"x","3"]))->o; });
t(function(){ $c='F'; return $c::s0(null,...[true,2],...["5.0",4.5,"5.0"]); });
t(function(){ $f='f2'; return $f(...[[7],2]); });
t(function(){  return (new N1(...[],...['r'=>4.5],...['r'=>4.5]))->o; });
t(function(){ $f='f3'; return $f(...["3"],...['c'=>"5.0"]); });
t(function(){ $o=new F;$m='m4'; return $o->$m(true,...[null,[7],"5.0"]); });
t(function(){  return (new N5(...['q'=>2,'r'=>2],...[4.5]))->o; });
t(function(){  return f2(null,...[true,'p'=>"5.0"]); });
t(function(){  return f2(...["x",null,"3"]); });
t(function(){  return (new F)->m3(2,...["3",4.5]); });
t(function(){  return F::s4([7],...[4.5,"5.0"],...[[7],true]); });
t(function(){  return F::s2(...[1,[7],[7]],...['zz'=>2]); });
t(function(){ $o=new F;$m='m1'; return $o->$m(...['zz'=>"x"],...['zz'=>"x",'a'=>"x",'r'=>"x"]); });
t(function(){ $f=[new F,'m1']; return $f(...["x",'p'=>2,'q'=>4.5]); });
t(function(){ $f='f0'; return $f(...[true],...['p'=>4.5]); });
t(function(){  return F::s4(...['b'=>[7]],...["x"]); });
t(function(){ $c='F'; return $c::s4("x",...[2,"5.0"],...[[7]]); });
t(function(){  return F::s4(4.5,...["x"],...[2,[7]],...[1]); });
t(function(){ $f='f3'; return $f(...["x"],...['q'=>1]); });
t(function(){  return (new F)->m4(...[true],...['b'=>"3",'a'=>1]); });
t(function(){  return f4(...["x","5.0","3"],...['p'=>"3"],...[[7]]); });
t(function(){  return (new F)->m2(...[[7]],...['p'=>"5.0",'r'=>4.5]); });
t(function(){ $f='f4'; return $f(...['q'=>[7],'b'=>1],...['q'=>null,'b'=>2]); });
t(function(){  return f0(...['q'=>[7]],...['q'=>"5.0",'zz'=>"3"]); });
t(function(){ $c='F'; return $c::s2(null,...[],...['q'=>[7]]); });
t(function(){  return (new N3(...['c'=>4.5],...[1,"5.0"],...['a'=>1]))->o; });
t(function(){  return (new F)->m5(...[],...['r'=>"5.0"],...[]); });
t(function(){  return f3(...['p'=>null,'b'=>4.5],...[]); });
t(function(){  return f5(4.5,...[true,'q'=>4.5],...[null],...["3",1,2]); });
t(function(){  return (new F)->m4(...['a'=>4.5],...['r'=>"3"]); });
t(function(){  return f4(...[[7]]); });
t(function(){ $c='F'; return $c::s3(2,...['c'=>true,'b'=>"x"]); });
t(function(){  return f1(...['a'=>"3"]); });
t(function(){  return f3(...[[7]],...['r'=>4.5],...['a'=>null,'r'=>[7]]); });
t(function(){  return (new F)->m1(...['r'=>null],...["x"],...['q'=>2,'a'=>4.5]); });
