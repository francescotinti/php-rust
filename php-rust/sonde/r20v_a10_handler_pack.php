<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function h($no,$s){$GLOBALS['H'][]=preg_replace('/ in .*/','',$s).'<'.bt().'>';return true;}
function i1(int ...$r){return $r;}
function i2($a,int ...$r){return [$a,$r];}
function i3(string ...$r){return $r;}
function wr($f){$GLOBALS['H']=[];set_error_handler('h');try{$r=$f();}finally{restore_error_handler();}return [$r,$GLOBALS['H']];}
function thr($no,$s){throw new ErrorException($s);}
function wt($f){set_error_handler('thr');try{return $f();}finally{restore_error_handler();}}
t(fn()=>wr(fn()=>i1(1.0,k:2.0)));
t(fn()=>wr(fn()=>i1(k:'5',j:'6')));
t(fn()=>wr(fn()=>i1(1,k:'5 a')));
t(fn()=>wr(fn()=>i1(k:null)));
t(fn()=>wr(fn()=>i2(1,k:'5')));
t(fn()=>wr(fn()=>i2(a:1,k:'5',j:true)));
t(fn()=>wr(fn()=>i3(k:5,j:1.5)));
t(fn()=>wr(fn()=>i3(1,k:null)));
t(fn()=>wr(fn()=>call_user_func_array('i1',['k'=>'5'])));
t(fn()=>wr(fn()=>call_user_func_array('i2',[1,2,'k'=>'5'])));
t(fn()=>wt(fn()=>i1(k:'5')));
t(fn()=>wt(fn()=>i1(1,k:2)));
t(fn()=>wt(fn()=>i3(k:null)));
t(fn()=>wt(fn()=>i1(k:'x')));
t(fn()=>wr(fn()=>i1(...['k'=>'7'])));
t(fn()=>wr(fn()=>i1(...[1,'k'=>'7'])));
t(fn()=>wr(function(){$f='i1';return $f(...['k'=>'7','j'=>8]);}));
t(fn()=>wr(function(){$f='i2';return $f(...['k'=>'7','a'=>8]);}));
t(fn()=>wr(fn()=>(function(int ...$r){return bt();})(k:'1')));
t(fn()=>wr(fn()=>(function(int ...$r){return bt();})(1,k:'1')));
t(fn()=>wr(fn()=>(function(int ...$r){trigger_error('u');return 1;})(k:'1')));
t(fn()=>wr(fn()=>(function(int ...$r){trigger_error('u');return 1;})(1,2)));
t(fn()=>wr(fn()=>(function($a=1,...$r){trigger_error('u');return 1;})(k:'1',j:2)));
t(fn()=>wr(fn()=>(function($a=1,...$r){$r['q']=1;trigger_error('u');return 1;})()));
t(fn()=>wr(fn()=>(function($a=1,...$r){$r['q']=1;trigger_error('u');return 1;})(k:5)));
t(fn()=>wr(fn()=>(function($a=1,...$r){return $u;})(k:5)));
t(fn()=>wr(fn()=>(function(...$r){return $r['nope'];})(k:5)));
t(fn()=>wr(fn()=>(function(...$r){return 1/1+intdiv(1,1)+(int)'1'+$r['k']+[] ;})(k:5)));
