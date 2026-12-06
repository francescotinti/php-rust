<?php declare(strict_types=1);
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

class T{public int $i=5; public float $f=1.5; public string $s='9'; public int|float $n=2; public float|string $fs='a';}
function qi(int &...$a){return $a;}
function pf(float &...$a){return $a;}
function pfs(float|string &...$a){return $a;}
function pnf(?float &...$a){return $a;}
function pif(int|float &...$a){return $a;}
class M{function m(float &...$a){return $a;} static function s(float|string &...$a){return $a;} function __invoke(float &...$a){return $a;}}
t(function(){$v=5;$r=pf($v);return [$r,$v];});
t(function(){$v='5';$r=pf($v);return [$r,$v];});
t(function(){$v='5';$r=qi($v);return [$r,$v];});
t(function(){$v=5;$r=pfs($v);return [$r,$v];});
t(function(){$v=5;$r=pnf($v,$u);return [$r,$v,$u];});
t(function(){$v=5;$r=pif($v);return [$r,$v];});
t(function(){$o=new T;$r=pf($o->i);return [$r,$o->i];});
t(function(){$o=new T;$r=pf($o->n);return [$r,$o->n];});
t(function(){$o=new T;$r=pfs($o->n);return [$r,$o->n];});
t(function(){$o=new T;$r=pfs($o->i);return [$r,$o->i];});
t(function(){$o=new T;$w=&$o->s;$v=5;$r=pf($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->i;$v=5;$r=pf($v,$w);return [$r,$v,$w,$o->i];});
t(function(){$o=new T;$w=&$o->n;$r=pf($w);return [$r,$w,$o->n];});
t(function(){$o=new T;$o->fs=1.0;$w=&$o->n;$r=pf($w,$o->fs);return [$r,$w,$o->n,$o->fs];});
t(function(){$v=5;$r=(new M)->m($v);return [$r,$v];});
t(function(){$v=5;$r=M::s($v);return [$r,$v];});
t(function(){$v=5;$r=(new M)($v);return [$r,$v];});
t(function(){$v=5;$r=call_user_func_array('pf',[&$v]);return [$r,$v];});
t(function(){$v=5;$r=call_user_func_array('pf',[$v]);return [$r,$v];});
t(function(){$v=5;$r=call_user_func_array('pf',['k'=>&$v]);return [$r,$v];});
t(function(){$v=5;$f='pf';$r=$f($v);return [$r,$v];});
t(function(){$v=5;$f=pf(...);$r=$f($v);return [$r,$v];});
t(function(){$v=5;$f=fn(float &...$a)=>$a;$r=$f($v);return [$r,$v];});
t(function(){$a=[1,2,'3'];try{pf($a[0],$a[1],$a[2]);}catch(TypeError $e){return [$e->getMessage(),$a];}});
t(function(){$a=[1,2.5,3];$r=pf($a[0],$a[1],$a[2]);return [$r,$a];});
t(function(){$a=[1,2];foreach($a as &$e){pf($e);}unset($e);return $a;});
t(function(){$v=PHP_INT_MAX;$r=pf($v);return [$r,$v];});
t(function(){$v=true;$r=pf($v);return [$r,$v];});
t(function(){$v=null;$r=pf($v);return [$r,$v];});
t(function(){$v=5;$r=pf(x:$v);return [$r,$v];});
t(function(){$v=1.0;$r=qi($v);return [$r,$v];});
t(function(){$v=1;$r=pif($v);$w=2.0;$r2=pif($w);return [$r,$r2,$v,$w];});
