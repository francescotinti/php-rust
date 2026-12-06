<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

class Tr{function __destruct(){echo "[d]";}}
function h1(int $a,int $b,int $c=3){return [$a,$b,$c];}
function h2(int $a,$b,int ...$r){return [$a,$b,$r];}
#[\Deprecated("old")] function h3($a,$b,$c=1){return 1;}
function h4($a,$b=new Tr,$c=2){return 1;}
function h5(&$a,$b,$c=1){$a=5;return 1;}
class H{function __construct(public int $a,public $b,public $c=1){} function m(int $a,$b,$c=1){return 1;} static function s($a,int $b,$c=1){return 1;} function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} private function pv($a,$b){return 1;} function __invoke($a,$b,$c=1){return 2;}}
abstract class Ab{abstract function am($a,$b); static function mk(){return new class extends Ab{function am($a,$b,$c=1){return 1;}};}}
interface If1{function im($a,$b);} class Im implements If1{function im($a,$b,$c=5){return [$a,$b,$c];}}
t(fn()=>h1(c:'x',a:1));
t(fn()=>h1(c:'x',b:1));
t(fn()=>h1(a:'x',c:1));
t(fn()=>h1(b:'x',c:1));
t(fn()=>h2(b:1,k:'x'));
t(fn()=>h2(a:'x',k:'y'));
t(fn()=>h2(a:1,k:'y'));
t(function(){$r=[];set_error_handler(function($n,$s)use(&$r){$r[]=$s;return true;});try{h3(c:1,a:2);}catch(Error $e){$r[]=$e->getMessage();}restore_error_handler();return $r;});
t(function(){$r=[];set_error_handler(function($n,$s)use(&$r){$r[]=$s;return true;});try{h3(b:1);}catch(Error $e){$r[]=$e->getMessage();}restore_error_handler();return $r;});
t(function(){$r=[];set_error_handler(function($n,$s)use(&$r){$r[]=$s;return true;});try{h3(1);}catch(Error $e){$r[]=$e->getMessage();}restore_error_handler();return $r;});
t(function(){$r=[];set_error_handler(function($n,$s)use(&$r){$r[]=$s;return true;});try{$r[]=h3(1,2);}catch(Error $e){$r[]=$e->getMessage();}restore_error_handler();return $r;});
t(function(){set_error_handler(function($n,$s){throw new Exception('H:'.$s);});try{return h3(c:1,a:2);}finally{restore_error_handler();}});
t(fn()=>h4(c:1));
t(fn()=>h4(c:1,a:new Tr));
t(fn()=>h1(new Tr,c:1));
t(fn()=>h1(c:new Tr,a:1));
t(function(){$v=1;try{h5(c:2,a:$v);}catch(Error $e){return [$e->getMessage(),$v];}});
t(function(){$v=1;try{h5(b:2);}catch(Error $e){return [$e->getMessage(),$v];}});
t(fn()=>new H(c:1,a:'x'));
t(fn()=>new H(c:1,b:'x'));
t(fn()=>new H(...['c'=>1,'a'=>1]));
t(fn()=>(new H(1,2))->m(c:1,a:'x'));
t(fn()=>(new H(1,2))->m(c:1,b:'x'));
t(fn()=>H::s(c:1,b:'x'));
t(fn()=>H::s(c:1,a:'x'));
t(fn()=>(new H(1,2))->zz(c:1,a:'x'));
t(fn()=>H::zz(c:1,a:'x'));
t(fn()=>(new H(1,2))->pv(b:1));
t(fn()=>call_user_func_array(new H(1,2),['c'=>1,'a'=>2]));
t(fn()=>call_user_func_array([new H(1,2),'pv'],['b'=>1]));
t(fn()=>call_user_func_array([new H(1,2),'nope'],['b'=>1]));
t(fn()=>call_user_func_array('H::nope',['b'=>1,'a'=>2]));
t(fn()=>Ab::mk()->am(c:1,a:2));
t(fn()=>Ab::mk()->am(b:1));
t(fn()=>(new Im)->im(c:1,b:2));
t(fn()=>(new Im)->im(b:2,a:1));
t(function(){try{h1(c:1,a:2);}catch(Error $e){try{h1(b:1);}catch(Error $f){return [$e->getLine(),$f->getLine(),$f->getPrevious()];}}});
t(function(){try{try{h1(c:1,a:2);}finally{echo "[f]";}}catch(Error $e){return $e->getMessage();}});
