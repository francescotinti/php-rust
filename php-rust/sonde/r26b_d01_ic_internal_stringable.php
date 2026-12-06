<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function ty($f){return (new ReflectionFunction($f))->getParameters()[0]->getType();}
class MyIt extends ArrayIterator{}
t(fn()=>count(new ArrayObject([1],0,ty(fn(ArrayIterator $x)=>1))));
t(fn()=>count(new ArrayObject([1],0,ty(fn(MyIt $x)=>1))));
t(fn()=>count(new ArrayObject([1],0,ty(fn(?MyIt $x)=>1))));
t(fn()=>count(new ArrayObject([1],0,ty(fn(int $x)=>1))));
t(fn()=>ty(fn(MyIt $x)=>1) instanceof Stringable);
t(fn()=>count(new ArrayObject([1],0,simplexml_load_string('<a>ArrayIterator</a>'))));
t(fn()=>count(new ArrayObject([1],0,simplexml_load_string('<a><b>MyIt</b></a>')->b)));
t(fn()=>count(new ArrayObject([1],0,new SplFileInfo('ArrayIterator'))));
t(fn()=>new SplFileInfo('x') instanceof Stringable);
t(fn()=>count(new ArrayObject([1],0,new ReflectionClass('MyIt'))));
t(fn()=>count(new ArrayObject([1],0,new SplFileObject('php://memory'))));
t(fn()=>count(new ArrayObject([1],0,new class extends Exception{function __toString():string{return 'MyIt';}})));
t(fn()=>count(new ArrayObject([1],0,new class('MyIt') extends SplFileInfo{})));
t(fn()=>count(new ArrayObject([1],0,new class{function __call($n,$a){return 'MyIt';}})));
t(fn()=>count(new ArrayObject([1],0,new class implements Stringable{function __toString():string{return 'myit';}})));
t(function(){$d=new DOMDocument;$d->loadXML('<a>MyIt</a>');return count(new ArrayObject([1],0,simplexml_import_dom($d)));});
t(fn()=>count(new ArrayObject([1],0,new ReflectionMethod('MyIt','count'))));
t(fn()=>count(new ArrayObject([1],0,new ReflectionProperty('Exception','message'))));
t(fn()=>count(new ArrayObject([1],0,ty(fn(ArrayIterator|array $x)=>1))));
t(fn()=>count(new ArrayObject([1],0,ty(fn(self $x)=>1))));
t(fn()=>count(new ArrayObject([1],0,new SplTempFileObject())));
t(fn()=>count(new ArrayObject([1],0,new DirectoryIterator('.'))));
t(fn()=>count(new ArrayObject([1],0,new SplFileInfo('MyIt'))));
t(fn()=>count(new ArrayObject([1],0,(new SplFileInfo('/a/b/MyIt'))->getFileInfo())));
