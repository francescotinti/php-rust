<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
class WP_Hook{ public $callbacks=[]; 
 function add_filter($cb,$prio=10,$n=1){$this->callbacks[$prio][]=['function'=>$cb,'accepted_args'=>$n];ksort($this->callbacks);}
 function apply_filters($value,$args){ $num=count($args); foreach($this->callbacks as $prio=>$cbs){ foreach($cbs as $the_){ $args[0]=$value; if(0===$the_['accepted_args']){$value=call_user_func($the_['function']);} elseif($the_['accepted_args']>=$num){$value=call_user_func_array($the_['function'],$args);} else {$value=call_user_func_array($the_['function'],array_slice($args,0,$the_['accepted_args']));} } } return $value; }
 function do_action($args){$this->apply_filters('',$args);}
 function do_all_hook(&$args){foreach($this->callbacks as $cbs)foreach($cbs as $the_)call_user_func_array($the_['function'],$args);}
}
$GLOBALS['wp_filter']=[];
function add_filter($tag,$cb,$prio=10,$n=1){global $wp_filter; $wp_filter[$tag]??=new WP_Hook; $wp_filter[$tag]->add_filter($cb,$prio,$n); return true;}
function apply_filters($tag,$value,...$args){global $wp_filter; if(!isset($wp_filter[$tag]))return $value; array_unshift($args,$value); return $wp_filter[$tag]->apply_filters($value,$args);}
function do_action($tag,...$arg){global $wp_filter; if(!isset($wp_filter[$tag]))return; if(empty($arg))$arg[]=''; elseif(is_array($arg[0])&&1===count($arg[0])&&isset($arg[0][0])&&is_object($arg[0][0]))$arg[0]=$arg[0][0]; $wp_filter[$tag]->do_action($arg);}
function do_action_ref_array($tag,$args){global $wp_filter; if(!isset($wp_filter[$tag]))return; $wp_filter[$tag]->do_action($args);}
function apply_filters_ref_array($tag,$args){global $wp_filter; if(!isset($wp_filter[$tag]))return $args[0]; return $wp_filter[$tag]->apply_filters($args[0],$args);}
class Walker{ public $out=''; function start_el(&$output,$item,$depth=0,$args=[]){$output.="<li>$item:$depth";} function end_el(&$output,$item,$depth=0){$output.="</li>";}
 function walk($items){$output='';foreach($items as $i=>$it){$cb_args=[&$output,$it,$i,['k'=>1]];call_user_func_array([$this,'start_el'],$cb_args);call_user_func_array([$this,'end_el'],[&$output,$it,$i]);}return $output;}
 function walkn($items){$output='';foreach($items as $i=>$it){call_user_func_array([$this,'start_el'],['output'=>&$output,'item'=>$it,'depth'=>$i]);call_user_func_array([$this,'end_el'],['item'=>$it,'output'=>&$output]);}return $output;} }
class Plugin{ public $n=0; function filter($v,$extra='e'){return "$v+$extra";} function action(){$this->n++;} static function sf($v){return strtoupper($v);} function byref(&$q){$q['touched']=true;} }
t(function(){add_filter('the_title','trim');add_filter('the_title','Plugin::sf');add_filter('the_title',[new Plugin,'filter'],20,2);return apply_filters('the_title',' hi ','x');});
t(function(){add_filter('t2',fn($v)=>$v.'1',5);add_filter('t2',fn($v,$a,$b)=>"$v$a$b",10,3);return apply_filters('t2','v','a','b');});
t(function(){$p=new Plugin;add_filter('init',[$p,'action'],10,0);do_action('init');do_action('init',1,2);return $p->n;});
t(function(){$p=new Plugin;add_filter('pre_get',[$p,'byref']);$q=['a'=>1];do_action_ref_array('pre_get',[&$q]);return $q;});
t(function(){$p=new Plugin;add_filter('pre_get2',[$p,'byref']);$q=new ArrayObject(['a'=>1]);do_action_ref_array('pre_get2',[&$q]);return count($q);});
t(function(){add_filter('posts',function(&$posts,$q){$posts[]='added';return $posts;},10,2);$posts=['p'];$r=apply_filters_ref_array('posts',[&$posts,'q']);return [$r,$posts];});
t(fn()=>(new Walker)->walk(['a','b']));
t(fn()=>(new Walker)->walkn(['a','b']));
t(function(){add_filter('assoc',fn($v,$x=0)=>[$v,$x],10,2);return apply_filters_ref_array('assoc',['v'=>'val','x'=>3]);});
t(function(){add_filter('assoc2',fn($v)=>$v,10,1);global $wp_filter;return $wp_filter['assoc2']->apply_filters('z',['key'=>'k']);});
t(function(){add_filter('assoc3',fn(...$a)=>$a,10,5);global $wp_filter;return $wp_filter['assoc3']->apply_filters('z',['z','key'=>'k']);});
t(function(){add_filter('assoc4',function(){return func_get_args();},10,5);global $wp_filter;return $wp_filter['assoc4']->apply_filters('z',['z','key'=>'k']);});
t(function(){add_filter('assoc5','strtoupper',10,5);global $wp_filter;return $wp_filter['assoc5']->apply_filters('z',['z']);});
t(function(){add_filter('all',fn(...$a)=>count($a));$args=['hook',1,2];global $wp_filter;$wp_filter['all']->do_all_hook($args);return $args;});
t(fn()=>call_user_func_array('max',[1,5,3]));
t(fn()=>call_user_func_array('array_merge',[[1],[2],[3]]));
t(fn()=>call_user_func_array('array_merge',[]));
t(fn()=>call_user_func_array('sprintf',['%s-%s','a','b']));
t(fn()=>call_user_func_array('array_merge',['x'=>[1]]));
t(fn()=>call_user_func_array([new Plugin,'filter'],['v'=>'a']));
t(fn()=>call_user_func_array([new Plugin,'filter'],['a','b','c']));
t(fn()=>call_user_func_array([new Plugin,'filter'],[2=>'a',5=>'b']));
t(fn()=>call_user_func_array([new Plugin,'filter'],['0'=>'a','1'=>'b']));
t(fn()=>call_user_func_array('Plugin::sf',['a','extra']));
t(fn()=>call_user_func_array('trim',['string'=>' a ']));
t(function(){$args=['id'=>5,'name'=>'n'];return call_user_func_array(function($id,$name='d'){return "$id-$name";},$args);});
t(function(){$args=['name'=>'n','id'=>5];return call_user_func_array(function($id,$name='d'){return "$id-$name";},$args);});
t(function(){$args=['post_id'=>5,'name'=>'n'];return call_user_func_array(function($id,$name='d'){return "$id-$name";},$args);});
t(function(){$args=['post_id'=>5,'name'=>'n'];return call_user_func_array(function(){return func_get_args();},$args);});
t(function(){$args=['post_id'=>5,'name'=>'n'];return call_user_func_array(function(...$a){return $a;},$args);});
t(function(){$args=['post_id'=>5,'name'=>'n'];return call_user_func_array(function($x,$y){return [$x,$y];},array_values($args));});
t(function(){$args=['post_id'=>5,'name'=>'n'];return call_user_func_array([new Plugin,'nomethod'],$args);});
