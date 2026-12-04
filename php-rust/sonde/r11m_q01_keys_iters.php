<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

function f($a='A',$b='B',$c='C'){return "f:$a:$b:$c";}
function v(...$r){return json_encode($r);}
function fv($a='A',...$r){return $a.json_encode($r);}
class K{ function m($a='A',$b='B'){return "m:$a:$b";} static function s($a='A',$b='B'){return "s:$a:$b";} function __call($n,$a){return $n.json_encode($a);} }
enum En:string{ case X='x'; case Y='y'; static function mk($v='x',$suffix=''){return self::from($v)->name.$suffix;} function lab($pre='',$post=''){return $pre.$this->name.$post;} const D=self::X; }
function gen($arr){foreach($arr as $k=>$x)yield $k=>$x;}
t(fn()=>call_user_func_array('f',['0'=>1,'1'=>2]));
t(fn()=>call_user_func_array('f',['1'=>1,'5'=>2]));
t(fn()=>call_user_func_array('f',[5=>1,'c'=>2]));
t(fn()=>call_user_func_array('f',['01'=>1]));
t(fn()=>call_user_func_array('f',[''=>1]));
t(fn()=>call_user_func_array('f',['A'=>1]));
t(fn()=>call_user_func_array('f',[' a'=>1]));
t(fn()=>call_user_func_array('f',['a'=>1,'a '=>2]));
t(fn()=>call_user_func_array('f',['-1'=>1]));
t(fn()=>call_user_func_array('f',[-1=>1,'b'=>3]));
t(fn()=>call_user_func_array('f',['1.5'=>1]));
t(fn()=>call_user_func_array('f',[true=>1,null=>2]));
t(fn()=>call_user_func_array('v',['01'=>1,''=>2,'a b'=>3,'0'=>4]));
t(fn()=>call_user_func_array('v',['x'=>1,'y'=>2,'x '=>3]));
t(fn()=>call_user_func_array('fv',['r'=>1]));
t(fn()=>call_user_func_array('fv',['r'=>1,'a'=>2,'z'=>3]));
t(fn()=>fv(r:1));
t(fn()=>fv(...['r'=>[1]]));
t(function(){$g='f';return $g(...new ArrayIterator(['b'=>1]));});
t(function(){$g='f';return $g(...new ArrayIterator([1,2]));});
t(function(){$g='f';return $g(...gen(['c'=>1,'a'=>2]));});
t(function(){$g='f';return $g(...gen([1,2]),...gen(['c'=>3]));});
t(function(){$g='f';return $g(...new ArrayObject(['b'=>1]));});
t(function(){$g='v';return $g(...gen(['k'=>1]),...['j'=>2]);});
t(function(){$g=[new K,'m'];return $g(...gen(['b'=>1]));});
t(function(){$g='K::s';return $g(...new ArrayIterator(['b'=>1]));});
t(fn()=>f(...gen(['b'=>1])));
t(fn()=>(new K)->m(...gen(['b'=>1])));
t(fn()=>K::s(...new ArrayIterator(['b'=>1])));
t(fn()=>call_user_func_array('f',new ArrayObject(['b'=>1])));
t(fn()=>call_user_func_array('f','str'));
t(fn()=>call_user_func_array('f',null));
t(fn()=>call_user_func_array('f'));
t(fn()=>call_user_func_array('En::mk',['suffix'=>'!']));
t(fn()=>call_user_func_array([En::class,'mk'],['suffix'=>'!','v'=>'y']));
t(fn()=>call_user_func_array([En::Y,'lab'],['post'=>'>']));
t(fn()=>call_user_func_array([En::D,'lab'],['post'=>'>','pre'=>'<']));
t(fn()=>call_user_func_array('En::from',['value'=>'y'])->name);
t(fn()=>call_user_func_array('En::tryFrom',['value'=>'q']));
t(fn()=>call_user_func_array([En::X,'cases'],[])[1]->name);
t(function(){$f=En::mk(...);return [$f(...['suffix'=>'?']),call_user_func_array($f,['v'=>'y'])];});
t(function(){$f=En::Y->lab(...);return [$f(...['post'=>'?']),call_user_func_array($f,['pre'=>'y'])];});
t(fn()=>call_user_func_array('call_user_func_array',['callback'=>'f','args'=>['b'=>1]]));
t(fn()=>call_user_func_array('call_user_func_array',['f',['c'=>1]]));
t(fn()=>call_user_func_array('call_user_func',['f','b'=>1]));
t(fn()=>call_user_func_array('call_user_func',['callback'=>'f','b'=>1]));
t(fn()=>call_user_func('call_user_func_array','f',['a'=>0,'c'=>1]));
t(fn()=>array_map('call_user_func_array',['f','v'],[['b'=>1],['k'=>2]]));
t(fn()=>call_user_func_array('array_map',['callback'=>'f','array'=>[1,2]]));
t(fn()=>e());

