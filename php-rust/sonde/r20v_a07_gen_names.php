<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function g1(...$r){yield bt().'|'.json_encode(func_get_args()).func_num_args();yield bt();}
function g2($a,...$r){yield bt();$r['zz']=1;yield bt().'|'.json_encode(func_get_args());}
function g3(int ...$r){yield $r;throw new Exception('g3');}
function g4(...$r){yield from g1(...$r);yield bt();}
class G{function m(...$r){yield bt();} static function s($a=1,...$r){yield bt().func_num_args();}}
function drain($g){$o=[];try{foreach($g as $v)$o[]=$v;}catch(Exception $e){$o[]='EX:'.fr($e->getTrace());}return $o;}
t(fn()=>drain(g1()));
t(fn()=>drain(g1(k:1)));
t(fn()=>drain(g1(1,k:1)));
t(fn()=>drain(g1(...['k'=>1,'j'=>2])));
t(fn()=>drain(call_user_func_array('g1',['k'=>1])));
t(fn()=>drain(call_user_func_array('g1',[1,'k'=>1])));
t(fn()=>drain(g2(1)));
t(fn()=>drain(g2(1,k:1)));
t(fn()=>drain(g2(a:1,k:1)));
t(fn()=>drain(g2(1,2,k:1)));
t(fn()=>drain(g2(k:1)));
t(fn()=>drain(g3(1,k:2)));
t(fn()=>drain(g3(k:2)));
t(fn()=>drain(g3(k:'x')));
t(fn()=>drain(g3(1,k:2,j:'x')));
t(fn()=>drain(g4(k:1)));
t(fn()=>drain(g4(1,k:1)));
t(fn()=>drain((new G)->m(k:1)));
t(fn()=>drain((new G)->m(1,k:1)));
t(fn()=>drain(G::s(k:1)));
t(fn()=>drain(G::s(1,k:1)));
t(fn()=>drain(G::s(a:1,k:1)));
t(fn()=>drain(G::s(...['k'=>1])));
t(fn()=>drain(call_user_func_array('G::s',['k'=>1,'a'=>2])));
t(function(){$g=g1(k:1);$a=g1(1,2);$b=g1();return [$g->current(),$a->current(),$b->current(),$g->current()];});
t(function(){$g=g1(k:1);$g->current();$x=(function(...$r){return bt();})(j:5);$g->next();return [$x,$g->current()];});
t(function(){$g=g2(1,k:1);$o=[$g->current()];$o[]=(function($a=0){return json_encode(func_get_args());})(1,2,3);$g->next();$o[]=$g->current();return $o;});
t(fn()=>iterator_to_array(g1(k:1),false));
t(fn()=>array_map(fn($x)=>$x,iterator_to_array(g4(q:1,w:2),false)));
t(function(){$g=(function(...$r){yield bt();yield json_encode(func_get_args());})(1,k:2);return drain($g);});
