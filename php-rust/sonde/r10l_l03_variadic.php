<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function v($a,...$r){return json_encode([$a,$r,func_num_args()]);}
function vt(int $a,int ...$r){return json_encode([$a,$r]);}
function vf(float|string ...$r){return json_encode($r);}
function vr(&...$r){foreach($r as &$x){$x++;}return count($r);}
function vd($a=1,$b=2,...$r){return json_encode([$a,$b,$r,func_get_args()]);}
function only(...$r){return json_encode($r);}
class V{function m($a,...$r){return json_encode([$a,$r]);} static function s(...$r){return json_encode($r);} function __invoke(...$r){return json_encode($r);}}
t(fn()=>call_user_func_array('v',['a'=>1,'k'=>2]));
t(fn()=>call_user_func_array('v',[1,2,3,'k'=>4]));
t(fn()=>call_user_func_array('v',[1,'k'=>4,'j'=>5]));
t(fn()=>call_user_func_array('v',['k'=>4,'a'=>5]));
t(fn()=>call_user_func_array('v',['k'=>4]));
t(fn()=>call_user_func_array('v',[1,'a'=>4]));
t(fn()=>call_user_func_array('v',[1,'r'=>[4]]));
t(fn()=>call_user_func_array('vt',['a'=>1,'k'=>2]));
t(fn()=>call_user_func_array('vt',['a'=>1,'k'=>'2']));
t(fn()=>call_user_func_array('vt',[1,2,'k'=>3.5]));
t(fn()=>call_user_func_array('vf',['x'=>1,'y'=>'s']));
t(fn()=>call_user_func_array('vf',[1,2,'y'=>3]));
t(function(){$a=1;$b=2;$r=call_user_func_array('vr',[&$a,'k'=>&$b]);return [$r,$a,$b,e()];});
t(function(){$a=1;$b=2;$r=call_user_func_array('vr',[$a,'k'=>$b]);return [$r,$a,$b,e()];});
t(function(){$a=1;$b=2;$r=call_user_func_array('vr',[&$a,&$b]);return [$r,$a,$b,e()];});
t(fn()=>call_user_func_array('vd',['b'=>5]));
t(fn()=>call_user_func_array('vd',['b'=>5,'z'=>6]));
t(fn()=>call_user_func_array('vd',['z'=>6]));
t(fn()=>call_user_func_array('vd',[9,'z'=>6]));
t(fn()=>call_user_func_array('vd',[9,8,7,'z'=>6]));
t(fn()=>call_user_func_array('only',['x'=>1,'y'=>2]));
t(fn()=>call_user_func_array('only',[0,'x'=>1]));
t(fn()=>call_user_func_array('only',['0x'=>1,'1 '=>2]));
t(fn()=>call_user_func_array([new V,'m'],['a'=>1,'k'=>2]));
t(fn()=>call_user_func_array('V::s',['k'=>2,'j'=>3]));
t(fn()=>call_user_func_array(new V,['k'=>2,1=>3]));
t(fn()=>call_user_func_array(new V,[5,'k'=>2]));
t(fn()=>v(...['a'=>1,'k'=>2]));
t(fn()=>v(...[1,2],...['k'=>3]));
t(fn()=>v(...['k'=>3],...[1,2]));
t(fn()=>v(...['a'=>3,'k'=>9],...[1,2]));
t(fn()=>vd(...['b'=>3],...[1,2]));
t(fn()=>only(...['x'=>1],...['y'=>2]));
t(fn()=>only(...['x'=>1],...['x'=>2]));
t(fn()=>v(1,...['k'=>3]));
t(fn()=>v(1,2,...[3,'k'=>3],k2:5));
t(function(){$g='v';return $g(...['k'=>3],...[1,2]);});
t(function(){$g='v';return $g(...['a'=>3,'k'=>9],...[1,2]);});
t(function(){$g='only';return $g(...['x'=>1],...['x'=>2]);});
t(function(){$g=new V;return $g(...[1],...['k'=>2],...[3]);});
t(function(){$g=[new V,'m'];return $g(...['k'=>2],...[3,4]);});
t(function(){$g='V::s';return $g(...['k'=>2],...[3,4]);});
t(fn()=>call_user_func_array('v',new ArrayObject(['a'=>1])));
t(fn()=>v(...new ArrayIterator(['a'=>1,'k'=>2])));
t(fn()=>v(...(function(){yield 'a'=>1;yield 'k'=>2;})()));
t(fn()=>v(...(function(){yield 'k'=>1;yield 0=>2;})()));
