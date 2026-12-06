<?php function t(callable $f){static $n=0;$n++;$GLOBALS['w']=[];try{$r=$f();echo "#$n ok ",json_encode($r);}catch(\Throwable $e){echo "#$n ",get_class($e),": ",preg_replace('/ in .*? on line \d+/','',$e->getMessage());}echo " [",implode("|",$GLOBALS['w']),"]\n";}
set_error_handler(function($no,$s){$GLOBALS['w'][]=$s;return true;});
function r2($a,&$b){return [$a,$b];}
function rp($a,&...$p){return [$a,$p];}
t(fn()=>call_user_func_array('r2',['a'=>1,'a'=>2,'b'=>3]));
t(fn()=>call_user_func_array('r2',[1,'a'=>2,'b'=>3]));
t(fn()=>call_user_func_array('r2',['a'=>1,'b'=>3,'z'=>4]));
t(fn()=>call_user_func_array('rp',['a'=>1,'z'=>4]));
function ti(int &$x){return $x;}
t(fn()=>call_user_func_array('ti',['x'=>'abc']));
t(fn()=>call_user_func_array('ti',['abc']));
t(fn()=>call_user_func_array('ti',['x'=>'5']));
t(function(){$f='ti';return $f(...['x'=>[]]);});
function iv(int|float $x){return $x;}
t(fn()=>iv('1.5'));
t(fn()=>iv('15'));
t(fn()=>iv('1e2'));
function two($a,$b){return 1;}
function vr($a,...$r){return 1;}
function od($a,$b=1){return 1;}
t(fn()=>call_user_func_array('two',['a'=>1]));
t(fn()=>vr());
t(fn()=>od());
t(fn()=>two(1));
class D{public $v;function __construct($a=1,$b=2,...$r){$this->v=[$a,$b,$r];}static function s($a=1,$b=2){return [$a,$b];}function m($a=1,$b=2,...$r){return [$a,$b,$r];}}
t(fn()=>D::s(a:1,a:2));
t(fn()=>D::s(1,2,b:3,a:4,a:5));
t(fn()=>(new D(a:1,a:2))->v);
t(fn()=>(new D)->m(z:1,z:2));
t(fn()=>(new D)->m(a:1,z:1,y:2));
function ps(string ...$r){return $r;}
function pr(int &...$r){return $r;}
t(fn()=>ps(1,z:2));
t(function(){$a='5';$b='x';return pr($a,$b);});
t(function(){$a='5';$r=pr($a);return [$r,$a];});
