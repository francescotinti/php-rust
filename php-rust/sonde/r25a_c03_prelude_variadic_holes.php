<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class U{function m($a,$b=2){return func_get_args();} static function s($a){return func_get_args();} function __construct(public $p=1,public $q=2){}}
function uf($a,$b=2){return [$a,$b];}

t(fn()=>(new ReflectionMethod('U','m'))->invoke(...['object'=>new U],...[1,2]));
t(fn()=>(new ReflectionMethod('U','m'))->invoke(...['object'=>new U],...[1,2,3,4]));
t(fn()=>(new ReflectionMethod('U','s'))->invoke(...['object'=>null],...[1]));
t(fn()=>(new ReflectionFunction('uf'))->invoke(...['a'=>1],...[2]));
t(fn()=>(new ReflectionFunction('uf'))->invoke(...[1],...['b'=>5]));
t(fn()=>(new ReflectionFunction('uf'))->invokeArgs(...['args'=>[1,2]],...[3]));
t(fn()=>(new ReflectionFunction('uf'))->invokeArgs(...['args'=>[1,2]]));
t(fn()=>(new ReflectionClass('U'))->newInstance(...['p'=>5],...[6])->q);
t(fn()=>(new ReflectionClass('U'))->newInstanceArgs(...['args'=>[5]],...[6])->p);
t(fn()=>(new ReflectionClass('U'))->newInstanceArgs(...['args'=>[5]])->p);
t(fn()=>(new ReflectionClass('U'))->hasMethod(...['name'=>'m'],...[6]));
t(fn()=>(new ReflectionClass('U'))->hasMethod(...['name'=>'m']));
t(fn()=>(new ReflectionClass('U'))->getMethod(...['name'=>'m'],...[6])->name);
t(fn()=>(new ReflectionClass(...['objectOrClass'=>'U'],...[1]))->name);
t(fn()=>(new ReflectionProperty(...['class'=>'U'],...['p']))->name);
t(fn()=>(new ReflectionProperty(...['class'=>'U'],...['p',1]))->name);
t(fn()=>(new ReflectionProperty(...['property'=>'p'],...['U']))->name);
t(fn()=>(new DateTime('2020-01-01'))->setDate(...['year'=>2021],...[2,3])->format('Y-m-d'));
t(fn()=>(new DateTime('2020-01-01'))->setDate(...['year'=>2021,'month'=>2],...[3])->format('Y-m-d'));
t(fn()=>(new DateTime('2020-01-01'))->setDate(...['year'=>2021,'month'=>2,'day'=>3],...[3])->format('Y-m-d'));
t(fn()=>(new DateTime('2020-01-01'))->setDate(...['month'=>2],...[3])->format('Y-m-d'));
t(fn()=>(new DateTime('2020-01-01'))->setDate(...['day'=>2],...[3])->format('Y-m-d'));
t(fn()=>(new DateTime('2020-01-01'))->setTime(...['hour'=>1,'minute'=>2],...[3])->format('H:i:s'));
t(fn()=>(new DateTime('2020-01-01'))->setTime(...['hour'=>1,'minute'=>2],...[3,4])->format('H:i:s'));
t(fn()=>(new DateTime('2020-01-01'))->setTime(...['minute'=>2],...[3])->format('H:i:s'));
t(fn()=>(function(){$a=new SplFixedArray(3);$a->offsetSet(...['index'=>0],...[5]);return $a[0];})());
t(fn()=>(function(){$a=new ArrayObject([]);$a->offsetSet(...['key'=>'k'],...[5]);return $a['k'];})());
t(fn()=>(function(){$a=new ArrayObject([]);$a->offsetSet(...['key'=>'k'],...[5,6]);return $a['k'];})());
t(fn()=>(function(){$a=new ArrayObject([]);$a->offsetSet(...['value'=>'k'],...[5]);return $a->getArrayCopy();})());
t(fn()=>(function(){$a=new SplObjectStorage;$o=new stdClass;$a->offsetSet(...['object'=>$o],...[5]);return $a[$o];})());
t(fn()=>(function(){$a=new SplObjectStorage;$o=new stdClass;$a->offsetSet(...['info'=>1],...[$o]);return count($a);})());
t(fn()=>(new DateTimeZone(...['timezone'=>'UTC']))->getName());
t(fn()=>DateTime::createFromFormat(...['format'=>'Y-m-d'],...['2020-02-03'])->format('Y'));
t(fn()=>DateTime::createFromFormat(...['format'=>'Y-m-d'],...['2020-02-03',null])->format('Y'));
t(fn()=>DateTime::createFromFormat(...['format'=>'Y-m-d'],...['2020-02-03',null,1])->format('Y'));
t(fn()=>DateTime::createFromFormat(...['datetime'=>'2020-02-03'],...['Y-m-d'])->format('Y'));
t(fn()=>(new SplPriorityQueue)->insert(...['value'=>1],...[2]));
t(fn()=>(new SplPriorityQueue)->insert(...['value'=>1],...[2,3]));
t(fn()=>(new SplPriorityQueue)->insert(...['priority'=>1],...[2]));
t(fn()=>WeakReference::create(...['object'=>new stdClass],...[])::class);
t(fn()=>iterator_count(new IteratorIterator(...['iterator'=>new ArrayIterator([1,2])],...[null])));
