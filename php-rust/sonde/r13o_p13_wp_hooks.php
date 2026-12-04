<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

$GLOBALS['hooks']=[];
function add_filter($t,$cb,$n=1){$GLOBALS['hooks'][$t][]=[$cb,$n];}
function apply_filters($t,$v,...$args){foreach($GLOBALS['hooks'][$t]??[] as [$cb,$n]){$a=array_merge([$v],$args);$v=call_user_func_array($cb,array_slice($a,0,$n));}return $v;}
function do_action_ref_array($t,$args){foreach($GLOBALS['hooks'][$t]??[] as [$cb,$n]){call_user_func_array($cb,array_slice($args,0,$n));}}
function do_action($t,...$args){foreach($GLOBALS['hooks'][$t]??[] as [$cb,$n]){call_user_func_array($cb,$args);}}
class Pl{public $log=[]; function f1($v){return $v."1";} static function f2($v,$x){return $v.$x;} function byref(&$q){$q['seen']=1;} function __invoke($v){return $v."i";}
 function gen($v){yield $v;} function few($a,$b){return 1;}}
$p=new Pl;
add_filter('t1',[$p,'f1']); add_filter('t1','Pl::f2',2); add_filter('t1',$p); add_filter('t1',fn($v)=>strtoupper($v)); add_filter('t1','trim');
t(fn()=>apply_filters('t1'," a ","z"));
add_filter('pre',[$p,'byref']);
t(function()use($p){$q=['a'=>1];do_action_ref_array('pre',[&$q]);return $q;});
t(function()use($p){$q=['a'=>1];do_action_ref_array('pre',[$q]);return $q;});
t(function()use($p){$q=new ArrayObject;do_action_ref_array('pre',[$q]);return count($q);});
add_filter('few',[$p,'few'],1);
t(fn()=>apply_filters('few',1));
add_filter('gen',[$p,'gen']);
t(fn()=>iterator_to_array(apply_filters('gen',5)));
add_filter('kw',fn($a,$b=2)=>[$a,$b],2);
t(fn()=>call_user_func_array(fn($a,$b=2)=>[$a,$b],['b'=>3,'a'=>1]));
t(fn()=>call_user_func_array([$p,'f1'],['v'=>'k']));
t(fn()=>call_user_func_array([$p,'f1'],['x'=>'k']));
t(fn()=>call_user_func_array('Pl::f2',['x'=>'k','v'=>'j']));
t(fn()=>call_user_func_array([$p,'byref'],['q'=>['a']]));
t(function()use($p){$q=[];call_user_func_array([$p,'byref'],['q'=>&$q]);return $q;});
t(function()use($p){$args=['q'=>[]];call_user_func_array([$p,'byref'],$args);return $args;});
t(function()use($p){$q=[];$args=[&$q];call_user_func_array([$p,'byref'],$args);call_user_func_array([$p,'byref'],$args);return [$q,$args];});
class Walker{function walk($els,...$args){$out='';foreach($els as $e){call_user_func_array([$this,'start_el'],array_merge([&$out,$e],$args));}return $out;} function start_el(&$output,$e,$depth=0,$args=[]){$output.="<$e:$depth>";}}
t(fn()=>(new Walker)->walk(['a','b'],3));
t(fn()=>(new Walker)->walk(['a'],...['depth'=>3]));
function wp_parse($args,$defaults=[]){return array_merge($defaults,$args);}
t(fn()=>call_user_func_array('wp_parse',[['a'=>1],['b'=>2]]));
t(fn()=>call_user_func_array('wp_parse',[['a'=>1,'b'=>3]]));
t(fn()=>call_user_func_array('wp_parse',['args'=>['a'=>1]]));
t(fn()=>call_user_func_array('wp_parse',['defaults'=>['z'=>1],'args'=>['a'=>1]]));
t(fn()=>call_user_func_array('wp_parse',['defaults'=>['z'=>1]]));
t(fn()=>array_map(fn($cb)=>call_user_func_array($cb,[' x ']),['trim','strtoupper',[$p,'f1'],$p]));
t(function(){$r=[];array_walk($r,fn(&$v,$k,$u)=>1,'u');return call_user_func_array('array_merge',[[1],[2]]);});
t(fn()=>call_user_func_array('array_merge',['a'=>[1],'b'=>[2]]));
t(fn()=>call_user_func_array('max',['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('sprintf',['format'=>'%d','values'=>5]));
t(fn()=>call_user_func_array([new ArrayObject([3,1,2]),'count'],[]));
t(fn()=>call_user_func_array([new ArrayObject([3,1,2]),'offsetGet'],['key'=>1]));
t(fn()=>call_user_func_array('Closure::fromCallable',['callback'=>'trim'])(' q '));
