<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function n($a=1,$b=2,$c=3){return [func_num_args(),func_get_args()];}
function nv($a=1,...$r){return [func_num_args(),func_get_args(),$r];}
function d($a,$b=null,$c=null){$b??=$a*2;return [func_num_args(),$a,$b,$c];}
function dd($a,$b=[1,2],$c=PHP_INT_SIZE,$e=M_PI>3){return [func_num_args(),func_get_args()];}
function req($a,$b,$c=3){return [$a,$b,$c];}
function req2($a,$b=2,$c){return [$a,$b,$c];}
class K{const X=7; function m($a=self::X,$b=self::X+1){return [func_num_args(),func_get_args()];} static function s($a,$b=K::X,...$r){return [func_num_args(),func_get_args()];}
 function __construct(public $p=1,public $q=2,public $r=3){ $this->n=func_num_args(); } public $n;}
t(fn()=>n(b:5));
t(fn()=>n(c:5));
t(fn()=>n(a:5));
t(fn()=>n(1,c:5));
t(fn()=>n());
t(fn()=>nv(x:5));
t(fn()=>nv(1,2,x:5));
t(fn()=>nv(a:1,x:5,y:6));
t(fn()=>d(1,c:5));
t(fn()=>d(a:3));
t(fn()=>d(c:3,a:1));
t(fn()=>dd(1,e:false));
t(fn()=>dd(a:1,c:0));
t(fn()=>req(a:1));
t(fn()=>req(b:1));
t(fn()=>req(c:1));
t(fn()=>req(1,c:1));
t(fn()=>req(c:1,a:1));
t(fn()=>req2(1,c:3));
t(fn()=>req2(c:3));
t(fn()=>req2(a:3));
t(fn()=>(new K)->m(b:1));
t(fn()=>K::s(1,z:1));
t(fn()=>K::s(b:1));
t(fn()=>K::s(a:0,b:1));
t(fn()=>get_object_vars(new K(q:9)));
t(fn()=>get_object_vars(new K(r:9)));
t(fn()=>get_object_vars(new K(...['r'=>9])));
t(fn()=>call_user_func_array('n',['b'=>5]));
t(fn()=>call_user_func_array('n',['c'=>5]));
t(fn()=>call_user_func_array('nv',['x'=>5]));
t(fn()=>call_user_func_array('nv',[1,2,'x'=>5]));
t(fn()=>call_user_func_array('req',['a'=>1]));
t(fn()=>call_user_func_array('req',['c'=>1]));
t(fn()=>call_user_func_array('req',[]));
t(fn()=>call_user_func_array('req2',['c'=>1]));
t(fn()=>call_user_func_array([new K,'m'],['b'=>1]));
t(fn()=>n(...['c'=>5]));
t(fn()=>n(...[1],...['c'=>5]));
t(function(){$f='n';return $f(...[1],...['c'=>5]);});
t(function(){$f='n';return $f(1,...['c'=>5]);});
t(function(){$f='nv';return $f(1,2,...[3,'x'=>5]);});
t(function(){$f=fn($a=1,$b=2)=>[func_num_args(),func_get_args()];return $f(...['b'=>5]);});
t(function(){$f=function($a=1,$b=2){return [func_num_args(),func_get_args(),get_defined_vars()];};return $f(...['b'=>5]);});
