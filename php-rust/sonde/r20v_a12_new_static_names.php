<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
class N{public $v;function __construct(public int $a=0,...$r){$this->v=[func_num_args(),func_get_args(),bt()];} static function mk(...$r){return new static(...$r);} static function mk2(...$r){return new self(...$r);} static function tr(...$r){throw new Exception('n');}}
class N2 extends N{function __construct(...$r){parent::__construct(...$r);}}
class N3 extends N{function __construct($x=1,...$r){parent::__construct($x,...$r);$this->v[]=bt();}}
abstract class Ab{abstract function m($a,...$r); static function s(...$r){return static::class.bt();}}
class Ab2 extends Ab{function m($a,...$r){return bt().func_num_args();}}
interface I{function m($a=1,...$r);}
class Im implements I{function m($a=1,...$r){return bt().json_encode(func_get_args());}}
trait Tr{function tm(...$r){return bt().json_encode(func_get_args());} static function ts($a=1,...$r){return bt();}}
class Tu{use Tr;}
enum E{case A; static function s(...$r){return bt();} function m($a=0,...$r){return bt().func_num_args();}}
t(fn()=>(new N(k:1))->v);
t(fn()=>(new N(1,k:1))->v);
t(fn()=>(new N(1,2,k:1))->v);
t(fn()=>(new N(a:1,k:1))->v);
t(fn()=>(new N(...['k'=>1]))->v);
t(fn()=>N::mk(k:1)->v);
t(fn()=>N::mk(1,k:1)->v);
t(fn()=>N::mk2(1,2,k:1)->v);
t(fn()=>N2::mk(k:1)->v);
t(fn()=>(new N2(k:1))->v);
t(fn()=>(new N2(1,k:1))->v);
t(fn()=>(new N3(k:1))->v);
t(fn()=>(new N3(1,k:1))->v);
t(fn()=>(new N3(x:1,k:1,j:2))->v);
t(fn()=>N::tr(k:1));
t(fn()=>N2::tr(1,k:1));
t(fn()=>Ab2::s(k:1));
t(fn()=>(new Ab2)->m(1,k:1));
t(fn()=>(new Ab2)->m(a:1,k:1));
t(fn()=>(new Ab2)->m(k:1));
t(fn()=>(new Im)->m(k:1));
t(fn()=>(new Im)->m(1,2,k:1));
t(fn()=>(new Tu)->tm(k:1));
t(fn()=>(new Tu)->tm(1,k:1));
t(fn()=>Tu::ts(k:1));
t(fn()=>Tu::ts(1,2,k:1));
t(fn()=>E::s(k:1));
t(fn()=>E::A->m(k:1));
t(fn()=>E::A->m(1,2,k:1));
t(fn()=>call_user_func_array([E::A,'m'],['k'=>1]));
t(fn()=>call_user_func_array('E::s',[1,'k'=>1]));
t(fn()=>(new ReflectionClass('N'))->newInstance(1,2)->v[0]);
