<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

$filters=[];
function add_filter($tag,$cb,$prio=10,$n=1){global $filters;$filters[$tag][$prio][]=['f'=>$cb,'n'=>$n];}
function apply_filters($tag,$value,...$args){global $filters;if(empty($filters[$tag]))return $value;ksort($filters[$tag]);array_unshift($args,$value);foreach($filters[$tag] as $p=>$cbs){foreach($cbs as $cb){$args[0]=$value;$value=call_user_func_array($cb['f'],array_slice($args,0,$cb['n']));}}return $value;}
function do_action_ref_array($tag,$args){global $filters;foreach($filters[$tag]??[] as $p=>$cbs)foreach($cbs as $cb)call_user_func_array($cb['f'],$args);}
class Walker{public $out=''; function start_el(&$output,$item,$depth=0,$args=[]){$output.="<li>$item:$depth";} function end_el(&$output,$item,$depth=0){$output.="</li>";}
 function walk($items,...$args){$output='';foreach($items as $it){$cb_args=array_merge([&$output,$it,0],$args);call_user_func_array([$this,'start_el'],$cb_args);call_user_func_array([$this,'end_el'],[&$output,$it]);}return $output;}}
class Plug{static $log=[]; function f1($v){return $v."1";} static function f2($v,$x=null){return $v."2".$x;} function __invoke($v){return $v."i";} function byref(&$q){$q->flag=1;} function arr(&$a){$a[]='added';}}
add_filter('the_title','strtoupper');
add_filter('the_title',[new Plug,'f1']);
add_filter('the_title','Plug::f2',5,2);
add_filter('the_title',['Plug','f2'],20,2);
add_filter('the_title',new Plug,30);
add_filter('the_title',fn($v,$a=null,$b=null)=>"$v|$a|$b",40,3);
add_filter('pre_get',[new Plug,'byref']);
add_filter('arr',[new Plug,'arr']);
t(fn()=>apply_filters('the_title','hello','X','Y'));
t(fn()=>apply_filters('none','hello'));
t(fn()=>(new Walker)->walk(['a','b']));
t(fn()=>(new Walker)->walk(['a'],['k'=>1]));
t(function(){$q=new stdClass;do_action_ref_array('pre_get',[&$q]);return $q;});
t(function(){$q=new stdClass;do_action_ref_array('pre_get',[$q]);return $q;});
t(function(){$a=[1];do_action_ref_array('arr',[&$a]);return $a;});
t(function(){$a=[1];@do_action_ref_array('arr',[$a]);return $a;});
t(function(){$a=[1];$args=['a'=>&$a];call_user_func_array([new Plug,'arr'],$args);return $a;});
t(function(){$a=[1];$args=['a'=>$a];@call_user_func_array([new Plug,'arr'],$args);return [$a,$args];});
t(function(){$o='';$w=new Walker;call_user_func_array([$w,'start_el'],['item'=>'x','output'=>&$o,'depth'=>3]);return $o;});
t(function(){$o='';$w=new Walker;call_user_func_array([$w,'start_el'],[&$o,'depth'=>3,'item'=>'y']);return $o;});
t(function(){$o='';$w=new Walker;@call_user_func_array([$w,'start_el'],['item'=>'x','output'=>$o]);return $o;});
t(function(){$o='';$w=new Walker;return call_user_func_array([$w,'start_el'],['depth'=>1,'output'=>&$o]);});
t(function(){$o='';$w=new Walker;return call_user_func_array([$w,'start_el'],[&$o,'x','output'=>1]);});
t(function(){$o='';$w=new Walker;return call_user_func_array([$w,'start_el'],[&$o,'x','nope'=>1]);});
t(function(){$o='';$r=&$o;$w=new Walker;$args=[&$r,'i'];call_user_func_array([$w,'start_el'],$args);call_user_func_array([$w,'end_el'],$args);return [$o,$args[0]];});
t(function(){$args=[1,2];$r=call_user_func_array(fn(...$a)=>$a,$args);return $r;});
t(function(){$x=1;$args=[&$x];$r=call_user_func_array(function($a){$a++;return $a;},$args);return [$r,$x];});
t(function(){$x=1;$args=['a'=>&$x];$r=call_user_func_array(function($a){$a++;return $a;},$args);return [$r,$x];});
t(function(){$x=1;$args=['a'=>&$x];$r=call_user_func_array(function(&$a){$a++;return $a;},$args);return [$r,$x];});
t(function(){$x=1;$args=['z'=>&$x];$r=call_user_func_array(function(&...$a){$a['z']++;return $a;},$args);return [$r,$x];});
t(function(){$x=1;$args=['z'=>&$x];$r=call_user_func_array(function(...$a){$a['z']++;return $a;},$args);return [$r,$x];});
t(function(){$x=[1];$args=['a'=>&$x];$r=call_user_func_array('array_pop',$args);return [$r,$x];});
t(function(){$x=[3,1,2];$r=call_user_func_array('sort',[&$x]);return [$r,$x];});
t(function(){$x=[3,1,2];$r=call_user_func_array('sort',['array'=>&$x]);return [$r,$x];});
t(function(){$x=[3,1,2];$r=@call_user_func_array('sort',['array'=>$x,'flags'=>SORT_STRING]);return [$r,$x];});
t(function(){$m=[];$r=call_user_func_array('preg_match',['/a(b)/','xab',&$m]);return [$r,$m];});
t(function(){$m=[];$r=call_user_func_array('preg_match',['pattern'=>'/a(b)/','subject'=>'xab','matches'=>&$m]);return [$r,$m];});
t(function(){return call_user_func_array('call_user_func_array',['f'=>'strtoupper','args'=>['a']]);});
t(function(){return call_user_func_array('call_user_func_array',['callback'=>'strtoupper','args'=>['string'=>'a']]);});
t(function(){return call_user_func_array('call_user_func',['strtoupper','a']);});
t(function(){return call_user_func_array('call_user_func',['callback'=>'str_repeat','string'=>'a','times'=>2]);});
t(function(){return call_user_func_array('array_map',['callback'=>fn($x)=>$x*2,'array'=>[1,2]]);});
t(function(){return call_user_func_array('array_map',['array'=>[1,2],'callback'=>fn($x)=>$x*2]);});
t(function(){return call_user_func_array('array_filter',['array'=>[1,0,2]]);});
t(function(){return call_user_func_array('in_array',['haystack'=>[1,"1"],'needle'=>"1",'strict'=>true]);});
t(function(){return call_user_func_array('implode',['separator'=>',','array'=>[1,2]]);});
t(function(){return call_user_func_array('json_encode',['value'=>[1],'flags'=>JSON_PRETTY_PRINT]);});
t(function(){return call_user_func_array('str_pad',['string'=>'a','length'=>3,'pad_type'=>STR_PAD_LEFT]);});
t(function(){return call_user_func_array('number_format',['num'=>1234.5,'decimals'=>1,'thousands_separator'=>' ']);});
t(function(){return call_user_func_array('array_slice',['array'=>[1,2,3],'offset'=>1,'preserve_keys'=>true]);});
t(function(){return call_user_func_array('range',['end'=>3,'start'=>1]);});
t(function(){return call_user_func_array('sprintf',['%s-%s','a','b']);});
t(function(){return call_user_func_array('sprintf',['format'=>'%s-%s','values'=>'a']);});
t(function(){return call_user_func_array('max',['value'=>1,'values'=>2]);});
t(function(){return call_user_func_array('compact',['var_name'=>'x']);});

