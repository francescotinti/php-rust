<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

class Hook{ public $cb=[]; 
 function add($tag,$fn,$prio=10,$n=1){$this->cb[$tag][$prio][]=['f'=>$fn,'n'=>$n];}
 function apply($tag,$value,...$args){ if(empty($this->cb[$tag]))return $value; ksort($this->cb[$tag]); array_unshift($args,$value);
  foreach($this->cb[$tag] as $prio=>$list){foreach($list as $h){ $args[0]=$value; if($h['n']==0)$value=call_user_func($h['f']); elseif($h['n']>=count($args))$value=call_user_func_array($h['f'],$args); else $value=call_user_func_array($h['f'],array_slice($args,0,$h['n'])); }} return $value; }
 function doref($tag,array $args){ foreach($this->cb[$tag]??[] as $list)foreach($list as $h)call_user_func_array($h['f'],$args); }
 function donamed($tag,array $args){ $r=[];foreach($this->cb[$tag]??[] as $list)foreach($list as $h)$r[]=call_user_func_array($h['f'],$args);return $r; }
}
class Walker{ public $out=''; function start_el(&$output,$item,$depth=0,$args=[],$id=0){$output.="<li>$item:$depth";} function end_el(&$output,$item,$depth=0,$args=[]){$output.="</li>";}
 function walk($items,...$extra){$output='';foreach($items as $i=>$it){$cb_args=array_merge([&$output,$it,$i],$extra);call_user_func_array([$this,'start_el'],$cb_args);call_user_func_array([$this,'end_el'],[&$output,$it,$i]);}return $output;}
 function walk_named($items){$output='';foreach($items as $i=>$it){call_user_func_array([$this,'start_el'],['output'=>&$output,'item'=>$it,'depth'=>$i]);call_user_func_array([$this,'end_el'],['item'=>$it,'output'=>&$output]);}return $output;} }
class Plugin{ public $n=0; function filt($v,$x=null){$this->n++;return $v.'|'.j($x);} static function sfilt($v){return strtoupper($v);} function byref(&$q){$q['seen']=true;} function __invoke($v){return "inv($v)";} function named($title,$sep='-',...$rest){return $title.$sep.j($rest);} }
function gf($v,$a='A',$b='B'){return "$v$a$b";}
$h=new Hook;$p=new Plugin;
t(function() use($h,$p){$h->add('t',[$p,'filt'],10,2);$h->add('t','Plugin::sfilt',5);$h->add('t','trim',1);$h->add('t',$p,20);$h->add('t',fn($v)=>"[$v]",30);return $h->apply('t',' x ','extra','more');});
t(fn()=>$h->apply('none','v'));
t(function() use($h){$h->add('g','gf',10,3);$h->add('g','gf',11,1);return $h->apply('g','v','1','2');});
t(function() use($h,$p){$h->add('r',[$p,'byref']);$q=['a'=>1];$h->doref('r',[&$q]);return $q;});
t(function() use($h,$p){$q=['a'=>1];$h->doref('r',[$q]);return $q;});
t(function() use($h,$p){$q=['a'=>1];$h->doref('r',['q'=>&$q]);return $q;});
t(function() use($h,$p){set_error_handler(function($n,$s){echo "[W:$s]";return true;});$q=['a'=>1];$h->doref('r',['q'=>$q]);restore_error_handler();return $q;});
t(function() use($h,$p){$h->add('n',[$p,'named']);$h->add('n','gf');return $h->donamed('n',['title'=>'T']);});
t(function() use($h,$p){return $h->donamed('n',['v'=>'T']);});
t(function() use($h,$p){$h2=new Hook;$h2->add('n',[$p,'named']);return $h2->donamed('n',['T','sep'=>'+','k'=>1,'l'=>2]);});
t(function() use($h,$p){$h2=new Hook;$h2->add('n',[$p,'named']);return $h2->donamed('n',['sep'=>'+','title'=>'T','k'=>1]);});
t(fn()=>(new Walker)->walk(['a','b']));
t(fn()=>(new Walker)->walk(['a','b'],['x'=>1],5));
t(fn()=>(new Walker)->walk_named(['a','b']));
t(function(){$w=new Walker;$o='';$args=[&$o,'it'];call_user_func_array([$w,'start_el'],$args);call_user_func_array([$w,'start_el'],$args);return [$o,$args[0]];});
t(function(){$w=new Walker;$o='';$args=['output'=>&$o,'item'=>'it'];call_user_func_array([$w,'start_el'],$args);$o.='+';call_user_func_array([$w,'start_el'],$args);return [$o,$args['output']];});
t(function(){$w=new Walker;$o='';$args=['output'=>&$o,'item'=>'it'];$copy=$args;call_user_func_array([$w,'start_el'],$copy);return [$o,$copy['output'],$args['output']];});
t(function(){$w=new Walker;$o='';$args=['item'=>'it','output'=>&$o];unset($o);call_user_func_array([$w,'start_el'],$args);return $args;});
t(function(){$w=new Walker;$args=['item'=>'it','output'=>''];$r=&$args['output'];unset($r);set_error_handler(fn()=>true);call_user_func_array([$w,'start_el'],$args);restore_error_handler();return $args;});
t(function(){$w=new Walker;$args=['item'=>'it','output'=>''];$r=&$args['output'];call_user_func_array([$w,'start_el'],$args);return [$args,$r];});
t(function(){$w=new Walker;$args=['','it'];foreach($args as &$v){}call_user_func_array([$w,'start_el'],$args);return $args;});
t(function(){$w=new Walker;$args=['','it'];foreach($args as &$v){}unset($v);set_error_handler(fn()=>true);call_user_func_array([$w,'start_el'],$args);restore_error_handler();return $args;});
t(function(){$st=['k'=>1];$f=function(array &$state,$add){$state['k']+=$add;return $state['k'];};$r=[];for($i=0;$i<3;$i++)$r[]=call_user_func_array($f,[&$st,$i]);return [$r,$st];});
t(function(){$st=['k'=>1];$f=function(array &$state,$add){$state['k']+=$add;return $state['k'];};$r=[];for($i=0;$i<3;$i++)$r[]=call_user_func_array($f,['add'=>$i,'state'=>&$st]);return [$r,$st];});
t(function(){$obj=new stdClass;$obj->v=1;$f=function($o,$inc){$o->v+=$inc;};call_user_func_array($f,['inc'=>2,'o'=>$obj]);return $obj->v;});
t(function(){$a=[1];$f=function($arr){$arr[]=2;return $arr;};$r=call_user_func_array($f,['arr'=>$a]);return [$a,$r];});
t(function(){$a=[1];$f=function($arr){$arr[]=2;return $arr;};$r=call_user_func_array($f,['arr'=>&$a]);return [$a,$r];});
t(function(){$a=[1];$b=&$a;$f=function($arr){$arr[]=2;return $arr;};$r=call_user_func_array($f,['arr'=>$a]);return [$a,$r];});
t(function(){$f=function(...$args){return $args;};$x=1;$r=call_user_func_array($f,['a'=>&$x,'b'=>$x]);$r['a']=9;return [$x,$r];});
t(function(){$f=function(...$args){$args['a']=9;return $args;};$x=1;$r=call_user_func_array($f,['a'=>&$x]);return [$x,$r];});
t(function(){$f=function($a,...$args){$a=9;$args[0]=8;return 1;};$x=1;$y=2;$r=call_user_func_array($f,[&$x,&$y]);return [$x,$y];});
t(function(){$f=function($a,...$args){$a=9;$args['k']=8;return 1;};$x=1;$y=2;$r=call_user_func_array($f,[&$x,'k'=>&$y]);return [$x,$y];});
t(function(){$args=['v'=>'x','a'=>'1'];$r=[];foreach(['gf','gf'] as $cb){$r[]=call_user_func_array($cb,$args);$args['v'].='!';}return [$r,$args];});
t(function(){$cbs=['gf',[new Plugin,'filt'],'Plugin::sfilt',new Plugin,fn($v)=>$v];return array_map(fn($c)=>call_user_func_array($c,['v'=>'z']),$cbs);});
t(function(){$cbs=['gf',[new Plugin,'filt'],'Plugin::sfilt',new Plugin,fn($v)=>$v];return array_map(fn($c)=>call_user_func_array($c,['z']),$cbs);});
t(function(){$cbs=['gf',[new Plugin,'filt'],'Plugin::sfilt',new Plugin,fn($v)=>$v];$r=[];foreach($cbs as $c){try{$r[]=call_user_func_array($c,['v'=>'z','x'=>1]);}catch(Error $e){$r[]=$e->getMessage();}}return $r;});
