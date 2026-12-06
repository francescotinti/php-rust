<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
function h($a,$b,$c=0){return [$a,$b,$c];} function hr(&$a,$b,$c){return 1;} function o1($a=1,$b){return [$a,$b];}
function gg(&$a,$b){$x=yield 1;return $x;}
class F{function m($a,$b){return Fiber::suspend([$a,$b]);} function sp(...$r){return $r;}}
t(function(){$f=new Fiber(function(){try{call_user_func_array('hr',['a'=>1]);}catch(Throwable $e){$x=Fiber::suspend(get_class($e));return $x.'!';}});$r=$f->start();$f->resume('z');return [$r,$f->getReturn()];});
t(function(){$f=new Fiber(function(){try{h(b:1);}catch(Throwable $e){$x=Fiber::suspend($e->getMessage());return $x;}});$r=$f->start();$f->resume('z');return [$r,$f->getReturn()];});
t(function(){$f=new Fiber(function(){$o=new F;try{$o->sp(...['x'=>1,2]);}catch(Throwable $e){$x=Fiber::suspend($e->getMessage());return $x;}});$r=$f->start();$f->resume('z');return [$r,$f->getReturn()];});
t(function(){$f=new Fiber(fn()=>o1(1));try{$f->start();}catch(Throwable $e){return [get_class($e),$f->isTerminated()];}});
t(function(){$f=new Fiber('o1');try{$f->start(1);}catch(Throwable $e){return [get_class($e),$f->isTerminated()];}});
t(function(){$f=new Fiber('o1');return [$f->start(1,2),$f->getReturn()];});
t(function(){$f=new Fiber('h');try{$f->start(...['b'=>1]);}catch(Throwable $e){return [get_class($e),$e->getMessage()];} return $f->getReturn();});
t(function(){$f=new Fiber('h');try{$f->start(...['b'=>1,'a'=>2]);}catch(Throwable $e){return [get_class($e),$e->getMessage()];} return $f->getReturn();});
t(function(){$f=new Fiber(function(){$o=new F;return $o->m(...[1,2]);});$r=$f->start();$f->resume('q');return [$r,$f->getReturn()];});
t(function(){$f=new Fiber(function(){$o=new F;return $o->m(...['b'=>1,'a'=>2]);});$r=$f->start();$f->resume('q');return [$r,$f->getReturn()];});
t(function(){$g=(function(){try{call_user_func_array('hr',['a'=>1]);}catch(Throwable $e){yield get_class($e);} try{h(c:1);}catch(Throwable $e){yield $e->getMessage();} yield 'end';})();return iterator_to_array($g,false);});
t(function(){$g=(function(){yield from [1]; try{$f='gg';$f(...['a'=>1]);}catch(Throwable $e){yield $e->getMessage();} return 5;})();$o=[];foreach($g as $v)$o[]=$v;$o[]=$g->getReturn();return $o;});
t(function(){$g=call_user_func_array('gg',['a'=>1,'b'=>2]);$o=[$g->current()];$g->send('s');$o[]=$g->getReturn();return $o;});
t(function(){$x=1;$g=call_user_func_array('gg',['b'=>2,'a'=>&$x]);return [$g->current(),$g instanceof Generator];});
t(function(){$g=call_user_func_array('gg',['b'=>2]);return 'made';});
t(function(){$f='gg';$g=$f(...['a'=>1]);return 'made';});
t(fn()=>array_map(fn($x)=>iterator_to_array((function($a=1,$b){yield $a;yield $b;})(...$x),false),[[1,2],[3,4]]));
t(fn()=>array_map(fn($x)=>iterator_to_array((function($a=1,$b){yield $a;yield $b;})(...$x),false),[[1,2],[3]]));
t(fn()=>array_map(fn($x)=>iterator_to_array((function($a=1,$b){yield $a;yield $b;})(...$x),false),[[1,2],['b'=>3]]));
