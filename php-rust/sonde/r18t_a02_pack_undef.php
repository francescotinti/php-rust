<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

class K{} class K2 extends K{} interface I{} class KI implements I{}
enum E{case A;}
function qi(int &...$a){return $a;}
function pn(?int &...$a){return $a;}
function pin(int|null &...$a){return $a;}
function pa(array &...$a){return $a;}
function pna(?array &...$a){foreach($a as &$e){$e=[1];}return $a;}
function pk(K &...$a){return $a;}
function pnk(?K &...$a){return $a;}
function pIx(I &...$a){return $a;}
function pe(E &...$a){return $a;}
function pc(callable &...$a){return count($a);}
function pit(iterable &...$a){return $a;}
function pm(mixed &...$a){return $a;}
function po(object &...$a){return $a;}
function pst(string|int &...$a){return $a;}
function pfalse(int|false &...$a){return $a;}
function pcl(Closure &...$a){return count($a);}
class S{function m(self &...$a){return $a;} static function mk(self|K &...$a){return count($a);} function p(?self &...$a){return $a;}}
t(function(){$r=qi($u);return [$r,$u];});
t(function(){$r=pn($u);return [$r,$u];});
t(function(){$r=pin($u,$w);return [$r,$u,$w];});
t(function(){$r=pa($u);return [$r,$u];});
t(function(){$r=pna($u,$w);return [$r,$u,$w];});
t(function(){$a=[];$r=pn($a['k'],$a[3]);return [$r,$a];});
t(function(){$o=new stdClass;$r=pn($o->k);return [$r,$o];});
t(function(){$a=[];$r=qi($a['k']);return [$r,$a];});
t(function(){$k=new K2;$r=pk($k);return [$r,$k];});
t(function(){$k=new K2;$j=new KI;$r=pk($k,$j);return [$r];});
t(function(){$r=pnk($u,$k);return [$r,$u];});
t(function(){$j=new KI;$r=pIx($j);return $r;});
t(function(){$j=new K;$r=pIx($j);return $r;});
t(function(){$e=E::A;$r=pe($e);return count($r);});
t(function(){$e='A';$r=pe($e);return count($r);});
t(function(){$c='strlen';$d=fn()=>1;$r=pc($c,$d);return [$r,$c];});
t(function(){$c='nope_fn';$r=pc($c);return [$r,$c];});
t(function(){$c=[1];$d=new ArrayIterator([]);$r=pit($c,$d);return count($r);});
t(function(){$c='s';$r=pit($c);return $r;});
t(function(){$c='s';$r=pm($c,$u);return [$r,$u];});
t(function(){$c=new K;$r=po($c);return $r;});
t(function(){$c=5;$r=po($c);return $r;});
t(function(){$c=5.0;$d=true;$r=pst($c,$d);return [$r,$c,$d];});
t(function(){$c=5.5;$r=pst($c);return [$r,$c];});
t(function(){$c=false;$d='7';$r=pfalse($c,$d);return [$r,$c,$d];});
t(function(){$c=true;$r=pfalse($c);return [$r,$c];});
t(function(){$c=fn()=>1;$r=pcl($c);return $r;});
t(function(){$c='strlen';$r=pcl($c);return $r;});
t(function(){$s=new S;$r=$s->m($s);return $r;});
t(function(){$s=new S;$k=new K;$r=$s->m($k);return $r;});
t(function(){$s=new S;$r=S::mk($s);return $r;});
t(function(){$s=new S;$r=$s->p($u,$s);return $r;});
t(function(){$r=call_user_func_array('pn',[null,5,'6']);return $r;});
t(function(){$r=call_user_func_array('pa',[[1],'x']);return $r;});
t(function(){$r=call_user_func_array('pk',[new K,'k'=>new K2]);return $r;});
t(function(){$r=call_user_func_array('pk',['k'=>new K2,'j'=>5]);return $r;});
t(function(){$v='5';$r=qi(n:$v);return [$r,$v];});
t(function(){$v='5';$w='x';$r=qi(n:$v,m:$w);return [$r,$v];});
