<?php
namespace {
function t($n,$f){ echo "\n#$n "; try { $r=$f(); if($r instanceof Generator){ $r=iterator_to_array($r,false); } echo '|',is_object($r)?get_class($r):json_encode($r); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(),'@',$e->getLine(); } echo ' ;'; }

set_error_handler(function($no,$s,$f,$l){ echo "[E$no:$s@$l]"; return true; });
#[\Deprecated] function d0(){ return 0; }
#[\Deprecated(message: "m", since: "1.2")] function d1($a=1){ return $a; }
#[\Deprecated("g")] function dg(){ yield 1; }
class DC { #[\Deprecated("meth")] function m(){ return 'm'; } #[\Deprecated("st")] static function s(){ return 's'; } #[\Deprecated] function __construct(){ } #[\Other] function o(){ return 'o'; } }
}
namespace NS1 { class Deprecated { } }
namespace { 
#[\NS1\Deprecated] function nd(){ return 'nd'; }
t(1,fn()=>d0()); t(2,fn()=>d1(5)); t(3,fn()=>iterator_to_array(dg())); t(4,fn()=>(new DC)->m()); t(5,fn()=>DC::s()); t(6,fn()=>(new DC)->o()); t(7,fn()=>nd());
t(8,fn()=>array_map('d1',[1,2])); t(9,fn()=>call_user_func('d0')); t(10,function(){ $f=d1(...); return $f(3); }); t(11,fn()=>@d0());
t(12,fn()=>d1(d0())); t(13,fn()=>(new ReflectionFunction('d1'))->invoke(4)); t(14,fn()=>count((new ReflectionFunction('d1'))->getAttributes()));
t(15,function(){ set_error_handler(function($no,$s){ throw new ErrorException($s); }); try { return d0(); } catch(ErrorException $e){ return 'c:'.$e->getMessage(); } finally { restore_error_handler(); } });
t(16,fn()=>new ArrayObject([1,2], ArrayObject::ARRAY_AS_PROPS));
t(17,fn()=>(new ArrayObject(['a'=>1], 0, 'ArrayIterator'))->getArrayCopy());
t(18,fn()=>new ArrayObject([], 0, 'stdClass'));
t(19,fn()=>new ArrayObject(5));
t(20,fn()=>new ArrayObject([], 'x'));
t(21,fn()=>iterator_to_array(new ArrayObject(new ArrayObject([1,2]))));
t(22,fn()=>(new class([1]) extends ArrayObject { function __construct($a){ parent::__construct($a, 1); } })->getFlags());
t(23,fn()=>unserialize(serialize(new ArrayObject([1,2])))->count());
t(24,function(){ $o=new stdClass; $o->a=1; $o->self=$o; $s=serialize([$o,$o]); $u=unserialize($s); return $u[0]===$u[1] && $u[0]->self===$u[0]; });
t(25,function(){ $c=new class { public $a; public $b; function __sleep(){ return ['a','b']; } }; $x=[1]; $c->a=&$x; $c->b=&$x; $u=unserialize(serialize($c)); $u->a[]=2; return $u->b; });
t(26,function(){ $c=new class { public $a; function __serialize(): array { $v=new stdClass; return ['p'=>$v,'q'=>$v]; } function __unserialize(array $d): void { $this->a=$d['p']===$d['q']; } }; return unserialize(serialize($c))->a; });
t(27,fn()=>get_class());
t(28,fn()=>(new class { function g(){ return (fn()=>get_class())(); } })->g()===(new ReflectionClass('stdClass'))->getName());
t(29,fn()=>(new ReflectionMethod('\\DC','m'))->class);
t(30,fn()=>(new ReflectionMethod('DC::s'))->getClosure()());
echo "\n#31 end\n";
}
