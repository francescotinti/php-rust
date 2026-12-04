<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function ti(int $a,float $b=1.5,string $c='c'){return json_encode([$a,$b,$c]);}
function tu(int|string $a,?bool $b=null){return json_encode([$a,$b]);}
function tfs(float|string $a){return var_export($a,true);}
function r(&$a,$b=1){$a.='r';return $a;}
class W{ function m(int $a,string $b='b'){return json_encode([$a,$b]);} static function s(bool $a,int ...$r){return json_encode([$a,$r]);} function __invoke(string $a){return $a;} function __call($n,$a){return json_encode([$n,$a]);}}
t(fn()=>call_user_func_array('ti',['a'=>'5','b'=>'2','c'=>3]));
t(fn()=>call_user_func_array('ti',['c'=>3.5,'a'=>'5']));
t(fn()=>call_user_func_array('ti',['a'=>'x']));
t(fn()=>call_user_func_array('ti',['a'=>1.5]));
t(fn()=>[call_user_func_array('ti',['a'=>'1e1']),e()]);
t(fn()=>[call_user_func_array('ti',['a'=>'5 ']),e()]);
t(fn()=>[call_user_func_array('ti',['a'=>'5x']),e()]);
t(fn()=>call_user_func_array('ti',['a'=>null]));
t(fn()=>call_user_func_array('ti',['a'=>true,'b'=>false]));
t(fn()=>call_user_func_array('tu',['a'=>1.0,'b'=>1]));
t(fn()=>call_user_func_array('tu',['b'=>'x','a'=>true]));
t(fn()=>call_user_func_array('tfs',['a'=>5]));
t(fn()=>call_user_func_array('tfs',['a'=>'5']));
t(fn()=>call_user_func_array('tfs',['a'=>true]));
t(fn()=>call_user_func_array([new W,'m'],['b'=>5,'a'=>'6']));
t(fn()=>call_user_func_array('W::s',['a'=>'1','x'=>'2','y'=>3.0]));
t(fn()=>call_user_func_array('W::s',['a'=>0,'x'=>'z']));
t(fn()=>call_user_func_array(new W,['a'=>5]));
t(fn()=>call_user_func_array([new W,'q'],['a'=>'5','b'=>6]));
t(function(){$g='ti';return $g(...['b'=>'2','a'=>'5']);});
t(function(){$g=[new W,'m'];return $g(...['b'=>5,'a'=>'6']);});
t(function(){$g=new W;return $g(...['a'=>5.5]);});
t(fn()=>ti(...['a'=>'5'],...['2']));
t(fn()=>ti(...['b'=>'5'],...[7]));
t(function(){$x='s';$r=call_user_func_array('r',['a'=>&$x]);return [$r,$x,e()];});
t(function(){$x='s';$r=call_user_func_array('r',['a'=>$x]);return [$r,$x,e()];});
t(function(){$x='s';$y=1;$r=call_user_func_array('r',['b'=>&$y,'a'=>&$x]);return [$r,$x,$y,e()];});
t(function(){$x='5';$r=call_user_func_array('ti',['a'=>&$x]);return [$r,$x];});
t(function(){$x='5';$a=['a'=>&$x];$r=call_user_func_array([new W,'m'],$a);return [$r,$x,$a];});
t(function(){$x='5';$a=['a'=>&$x];$g='ti';$r=$g(...$a);return [$r,$x,$a];});
t(function(){$x='5';$a=['a'=>&$x];$r=ti(...$a);return [$r,$x,$a];});
t(fn()=>call_user_func_array('ti',['1'=>'5','2'=>'2']));
t(fn()=>call_user_func_array('ti',['01'=>'5']));
t(fn()=>call_user_func_array('ti',[5=>'5',2=>'2']));
t(fn()=>call_user_func_array('ti',['-1'=>'5']));
t(fn()=>call_user_func_array('ti',[' a'=>'5']));
t(fn()=>call_user_func_array('ti',['A'=>'5']));
t(fn()=>call_user_func_array('ti',[''=>'5']));
t(fn()=>call_user_func_array('ti',["a\0"=>'5']));
t(fn()=>call_user_func_array('ti',['a'=>1,'b'=>2,'c'=>3,'d'=>4]));
