<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
trait TC{function __call($n,$x){return ['T',$n,$x,func_get_args()];} static function __callStatic($n,$x){return ['TS',$n,$x];}}
class M{use TC; private function priv($a=1,$b=2){return 'priv';} protected function prot($a=1,$b=2){return 'prot';} private static function spriv($a=1){return 'spriv';}
 function viaThis(...$x){return $this->zz(...$x);} function viaSelf(...$x){return self::zz(...$x);} function viaStatic(...$x){return static::zz(...$x);} static function sviaSelf(...$x){return self::zz(...$x);} static function sviaStatic(...$x){return static::zz(...$x);}
 function viaLit(...$x){return self::zz(...$x,q: 1);} static function sviaLit(...$x){return static::zz(...$x,q: 1);}}
class N extends M{function viaParent(...$x){return parent::zz(...$x);} static function sviaParent(...$x){return parent::zz(...$x);} function viaParentLit(...$x){return parent::zz(...$x,q: 2);}}
enum EN{case A; use TC;}
interface I{} class K implements I{use TC;}
$M=new M;$N=new N;$zz='zz';$K=new K;

t(fn()=>$M->priv(...['b'=>1],...['b'=>2]));
t(fn()=>$M->prot(...['b'=>1],...['b'=>2]));
t(fn()=>M::spriv(...['b'=>1],...['b'=>2]));
t(fn()=>$M->viaThis(...['b'=>1],...['b'=>2]));
t(fn()=>$M->viaSelf(...['b'=>1],...['b'=>2]));
t(fn()=>$M->viaStatic(...['b'=>1],...['b'=>2]));
t(fn()=>M::sviaSelf(...['b'=>1],...['b'=>2]));
t(fn()=>M::sviaStatic(...['b'=>1],...['b'=>2]));
t(fn()=>$M->viaLit(...['b'=>1],...['b'=>2]));
t(fn()=>M::sviaLit(...['b'=>1],...['b'=>2]));
t(fn()=>$N->viaParent(...['b'=>1],...['b'=>2]));
t(fn()=>N::sviaParent(...['b'=>1],...['b'=>2]));
t(fn()=>$N->viaParentLit(...['b'=>1],...['b'=>2]));
t(fn()=>EN::A->zz(...['b'=>1],...['b'=>2]));
t(fn()=>EN::zz(...['b'=>1],...['b'=>2]));
t(fn()=>$K->zz(...['b'=>1],...['b'=>2]));
t(fn()=>K::zz(...['b'=>1],...['b'=>2]));
t(fn()=>[$M,'priv'](...['b'=>1],...['b'=>2]));
t(fn()=>($M->priv(...))(...['b'=>1],...['b'=>2]));
t(fn()=>(M::spriv(...))(...['b'=>1],...['b'=>2]));
t(fn()=>(EN::zz(...))(...['b'=>1],...['b'=>2]));
t(fn()=>$N->zz(...['b'=>1],...['b'=>2]));
t(fn()=>N::zz(...['b'=>1],...['b'=>2]));
t(fn()=>$M->$zz(...['b'=>1],...['b'=>2]));
t(fn()=>call_user_func([$M,'priv'],...['b'=>1],...['b'=>2]));
t(fn()=>call_user_func('M::spriv',...['b'=>1],...['b'=>2]));
t(fn()=>array_map([$M,'zz'],...['b'=>1],...['b'=>2]));
t(fn()=>(new ReflectionMethod('M','__call'))->invoke($M,'zz',[...['b'=>1],...['b'=>2]]));
