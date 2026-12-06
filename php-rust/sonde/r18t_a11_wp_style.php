<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

$hooks=[];
function add_filter($tag,$cb,$n=1){global $hooks;$hooks[$tag][]=[$cb,$n];}
function apply_filters($tag,$value,...$args){global $hooks;array_unshift($args,$value);foreach($hooks[$tag]??[] as [$cb,$n]){$args[0]=call_user_func_array($cb,array_slice($args,0,$n));}return $args[0];}
function do_action_ref_array($tag,array $args){global $hooks;foreach($hooks[$tag]??[] as [$cb,$n]){call_user_func_array($cb,array_slice($args,0,$n));}}
function do_action($tag,...$arg){global $hooks;foreach($hooks[$tag]??[] as [$cb,$n]){call_user_func_array($cb,array_slice($arg,0,$n));}}
class Q{public $v=1;function f($x){return $x.'m';} static function s($x,$y=2){return $x.$y;} function ref(&$q){$q->v++;} function __invoke($x){return $x.'i';}}
class Walker{function walk($els,$depth,...$args){$o='';foreach($els as $e){$this->el($o,$e,$depth,...$args);}return $o;} function el(&$output,$e,$depth=0,$args=[],$id=0){$output.=$e.$depth.json_encode($args).$id;}}
class W2 extends Walker{function el(&$output,$e,$depth=0,$args=null,$id=0){parent::el($output,$e,$depth+1,$args,$id);$output.='!';}}
add_filter('a','strtoupper');add_filter('a',[new Q,'f']);add_filter('a','Q::s',2);add_filter('a',new Q);add_filter('a',fn($x,$y=0,$z=0)=>$x.$y.$z,3);
t(fn()=>apply_filters('a','v',7,8));
t(fn()=>apply_filters('a','v'));
t(fn()=>apply_filters('none','v'));
add_filter('r',function(&$q){$q->v=10;});add_filter('r',[new Q,'ref']);
t(function(){$q=new Q;do_action_ref_array('r',[&$q]);return $q->v;});
t(function(){$q=new Q;do_action_ref_array('r',[$q]);return $q->v;});
t(function(){$q=new Q;do_action('r',$q);return $q->v;});
add_filter('n',function(int $a,string $b='d'){echo "[$a$b]";},2);
t(function(){do_action('n','5','x');do_action('n','6');return 1;});
t(function(){do_action('n','x');return 1;});
add_filter('few',function($a,$b){return 1;},1);
t(function(){do_action('few',1);return 1;});
t(fn()=>(new Walker)->walk(['a','b'],2,['k'=>1],5));
t(fn()=>(new W2)->walk(['a','b'],2,['k'=>1],5));
t(fn()=>(new W2)->walk(['a'],0));
t(fn()=>call_user_func_array([new W2,'walk'],[['a'],1,['x'=>1]]));
t(fn()=>call_user_func_array([new W2,'walk'],['els'=>['a'],'depth'=>1]));
t(fn()=>call_user_func_array([new W2,'walk'],['depth'=>1,'els'=>['a'],'extra'=>4]));
function wp_parse($args,$defaults=[]){return array_merge($defaults,$args);}
t(fn()=>call_user_func_array('wp_parse',[['a'=>1],['b'=>2]]));
t(fn()=>call_user_func_array('wp_parse',['defaults'=>['b'=>2],'args'=>['a'=>1]]));
t(fn()=>call_user_func_array('sprintf',['%s-%s','a','b']));
t(fn()=>call_user_func_array('array_merge',[[1],[2]]));
t(fn()=>call_user_func_array('array_merge',['a'=>[1],'b'=>[2]]));
t(fn()=>call_user_func_array('max',[1,5,3]));
t(fn()=>call_user_func_array('str_replace',['a','b','aaa']));
t(fn()=>call_user_func_array('str_replace',['subject'=>'aaa','search'=>'a','replace'=>'b']));
t(fn()=>call_user_func_array('in_array',['needle'=>'1','haystack'=>[1],'strict'=>true]));
t(fn()=>call_user_func_array('implode',['separator'=>',','array'=>[1,2]]));
t(function(){$a=[3,1,2];call_user_func_array('sort',[&$a]);return $a;});
t(function(){$a=[3,1,2];call_user_func_array('usort',[&$a,fn($p,$q)=>$p<=>$q]);return $a;});
t(function(){$m=null;$r=call_user_func_array('preg_match',['/a(b)/','xab',&$m]);return [$r,$m];});
t(function(){$o=new ArrayObject([]);call_user_func_array([$o,'offsetSet'],['k','v']);return $o->getArrayCopy();});
t(function(){$c=Closure::fromCallable('Q::s');return call_user_func_array($c,['y'=>5,'x'=>1]);});
t(function(){$c=(new Q)->f(...);return call_user_func_array($c,['x'=>1]);});
t(function(){$c=Closure::bind(function($k){return $this->v.$k;},new Q,Q::class);return call_user_func_array($c,['k'=>'z']);});
t(fn()=>call_user_func_array('call_user_func_array',['Q::s',['y'=>5,'x'=>1]]));
t(fn()=>call_user_func_array('call_user_func',['Q::s',1,3]));
t(fn()=>array_map(fn($f)=>call_user_func_array($f,['v']),['strtoupper',[new Q,'f'],new Q]));
t(fn()=>usort_test());
function usort_test(){$a=[[2,'b'],[1,'a']];usort($a,fn(array $p,array $q)=>call_user_func_array(fn($x,$y)=>$x<=>$y,[$p[0],$q[0]]));return $a;}
