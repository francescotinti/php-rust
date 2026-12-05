<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}@ L",$e->getLine()," T",count($e->getTrace())," ",basename($e->getFile()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

class K{ function m($a,$b=2,$c=3){return [$a,$b,$c];} static function s($a,$b=2){return [$a,$b];} function r(&$a,$b=2){$a[]=1;return [$a,$b];}
 function __construct(public $p=null,public $q=null){} function v($a,...$r){return [$a,$r];} function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}}
function uf($a,$b=2){return [$a,$b];}
function ur(&$a,$b=2){$a['z']=1;return [$a,$b];}
t(function(){$o=new K;return @$o->m(b:$u['k'],a:1);});
t(function(){$o=new K;return @$o->m(a:$u['k']['j'],c:1);});
t(function(){$o=new K;return @$o->m(c:$u,a:$w);});
t(function(){$o=new K;$m='m';return @$o->m(b:$o->nope,a:$o->nope2['x']);});
t(function(){return @K::s(b:$u['k'],a:1);});
t(function(){return @K::s(a:$u[0][1]);});
t(function(){$o=new K;$r=$o->r(b:1,a:$u['q']);return [$r,$u];});
t(function(){$o=new K;$r=$o->r(a:$u);return [$r,$u];});
t(function(){$o=new K;$r=$o->r(b:$w['x'],a:$u['q']['r']);return [$r,$u,isset($w)];});
t(function(){$o=@new K(q:$u['k']);return [$o->p,$o->q];});
t(function(){$o=@new K(q:$u['k'],p:$z);return [$o->p,$o->q];});
t(function(){$o=new K;return @$o->v(x:$u['k'],a:$n['j']);});
t(function(){$o=new K;return @$o->v(1,2,x:$u['k']);});
t(function(){$o=new K;return @$o->zz(x:$u['k'],y:1);});
t(function(){return @K::zz(x:$u['k'],y:1);});
t(function(){return @uf(b:$u['k'],a:$v['j']);});
t(function(){$r=ur(b:$u['k']??5,a:$v['j']);return [$r,$v];});
t(function(){$o=new K;$a=[1];$r=$o->r(b:$a[5]??0,a:$a);return [$r,$a];});
t(function(){$o=new K;$a=['x'=>[1]];$r=$o->r(b:7,a:$a['x']);return [$r,$a];});
t(function(){$o=new K;$a=new stdClass;$r=$o->r(b:7,a:$a->list);return [$r,$a];});
t(function(){$o=new K;$x=null;return $o->m(c:$x?->foo,a:$x?->bar['k']);});
t(function(){$o=new K;$f=fn($a,$b=1)=>[$a,$b];return @$f(...['b'=>$u['k'],'a'=>$w]);});
t(function(){$o=new K;return @call_user_func_array([$o,'m'],['c'=>$u['k'],'a'=>$w]);});
t(function(){$o=new K;$s='abc';return $o->m(b:$s[1],a:$s[0]);});
t(function(){$o=new K;$s='abc';return $o->m(b:$s[9],a:$s[0]);});
t(function(){$o=new K;$a=[1,2];return $o->m(...['b'=>$a[1],'a'=>$a[0]]);});
t(function(){$o=new K;return $o->m(b:$u['k'],a:1);});
t(function(){$o=new K;return $o->m(c:$u,a:$w);});
t(function(){return K::s(b:$u['k'],a:1);});
t(function(){$o=new K;return (new K(q:$u['k']))->q;});
t(function(){$o=new K;return [$o?->m(b:$u,a:1)];});
t(function(){$o=null;return [$o?->m(b:$u,a:1)];});
t(function(){static $st;$o=new K;return $o->m(b:$st['k'],a:$st);});
t(function(){global $gg;$o=new K;return $o->m(b:$gg['k'],a:$GLOBALS['nn']);});

