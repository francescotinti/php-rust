<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class Hook{ public $cbs=[];
 function add($tag,$cb,$n=1){$this->cbs[$tag][]=[$cb,$n];}
 function apply($tag,$value,...$args){ array_unshift($args,$value); foreach($this->cbs[$tag]??[] as [$cb,$n]){ $args[0]=call_user_func_array($cb,array_slice($args,0,$n)); } return $args[0]; }
 function do_ref($tag,array $args){ foreach($this->cbs[$tag]??[] as [$cb,$n]){ call_user_func_array($cb,$args); } }
 function do_named($tag,array $args){ $r=[];foreach($this->cbs[$tag]??[] as [$cb,$n]){ $r[]=call_user_func_array($cb,$args); } return $r; }
}
class Walker{ function start_el(&$output,$item,$depth=0,$args=[]){$output.="<".$item.":".$depth.">";} function walk($items,...$args){$out='';foreach($items as $i){call_user_func_array([$this,'start_el'],array_merge([&$out,$i],$args));}return $out;}
 function walkN($items){$out='';foreach($items as $i){call_user_func_array([$this,'start_el'],['output'=>&$out,'item'=>$i,'depth'=>2]);}return $out;}
 function walkN2($items){$out='';foreach($items as $i){call_user_func_array([$this,'start_el'],['item'=>$i,'output'=>&$out]);}return $out;} }
class W2 extends Walker{ function start_el(&$output,$item,$depth=0,$args=[],$id=7){$output.="[".$item.":".$depth.":".$id."]";} }
function flt($v,$a=null,$b=null){return "$v|$a|$b";}
function act(&$q){$q['seen']=true;}
function actv(array $q){$q['seen']=true;return $q;}
t(function(){$h=new Hook;$h->add('t','flt',3);$h->add('t','strtoupper');return $h->apply('t','v','x','y');});
t(function(){$h=new Hook;$h->add('t',fn($v)=>$v.'1');$h->add('t',[new ArrayObject([1,2]),'count'],0);return $h->apply('t','v');});
t(function(){$h=new Hook;$h->add('a','act');$q=[];$h->do_ref('a',[&$q]);return $q;});
t(function(){$h=new Hook;$h->add('a','act');$q=[];$h->do_ref('a',['q'=>&$q]);return $q;});
t(function(){$h=new Hook;$h->add('a','actv');$q=['z'=>1];$h->do_ref('a',['q'=>&$q]);return $q;});
t(function(){$h=new Hook;$h->add('a','actv');$h->add('a','act');$h->add('a','actv');$q=['z'=>1];$h->do_ref('a',['q'=>&$q]);return $q;});
t(function(){$h=new Hook;$h->add('a','act');$q=[];$h->do_ref('a',['q'=>$q]);return [$q,e()];});
t(function(){$h=new Hook;$h->add('a',function(&$q,$extra='e'){$q[]=$extra;});$q=[];$args=['extra'=>'X','q'=>&$q];$h->do_ref('a',$args);$h->do_ref('a',$args);return [$q,$args];});
t(function(){$h=new Hook;$h->add('a',function($q,$extra='e'){$q[]=$extra;return $q;});$q=[];$args=['extra'=>'X','q'=>&$q];$r=$h->do_named('a',$args);return [$q,$args,$r];});
t(function(){$h=new Hook;$h->add('a',function($q,&$extra){$extra='chg';$q='loc';});$q='Q';$x='E';$args=['q'=>&$q,'extra'=>&$x];$h->do_ref('a',$args);unset($args);return [$q,$x];});
t(fn()=>(new Walker)->walk(['a','b'],1));
t(fn()=>(new Walker)->walk(['a','b']));
t(fn()=>(new W2)->walk(['a','b'],3,[],9));
t(fn()=>(new Walker)->walkN(['a','b']));
t(fn()=>(new W2)->walkN(['a','b']));
t(fn()=>(new Walker)->walkN2(['a','b']));
t(fn()=>(new W2)->walkN2(['a','b']));
t(function(){$a=['x'=>['y'=>1]];$args=['q'=>&$a['x']];call_user_func_array('act',$args);return $a;});
t(function(){$o=new stdClass;$o->p=[];$args=['q'=>&$o->p];call_user_func_array('act',$args);return $o;});
t(function(){$o=new ArrayObject(['p'=>[]]);call_user_func_array('act',['q'=>$o]);return [get_class($o),isset($o['seen']),e()];});
t(function(){$a=[];$c=function(&$q)use(&$a){$q='w';return $a;};return [call_user_func_array($c,['q'=>&$a]),$a];});
t(function(){$a=[1,2];$b=$a;$args=['q'=>&$a];call_user_func_array('act',$args);return [$a,$b];});
t(function(){$a=[1,2];$args=['q'=>&$a];$copy=$args;call_user_func_array('act',$copy);$copy['q']='over';return [$a,$args];});
t(function(){$a='s';$args=['q'=>&$a];$f=function($q){$q='changed';return 1;};call_user_func_array($f,$args);$args['q']='viaargs';return [$a];});
t(function(){$a='s';$args=['q'=>&$a];$f=function($q){return function()use(&$q){$q.='x';return $q;};};$g=call_user_func_array($f,$args);$g();return [$a,$g()];});
t(function(){$a='s';$args=['q'=>&$a];$f=function($q){static $keep;$keep=&$q;$q.='k';return 1;};call_user_func_array($f,$args);call_user_func_array($f,$args);return [$a];});
t(function(){$a='s';$args=['q'=>&$a];$f=function($q){$GLOBALS['gq']=&$q;return 1;};call_user_func_array($f,$args);$GLOBALS['gq']='G';return [$a];});
t(function(){$a='s';$f=function(...$r){$r['q'].='v';return $r;};$r=call_user_func_array($f,['q'=>&$a]);return [$a,$r];});
t(function(){$a='s';$f=function(...$r){foreach($r as &$x)$x.='v';return $r;};$r=call_user_func_array($f,[&$a,'q'=>&$a]);return [$a,$r];});
t(function(){$a='s';$f=function($p,...$r){$r[0].='v';$p.='p';return $r;};$r=call_user_func_array($f,[&$a,&$a]);return [$a,$r];});
t(function(){$a='s';$f=function($p,$q){return compact('p','q');};$r=call_user_func_array($f,['q'=>&$a,'p'=>&$a]);$r['p']='mod';return [$a,$r];});
t(function(){$a='s';$f=function($p,$q){return get_defined_vars();};$r=call_user_func_array($f,['q'=>&$a,'p'=>&$a]);$r['p']='mod';return [$a,$r];});
t(function(){$a='s';$f=function($p,$q){return func_get_args();};$r=call_user_func_array($f,['p'=>&$a,'q'=>&$a]);$r[0]='mod';return [$a,$r];});
t(function(){$a=['k'=>'s'];$f=function($p){$p['k']='in';return $p;};$r=call_user_func_array($f,['p'=>&$a]);return [$a,$r];});
t(function(){$a=new stdClass;$a->k='s';$f=function($p){$p->k='in';$p=null;};call_user_func_array($f,['p'=>&$a]);return [$a];});
t(function(){$a='s';$f=function($p){$p='in';yield $p;};$g=call_user_func_array($f,['p'=>&$a]);$v=$g->current();return [$a,$v];});
t(function(){$a='s';$f=function(&$p){$p='in';yield $p;};$g=call_user_func_array($f,['p'=>&$a]);$b=$a;$v=$g->current();return [$b,$a,$v];});
t(fn()=>e());

