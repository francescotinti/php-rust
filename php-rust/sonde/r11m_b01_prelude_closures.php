<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

class MyFixed extends SplFixedArray{ function offsetGet($index):mixed{return "my:".parent::offsetGet($index);} }
class MyFixed2 extends SplFixedArray{}
class MyAO extends ArrayObject{ function offsetSet(mixed $key, mixed $value):void{parent::offsetSet($key,"w:$value");} }
class MyAO2 extends ArrayObject{}
class MyEx extends Exception{}
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=$a->offsetGet(...);return call_user_func_array($f,['index'=>1]);});
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=$a->offsetGet(...);return $f(...['index'=>2]);});
t(function(){$a=SplFixedArray::fromArray([7,8,9]);$f=Closure::fromCallable([$a,'offsetGet']);return call_user_func_array($f,['index'=>1]);});
t(function(){$f=SplFixedArray::fromArray(...);return call_user_func_array($f,['array'=>[1,2],'preserveKeys'=>false])->toArray();});
t(function(){$f=xml_error_string(...);return call_user_func_array($f,['error_code'=>2]);});
t(function(){$f='xml_error_string';return $f(...['error_code'=>2]);});
t(function(){$f=hash_file(...);return call_user_func_array($f,['algo'=>'crc32b','filename'=>__FILE__,'binary'=>false,'options'=>[]])===hash_file('crc32b',__FILE__);});
t(function(){$a=new MyFixed(3);$a[0]=5;return call_user_func_array([$a,'offsetGet'],['index'=>0]);});
t(function(){$a=new MyFixed2(3);$a[0]=5;return call_user_func_array([$a,'offsetGet'],['index'=>0]);});
t(function(){$a=new MyFixed2(3);$a[0]=5;$f=$a->offsetGet(...);return $f(...['index'=>0]);});
t(function(){$a=new MyFixed2(3);call_user_func_array([$a,'offsetSet'],['index'=>1,'value'=>'v']);return $a->toArray();});
t(function(){$a=new MyFixed2(3);call_user_func_array([$a,'offsetSet'],['value'=>'v','index'=>1]);return $a->toArray();});
t(function(){$a=new MyAO([]);call_user_func_array([$a,'offsetSet'],['value'=>'v','key'=>'k']);return $a->getArrayCopy();});
t(function(){$a=new MyAO2([]);call_user_func_array([$a,'offsetSet'],['value'=>'v','key'=>'k']);return $a->getArrayCopy();});
t(function(){$a=new MyAO2([]);call_user_func_array([$a,'offsetSet'],['key'=>'k','value'=>'v']);return $a->getArrayCopy();});
t(function(){$a=new ArrayObject(['x'=>1]);$f=$a->offsetExists(...);return [$f(...['key'=>'x']),call_user_func_array($f,['key'=>'y'])];});
t(function(){$a=new ArrayObject([3,1,2]);call_user_func_array([$a,'uasort'],['callback'=>fn($x,$y)=>$x<=>$y]);return $a->getArrayCopy();});
t(function(){$a=new ArrayIterator([3,1,2]);$f=$a->seek(...);$f(...['offset'=>2]);return $a->current();});
t(function(){$d=new DateTime('2020-01-02 03:04:05 UTC');return call_user_func_array([$d,'format'],['format'=>'Y-m-d']);});
t(function(){$d=new DateTime('2020-01-02 03:04:05 UTC');$f=$d->format(...);return $f(...['format'=>'H:i']);});
t(function(){$d=new DateTimeImmutable('2020-01-02 03:04:05 UTC');return call_user_func_array([$d,'setDate'],['day'=>9,'month'=>8,'year'=>2001])->format('Y-m-d');});
t(function(){$d=new DateTimeImmutable('2020-01-02 03:04:05 UTC');return call_user_func_array([$d,'setTime'],['hour'=>1,'minute'=>2])->format('H:i:s');});
t(function(){$d=new DateTimeImmutable('2020-01-02 03:04:05 UTC');$f=$d->modify(...);return $f(...['modifier'=>'+1 day'])->format('Y-m-d');});
t(function(){return call_user_func_array('DateTime::createFromFormat',['format'=>'Y-m-d H:i:s','datetime'=>'2021-02-03 00:00:00','timezone'=>new DateTimeZone('UTC')])->format('c');});
t(function(){$f=DateTime::createFromFormat(...);return call_user_func_array($f,['datetime'=>'2021-02-03 00:00:00','format'=>'Y-m-d H:i:s','timezone'=>new DateTimeZone('UTC')])->format('c');});
t(function(){return call_user_func_array('date_create',['datetime'=>'2021-02-03','timezone'=>new DateTimeZone('UTC')])->format('Y');});
t(function(){$e=new MyEx(...['message'=>'m','code'=>3]);return [$e->getMessage(),$e->getCode()];});
t(function(){$e=new MyEx(...['code'=>3,'message'=>'m']);return [$e->getMessage(),$e->getCode()];});
t(function(){$e=new Exception(...['code'=>3,'previous'=>new MyEx('p')]);return [$e->getMessage(),$e->getCode(),$e->getPrevious()->getMessage()];});
t(function(){$r=new ReflectionMethod('MyAO','offsetSet');$f=$r->getNumberOfParameters(...);return $f(...[]);});
t(function(){$r=new ReflectionClass('MyAO');return call_user_func_array([$r,'hasMethod'],['name'=>'offsetSet']);});
t(function(){$r=new ReflectionClass('MyAO');$f=$r->getMethod(...);return $f(...['name'=>'offsetSet'])->name;});
t(function(){$r=new ReflectionClass('MyEx');return call_user_func_array([$r,'newInstance'],['message'=>'zz'])->getMessage();});
t(function(){$r=new ReflectionProperty('Exception','message');$e=new MyEx('q');$f=$r->getValue(...);return $f(...['object'=>$e]);});
t(function(){$g=(function(){$x=yield 1;yield $x;})();$g->current();$f=$g->send(...);return $f(...['value'=>'sent']);});
t(function(){$g=(function(){try{yield 1;}catch(Exception $e){yield $e->getMessage();}})();$g->current();return call_user_func_array([$g,'throw'],['exception'=>new Exception('thr')]);});
t(function(){$s=new SplObjectStorage;$o=new stdClass;call_user_func_array([$s,'attach'],['object'=>$o,'info'=>'i']);return $s[$o];});
t(function(){$s=new SplObjectStorage;$o=new stdClass;$f=$s->offsetSet(...);$f(...['object'=>$o,'info'=>'i2']);return $s[$o];});
t(function(){$q=new SplPriorityQueue;call_user_func_array([$q,'insert'],['priority'=>1,'value'=>'a']);call_user_func_array([$q,'insert'],['value'=>'b','priority'=>2]);return $q->extract();});
t(function(){$h=new SplDoublyLinkedList;$f=$h->push(...);$f(...['value'=>4]);call_user_func_array([$h,'add'],['index'=>0,'value'=>3]);return iterator_to_array($h);});
t(fn()=>e());

