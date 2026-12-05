<?php declare(strict_types=1);
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function d($v){return json_encode($v);}
function vi(int ...$r){return d($r);}
function vf($a=1,float ...$r){return d([$a,$r]);}
function vs(string $a,string ...$r){return d([$a,$r]);}
function vfs(float|string ...$r){return d($r);}
function vn(?int ...$r){return d($r);}
function vr(int &...$r){foreach($r as &$x)$x++;return d($r);}
function vg(int ...$r){yield from $r;}
function vd(#[SensitiveParameter] int ...$r){return d($r);}
class S{function __toString(){return "S";}}
class K{function m(int ...$r){return d($r);} static function s(K ...$r){return count($r);} public $r; function __construct(int ...$r){$this->r=$r;} function __invoke(string ...$r){return d($r);}}
t(fn()=>vi());
t(fn()=>vi(...[]));
t(fn()=>vi(1,"2",3.0));
t(fn()=>vi(1,"x"));
t(fn()=>vi(a:"1",b:"2"));
t(fn()=>vi(a:"x"));
t(fn()=>vi(...['a'=>1],...[]));
t(fn()=>vf());
t(fn()=>vf(1));
t(fn()=>vf(1,2,"3"));
t(fn()=>vf(r:5));
t(fn()=>vf(x:5,a:2));
t(fn()=>vf(x:"q",a:2));
t(fn()=>vs());
t(fn()=>vs("a"));
t(fn()=>vs("a",new S,5));
t(fn()=>vs(new S));
t(fn()=>vs(k:new S,a:5));
t(fn()=>vfs(5,"a",1.5,true));
t(fn()=>vfs());
t(fn()=>vfs(x:5));
t(fn()=>vn(null,1,"2"));
t(fn()=>vn());
t(fn()=>vn([]));
t(function(){$a=1;$b=2;$r=vr($a,$b);return [$r,$a,$b];});
t(function(){$r=vr();return $r;});
t(function(){$a="x";$r=vr($a);return [$r,$a];});
t(fn()=>iterator_to_array(vg()));
t(fn()=>iterator_to_array(vg(1,"2")));
t(fn()=>iterator_to_array(vg(1,"x")));
t(fn()=>vg("x"));
t(fn()=>vd());
t(fn()=>vd(1,"2"));
t(fn()=>(new K)->m());
t(fn()=>(new K)->m(1,"2"));
t(fn()=>(new K)->m(...['a'=>"3"]));
t(fn()=>K::s());
t(fn()=>K::s(new K,new K));
t(fn()=>K::s(new K,new S));
t(fn()=>(new K())->r);
t(fn()=>(new K(1,"2"))->r);
t(fn()=>(new K(x:"2"))->r);
t(fn()=>(new K("z"))->r);
t(fn()=>(new K)());
t(fn()=>(new K)(1,2));
t(fn()=>call_user_func_array('vi',[]));
t(fn()=>call_user_func_array('vi',['a'=>"5"]));
t(fn()=>call_user_func('vi'));
t(fn()=>array_map('vi',[1,2],["3","4"]));
t(fn()=>array_map('vi',[]));
t(function(){$f='vi';return $f();});
t(function(){$f='vi';return $f(...[]);});
t(function(){$f=vi(...);return $f();});
t(function(){$f=fn(int ...$r)=>d($r);return [$f(),$f("1")];});
t(function(){$r=[];for($i=0;$i<3;$i++){$r[]=vi();$r[]=vi($i);}return $r;});

