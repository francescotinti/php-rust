<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
class Hook{ public $cbs=[];
 function add($tag,$cb,$prio=10,$n=1){$this->cbs[$tag][$prio][]=['f'=>$cb,'n'=>$n];}
 function apply($tag,$value,...$args){ array_unshift($args,$value); if(empty($this->cbs[$tag]))return $value; ksort($this->cbs[$tag]); foreach($this->cbs[$tag] as $list){foreach($list as $h){ $args[0]=$value; $value=call_user_func_array($h['f'],array_slice($args,0,$h['n'])); }} return $value;}
 function doRef($tag,$args){ foreach($this->cbs[$tag]??[] as $list){foreach($list as $h){ call_user_func_array($h['f'],$args); }} }
 function doNamed($tag,$args){ $o=[];foreach($this->cbs[$tag]??[] as $list){foreach($list as $h){ $o[]=call_user_func_array($h['f'],$args); }} return $o;}
}
class Walker{ public $out=''; function start_el(&$output,$item,$depth=0,$args=[]){$output.="<$item:$depth>";$item='changed';} function end_el(&$output,$item,$depth=0){$output.="</$item>";}
 function walk($items){$o='';foreach($items as $i=>$it){ call_user_func_array([$this,'start_el'],[&$o,$it,$i]); call_user_func_array([$this,'end_el'],['output'=>&$o,'item'=>$it]); }return $o;}
 function walk2($items){$o='';foreach($items as $i=>$it){ $args=['output'=>&$o,'item'=>$it,'depth'=>$i]; call_user_func_array([$this,'start_el'],$args); }return [$o,$items];}
 function walk3($items){$o='';foreach($items as $i=>&$it){ $args=[&$o,'item'=>&$it,'depth'=>$i]; call_user_func_array([$this,'start_el'],$args); }return [$o,$items];}
}
function filt($v,$x='x'){$v.=$x;return $v;}
function act(&$q,$extra=null){$q['seen']=true;$extra='z';}
function obs($post,$update=false){$post->t='changed';$update=true;return [$post->t,$update];}
t(function(){$h=new Hook;$h->add('t','filt');$h->add('t','strtoupper',5);$h->add('t',fn($v,$a)=>"$v|$a",20,2);return $h->apply('t','v','A','B');});
t(function(){$h=new Hook;$h->add('a','act');$q=['a'=>1];$h->doRef('a',[&$q]);return $q;});
t(function(){$h=new Hook;$h->add('a','act');$q=['a'=>1];$e=5;$h->doRef('a',['q'=>&$q,'extra'=>&$e]);return [$q,$e,e()];});
t(function(){$h=new Hook;$h->add('a','act');$q=['a'=>1];$e=5;$h->doRef('a',[&$q,'extra'=>&$e]);return [$q,$e,e()];});
t(function(){$h=new Hook;$h->add('a','act');$q=['a'=>1];$h->doRef('a',['q'=>$q]);return [$q,e()];});
t(function(){$h=new Hook;$h->add('s','obs');$p=new stdClass;$u=false;$r=$h->doNamed('s',['post'=>$p,'update'=>&$u]);return [$r,$p->t,$u];});
t(function(){$h=new Hook;$h->add('s','obs');$p=new stdClass;$u=false;$a=['update'=>&$u,'post'=>$p];$r=$h->doNamed('s',$a);return [$r,$u,$a['update']];});
t(fn()=>(new Walker)->walk(['a','b']));
t(fn()=>(new Walker)->walk2(['a','b']));
t(fn()=>(new Walker)->walk3(['a','b']));
t(function(){$h=new Hook;$v='v';$h->add('t',function($value,$x=1){$value.='!';return $value;});$args=['value'=>&$v];$r=call_user_func_array($h->cbs['t'][10][0]['f'],$args);return [$r,$v];});
t(function(){$data=['title'=>'T','n'=>1];$tpl=function($title,$n=0){$title=strtolower($title);$n++;return "$title$n";};$r=call_user_func_array($tpl,$data);return [$r,$data];});
t(function(){$data=['title'=>'T','n'=>1];foreach($data as $k=>&$v){}unset($v);$tpl=function($title,$n=0){$title=strtolower($title);$n++;return "$title$n";};$r=call_user_func_array($tpl,$data);return [$r,$data];});
t(function(){$data=['title'=>'T','n'=>1];foreach($data as $k=>&$v){}$tpl=function($title,$n=0){$title=strtolower($title);$n++;return "$title$n";};$r=call_user_func_array($tpl,$data);return [$r,$data];});
t(function(){$data=['title'=>'T','n'=>1];$ref=&$data['n'];$tpl=function($title,$n=0){$n+=10;return "$title$n";};$r=call_user_func_array($tpl,$data);return [$r,$data,$ref];});
t(function(){$_REQUEST=['id'=>'5','mode'=>'x'];$fn=function($id,$mode='m'){$id=(int)$id+1;return "$id$mode";};$r=call_user_func_array($fn,$_REQUEST);return [$r,$_REQUEST];});
t(function(){$GLOBALS['cfg']=['a'=>1,'b'=>2];$p=&$GLOBALS['cfg']['a'];$r=call_user_func_array(function($a,$b){$a=100;$b=200;return $a+$b;},$GLOBALS['cfg']);return [$r,$GLOBALS['cfg']];});
t(function(){$o=new stdClass;$o->args=['a'=>1,'b'=>2];$r=&$o->args['b'];$x=call_user_func_array(function($a,$b){$b.='!';return $b;},$o->args);return [$x,$o->args];});
t(function(){$args=['a'=>1];$r=&$args['a'];$copy=$args;$x=call_user_func_array(function($a){$a=9;return $a;},$copy);return [$x,$args,$copy];});
t(function(){static $s=['a'=>1];$r=&$s['a'];$x=call_user_func_array(function($a){$a++;return $a;},$s);return [$x,$s];});
t(function(){$a=['a'=>[1,2]];$r=&$a['a'];$x=call_user_func_array(function(array $a){sort($a);array_pop($a);return $a;},$a);return [$x,$a];});
t(function(){$a=['a'=>'5'];$r=&$a['a'];$x=call_user_func_array(function(int $a){return $a;},$a);return [$x,$a];});
t(function(){$a=['o'=>new stdClass];$r=&$a['o'];$x=call_user_func_array(function($o){$o=null;return 1;},$a);return [$x,is_object($a['o'])];});
t(function(){$a=['a'=>1,'b'=>2];$r=&$a['a'];$x=call_user_func_array(function($a,$b){unset($a);$b=0;return 1;},$a);return [$x,$a];});
t(function(){$a=['a'=>1];$r=&$a['a'];$x=call_user_func_array(function($a){$g=function() use (&$a){$a=50;};$g();return $a;},$a);return [$x,$a];});
t(function(){$a=['a'=>1];$r=&$a['a'];$x=call_user_func_array(function($a){extract(['a'=>7]);return $a;},$a);return [$x,$a];});
t(function(){$a=['a'=>1];$r=&$a['a'];$x=call_user_func_array(function($a){$a++;yield $a;},$a);return [iterator_to_array($x),$a];});
t(function(){$a=['a'=>1];$r=&$a['a'];$x=call_user_func_array(function($a){$a++;return func_get_args();},$a);return [$x,$a];});
t(function(){$a=['a'=>1,'k'=>2];$r=&$a['k'];$x=call_user_func_array(function($a,...$rest){$rest['k']=9;return $rest;},$a);return [$x,$a];});
