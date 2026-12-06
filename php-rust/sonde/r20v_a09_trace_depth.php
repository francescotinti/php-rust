<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function d0(...$r){throw new Exception('d0');}
function d1(...$r){return d0(...$r);}
function d2($a=0,...$r){return d1(...$r);}
function d3(...$r){return call_user_func_array('d2',$r);}
function d4(...$r){return bt();}
function d5(...$r){return d4(...$r);}
function d6($a,...$r){return d5(x:$a,...$r);}
function ts(callable $f){try{$f();}catch(Throwable $e){return preg_replace(['~/[^ (]*/~','/\(\d+\)/'],['',''],explode("\n#",$e->getTraceAsString())[0].' ## '.(explode("\n#",$e->getTraceAsString())[1]??''));}}
class D{function m(...$r){return d0(...$r);} static function s(...$r){return (new D)->m(...$r);} function __call($n,$a){return d0(...$a);}}
t(fn()=>d1(k:1));
t(fn()=>d1(1,k:1));
t(fn()=>d2(k:1));
t(fn()=>d2(1,k:1));
t(fn()=>d2(1,2,k:1,j:2));
t(fn()=>d3(k:1));
t(fn()=>d3(1,2,k:1));
t(fn()=>d3(a:1,k:1));
t(fn()=>d5(k:1));
t(fn()=>d5(1,k:1));
t(fn()=>d5(...[1,2,'k'=>3]));
t(fn()=>(new D)->m(k:1));
t(fn()=>D::s(k:1));
t(fn()=>D::s(1,k:1));
t(fn()=>(new D)->zz(1,2));
t(fn()=>call_user_func_array('D::s',['k'=>1,'j'=>2]));
t(fn()=>call_user_func_array('d1',['k'=>1,'j'=>2]));
t(fn()=>ts(fn()=>d0()));
t(fn()=>ts(fn()=>d0(1,2)));
t(fn()=>ts(fn()=>d1(1,2)));
t(fn()=>ts(fn()=>d2(1,2)));
t(fn()=>ts(fn()=>d2()));
t(fn()=>array_map(fn($x)=>d5(k:$x),[1,2]));
t(fn()=>array_map('d5',[1,2],[3,4]));
t(function(){$a=[3,1,2];usort($a,function(...$r){static $o;$o??=d5(...$r);$GLOBALS['uo']=$o;return 0;});return $GLOBALS['uo'];});
t(fn()=>(function(...$r){return d5(...$r);})(k:1,j:2));
t(fn()=>(function(...$r){return d5(...$r);})(1,k:1));
t(fn()=>(fn(...$r)=>d5(...$r))(k:1));
t(fn()=>(static fn($a=1,...$r)=>d5(...$r))(k:1,a:2));
t(function(){$o=new class{function __invoke(...$r){return d5(...$r);}};return [$o(k:1),$o(1,k:1)];});
