<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

class T{public int $i=5; public float $f=1.5; public ?int $ni=null; public int|string $is='7'; public string $s='9'; public static int $si=3; public static string $ss='4'; public array $arr=['1','2']; public bool $b=true; public int|float $n=2;}
function qi(int &...$a){return $a;}
function pf(float &...$a){return $a;}
function ps(string &...$a){return $a;}
function pif(int|float &...$a){return $a;}
function pn(?int &...$a){return $a;}
function pb(bool &...$a){return $a;}
class M{function m(int &...$a){return $a;} static function s(float &...$a){return $a;}}
t(function(){$o=new T;$r=qi($o->i);return [$r,$o->i];});
t(function(){$o=new T;$r=pf($o->f);return [$r,$o->f];});
t(function(){$o=new T;$v='3';$r=qi($o->i,$v);return [$r,$o->i,$v];});
t(function(){$o=new T;$v='3';$r=qi($v,$o->i);return [$r,$o->i,$v];});
t(function(){$o=new T;$v='3';$w=&$o->i;$r=qi($v);return [$r,$o->i,$v];});
t(function(){$o=new T;$v='3';$w=&$o->s;$r=qi($v);return [$r,$o->s,$v];});
t(function(){$o=new T;$w=&$o->s;$v=4;$r=pf($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v=4;$r=ps($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v='4.5';$r=pif($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v=true;$r=qi($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v=null;$r=pn($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v=1;$r=pb($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$a=['1','2'];$r=qi($a[0],$a[1]);return [$r,$a];});
t(function(){$o=new T;$w=&$o->s;$a=['1','2'];$r=qi(...[&$a[0],&$a[1]]);return [$r,$a];});
t(function(){$o=new T;$w=&$o->s;$q=new stdClass;$q->p='8';$r=qi($q->p);return [$r,$q->p];});
t(function(){$o=new T;$r=qi($o->n);return [$r,$o->n];});
t(function(){$o=new T;$r=pif($o->n);return [$r,$o->n];});
t(function(){$o=new T;$r=pif($o->i);return [$r,$o->i];});
t(function(){$o=new T;$r=qi($o->is);return [$r,$o->is];});
t(function(){$o=new T;$r=ps($o->is);return [$r,$o->is];});
t(function(){$o=new T;$o->is=5;$r=ps($o->is);return [$r,$o->is];});
t(function(){$o=new T;$r=qi(T::$si);return [$r,T::$si];});
t(function(){$o=new T;$r=ps(T::$ss);return [$r,T::$ss];});
t(function(){$o=new T;$r=pn($o->ni);return [$r,$o->ni];});
t(function(){$o=new T;$r=pn($o->ni,$o->i);return [$r,$o->ni,$o->i];});
t(function(){$o=new T;$r=pb($o->b);return [$r,$o->b];});
t(function(){$o=new T;$r=(new M)->m($o->i);return [$r,$o->i];});
t(function(){$o=new T;$r=M::s($o->f);return [$r,$o->f];});
t(function(){$o=new T;$w=&$o->i;$v='6';$r=(new M)->m($v,$w);return [$r,$v,$w,$o->i];});
t(function(){$o=new T;$w=&$o->s;unset($w);$v='6';$r=qi($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;unset($o);$v='6';$r=qi($v);return [$r,$v,$w];});
t(function(){$o=new T;$w=&$o->s;$v='6';$r=qi($v,$v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$g=function()use(&$v){return qi($v);};$v='12';$r=$g();return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$GLOBALS['gg']='15';$r=qi($GLOBALS['gg']);return [$r,$GLOBALS['gg']];});
t(function(){$o=new T;$w=&$o->s;static $sv='16';$r=qi($sv);return [$r,$sv];});
t(function(){$o=new T;$w=&$o->s;$v='abc';$r=qi($v);return [$r,$v];});
t(function(){$o=new T;$w=&$o->s;$v='1';$u='abc';try{qi($v,$u);}catch(TypeError $e){return [$e->getMessage(),$v,$u];}});
