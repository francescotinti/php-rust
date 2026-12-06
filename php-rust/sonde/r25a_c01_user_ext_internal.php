<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class E1 extends Exception{}
class E2 extends Exception{function __construct($m='',$c=0,$p=null,public $x=null){parent::__construct($m,$c,$p);}}
class E3 extends RuntimeException{function __construct(...$a){parent::__construct(...$a);}}
class F1 extends SplFixedArray{}
class F2 extends SplFixedArray{function __construct($size=0,$extra=null){parent::__construct($size);$this->e=$extra;} public $e;}
class Q1 extends SplQueue{function enqueue($value,$more=null):void{parent::enqueue($value);}}
class D1 extends DateTime{}
class D2 extends DateTime{function __construct($datetime='2020-01-01',$timezone=null,$z=1){parent::__construct($datetime,$timezone);}  function format($format,$x=null):string{return parent::format($format);}}
class O1 extends SplObjectStorage{}
trait TT{function m($a,$b=2){return [$a,$b,func_get_args()];}}
class W1 extends ArrayIterator{use TT;}
function em($e){return [get_class($e),$e->getMessage(),$e->getCode()];}

t(fn()=>em(new E1(...['message'=>'m'],...[5])));
t(fn()=>em(new E1(...['message'=>'m'],...[5,null])));
t(fn()=>em(new E1(...['message'=>'m'],...[5,null,7])));
t(fn()=>em(new E1(...['code'=>3],...[null])));
t(fn()=>em(new E1(...['code'=>3],...[null,1])));
t(fn()=>em(new E1(...['previous'=>null],...[1])));
t(fn()=>em(new E2(...['m'=>'m'],...[5,null,7])));
t(fn()=>em(new E2(...['m'=>'m'],...[5,null,7,8])));
t(fn()=>em(new E2(...['x'=>1],...[8])));
t(fn()=>(new E2(...['p'=>null],...[8]))->x);
t(fn()=>em(new E3(...['message'=>'m'],...[5])));
t(fn()=>em(new E3(...['message'=>'m'],...[5,null,7])));
t(fn()=>em(new E3(...['zz'=>'m'],...[5])));
t(fn()=>(new F1(...['size'=>3]))->getSize());
t(fn()=>(new F1(...['size'=>3],...[1]))->getSize());
t(fn()=>(new F2(...['size'=>3],...[1]))->e);
t(fn()=>(new F2(...['size'=>3],...[1,2]))->e);
t(fn()=>(new F2(...['extra'=>3],...[1]))->e);
t(fn()=>(function(){$q=new Q1;$q->enqueue(...['value'=>1],...[2]);return count($q);})());
t(fn()=>(function(){$q=new Q1;$q->enqueue(...['value'=>1],...[2,3]);return count($q);})());
t(fn()=>(function(){$q=new SplQueue;$q->enqueue(...['value'=>1],...[2]);return count($q);})());
t(fn()=>(new D1(...['datetime'=>'2020-02-03'],...[null]))->format('Y'));
t(fn()=>(new D1(...['datetime'=>'2020-02-03'],...[null,1]))->format('Y'));
t(fn()=>(new D2(...['datetime'=>'2020-02-03'],...[null,1]))->format('Y'));
t(fn()=>(new D2(...['datetime'=>'2020-02-03'],...[null,1,2]))->format('Y'));
t(fn()=>(new D2)->format(...['format'=>'Y'],...[1]));
t(fn()=>(new D2)->format(...['format'=>'Y'],...[1,2]));
t(fn()=>(new D1('2020-01-01'))->format(...['format'=>'Y'],...[1]));
t(fn()=>(new W1([1]))->m(...['a'=>1],...[5]));
t(fn()=>(new W1([1]))->m(...['a'=>1],...[5,6]));
t(fn()=>(new W1([1]))->m(...['b'=>1],...[5]));
t(fn()=>(new W1([1]))->offsetGet(...['key'=>0],...[5]));
t(fn()=>(function(){$o=new O1;$a=new stdClass;$o->attach(...['object'=>$a],...[1]);return count($o);})());
t(fn()=>(function(){$o=new O1;$a=new stdClass;$o->attach(...['object'=>$a],...[1,2]);return count($o);})());
t(fn()=>(function(){$f=function($a){return [$a,func_get_args()];};$g=Closure::bind($f,new ArrayObject([1]),ArrayObject::class);return $g(...['a'=>1],...[2,3]);})());
t(fn()=>(function(){$f=function($a){return [$a,func_get_args(),count($this)];};return call_user_func_array($f->bindTo(new ArrayIterator([1,2])),['a'=>1,2,3]);})());
