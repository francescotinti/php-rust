<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
class Hooks{public $cb=[];function add($t,$c,$n=1){$this->cb[$t][]=[$c,$n];} function apply($t,$v,...$args){foreach($this->cb[$t]??[] as [$c,$n]){$a=array_slice(array_merge([$v],$args),0,$n);$v=call_user_func_array($c,$a);}return $v;} function doo($t,...$args){foreach($this->cb[$t]??[] as [$c,$n]){call_user_func_array($c,array_slice($args,0,$n));}return count($args);} function fwd($t,...$args){return $this->apply($t,...$args);} }
function f_a($v){return $v.'a';}
function f_b($v,$x=''){return $v.'b'.$x;}
function f_v($v,...$r){return $v.'v'.count($r).implode(',',array_keys($r));}
function f_n($v){return $v.func_num_args();}
function f_t(...$r){return $r[0].'|'.bt();}
class Wk{function start(&$out,$el,$depth=0,...$args){$out.="<$el:$depth:".count($args).">";} function walk($els,...$args){$o='';foreach($els as $e){$this->start($o,$e,1,...$args);call_user_func_array([$this,'start'],array_merge([&$o,$e,2],$args));}return $o;}}
$GLOBALS['hk']=$h=new Hooks;$h->add('t','f_a');$h->add('t','f_b',2);$h->add('t','f_v',3);$h->add('t','f_n',1);$h->add('n','f_n',3);$h->add('k','f_v',4);$h->add('tr','f_t',2);
t(fn()=>$GLOBALS['hk']->apply('t','s'));
t(fn()=>$GLOBALS['hk']->apply('t','s',1,2,3));
t(fn()=>$GLOBALS['hk']->apply('n','s',1,2,3));
t(fn()=>$GLOBALS['hk']->apply('k','s',1,2,3));
t(fn()=>$GLOBALS['hk']->apply('k','s',...[1,2]));
t(fn()=>$GLOBALS['hk']->fwd('k','s',1,2));
t(fn()=>$GLOBALS['hk']->fwd('t','s'));
t(fn()=>$GLOBALS['hk']->doo('t','s',1));
t(fn()=>$GLOBALS['hk']->doo('zz'));
t(fn()=>$GLOBALS['hk']->apply('tr','s',1));
t(fn()=>$GLOBALS['hk']->apply(t:'tr',v:'s'));
t(fn()=>$GLOBALS['hk']->apply('tr','s',x:1));
t(fn()=>$GLOBALS['hk']->apply('k','s',x:1,y:2));
t(fn()=>$GLOBALS['hk']->fwd('k','s',x:1));
t(fn()=>$GLOBALS['hk']->fwd('tr','s',x:1));
t(fn()=>$GLOBALS['hk']->doo('k','s',x:1));
t(fn()=>(new Wk)->walk(['a','b']));
t(fn()=>(new Wk)->walk(['a','b'],1,2));
t(fn()=>(new Wk)->walk(['a'],...[1,2,3]));
t(fn()=>(new Wk)->walk(['a'],x:1));
t(fn()=>call_user_func_array([new Wk,'walk'],[['a'],1]));
t(fn()=>call_user_func_array([new Wk,'walk'],['els'=>['a','b']]));
t(fn()=>call_user_func_array([new Wk,'walk'],['els'=>['a'],'x'=>1]));
t(fn()=>call_user_func_array([$GLOBALS['hk'],'apply'],['t','s']));
t(fn()=>call_user_func_array([$GLOBALS['hk'],'apply'],['v'=>'s','t'=>'t']));
t(fn()=>call_user_func_array([$GLOBALS['hk'],'apply'],['v'=>'s','t'=>'k','x'=>1,'y'=>2]));
t(fn()=>call_user_func_array([$GLOBALS['hk'],'fwd'],['tr','s','x'=>1]));
t(fn()=>sprintf(...['%s-%s','a','b']));
t(fn()=>array_merge(...[[1],[2]],...[[3]]));
t(fn()=>max(...[1,5,3]));
