<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map('x',$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}
function p(int|float &...$a){return $a;}
function q(int|float|null &...$a){return $a;}
function r1(int $z, int|float &...$a){return $a;}
class M{function m(int|float &...$a){return $a;} static function s(float|int &...$a){return $a;}}
$cl=function(int|float &...$a){return $a;};
t(function(){$v='1.5';$r=p($v);return [$r,$v];});
t(function(){$v='1.5';$w='2';$r=p($w,$v);return [$r,$v,$w];});
t(function(){$v='1e2';$r=p($v);return [$r,$v];});
t(function(){$v='1.0';$r=q($v);return [$r,$v];});
t(function(){$v=' 1.5';$r=r1(1,$v);return [$r,$v];});
t(function(){$v='1.5';$r=(new M)->m($v);return [$r,$v];});
t(function(){$v='0.5';$r=M::s($v);return [$r,$v];});
t(function(){global $cl;$v='7.25';$r=$cl($v);return [$r,$v];});
t(function(){$v='1.5';$r=call_user_func_array('p',[&$v]);return [$r,$v];});
t(function(){$v='99999999999999999999';$r=p($v);return [$r,$v];});
t(function(){$v='5';$r=p($v);return [$r,$v];});
t(function(){$v=1.5;$r=p($v);return [$r,$v];});
t(function(){$a=['k'=>'2.5'];$r=p($a['k']);return [$r,$a];});
t(function(){$o=new stdClass;$o->x='3.5';$r=p($o->x);return [$r,$o->x];});
t(function(){$v='1.5';$f='p';$r=$f($v);return [$r,$v];});
t(function(){$v='1.5';$f=p(...);$r=$f($v);return [$r,$v];});
t(function(){$v='1.5';$r=p(...[&$v]);return [$r,$v];});
t(function(){$v='4.5';$r=p($v)[0]+1;return [$r,$v+1];});
