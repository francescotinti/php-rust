<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s@$l]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

function g($a,$b){return 1;}
function gr(&$a,$b){return 1;}
function gt(int $a,string $b,$c=1){return 1;}
function gv($a,$b,...$r){return 1;}
class Q{ function __construct(public $a,public readonly int $b){} function m($a,$b){return 1;} static function s($a,$b){return 1;} function __invoke($a,$b){return 1;} private function p($a,$b){return 1;} function cp($args){return call_user_func_array([$this,'p'],$args);}
 function fcc(){return $this->p(...);} }
abstract class AQ{ abstract function am($a,$b); } class CQ extends AQ{ function am($a,$b,$c=3){return 1;} }
t(fn()=>call_user_func_array('g',['a'=>1]));
t(fn()=>call_user_func_array('g',
  ['a'=>1]));
t(fn()=>call_user_func_array('g',[1]));
t(function(){$x=1;return call_user_func_array('gr',['a'=>&$x]);});
t(fn()=>call_user_func_array('gt',['a'=>1]));
t(fn()=>call_user_func_array('gt',['a'=>1,'c'=>2]));
t(fn()=>call_user_func_array('gt',['a'=>'bad']));
t(fn()=>call_user_func_array('gt',['c'=>2]));
t(fn()=>call_user_func_array('gv',['a'=>1]));
t(fn()=>call_user_func_array('gv',['a'=>1,'x'=>1]));
t(fn()=>call_user_func_array('gv',['x'=>1]));
t(fn()=>call_user_func_array([new Q(1,2),'m'],['a'=>1]));
t(fn()=>call_user_func_array('Q::s',['a'=>1]));
t(fn()=>call_user_func_array(['Q','s'],['a'=>1]));
t(fn()=>call_user_func_array(new Q(1,2),['a'=>1]));
t(fn()=>(new Q(1,2))->cp(['a'=>1]));
t(fn()=>call_user_func_array((new Q(1,2))->fcc(),['a'=>1]));
t(fn()=>call_user_func_array([new CQ,'am'],['a'=>1,'c'=>1]));
t(fn()=>call_user_func_array([new CQ,'am'],['a'=>1]));
t(fn()=>new Q(...['a'=>1]));
t(fn()=>new Q(...['b'=>1]));
t(fn()=>new Q(a:1));
t(fn()=>(new ReflectionClass('Q'))->newInstance(1));
t(fn()=>call_user_func_array(fn($a,$b)=>1,['a'=>1]));
t(fn()=>call_user_func_array(function($a,$b){return 1;},['a'=>1]));
t(fn()=>call_user_func_array(static function($a,$b)use(&$zz){return 1;},['a'=>1]));
t(function(){$f='g';return $f(...['a'=>1]);});
t(function(){$f=g(...);return $f(...['a'=>1]);});
t(function(){$f=[new Q(1,2),'m'];return $f(...['a'=>1]);});
t(function(){$f=new Q(1,2);return $f(...['a'=>1]);});
t(function(){$f='Q::s';return $f(...['a'=>1]);});
t(fn()=>g(...['a'=>1]));
t(fn()=>(new Q(1,2))->m(...['a'=>1]));
t(fn()=>Q::s(...['a'=>1]));
t(fn()=>array_map(fn($x)=>call_user_func_array('g',['a'=>$x]),[1]));
t(fn()=>e());

