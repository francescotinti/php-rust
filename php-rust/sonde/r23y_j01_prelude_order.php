<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
enum Z:int{case Zero=0;case One=1;} enum S:string{case Emp='';case A='a';}
$fa=new SplFixedArray(2);$ao=new ArrayObject(['x'=>1]);$st=new SplStack;$ai=new ArrayIterator([1,2,3]);$z='Z';$from='from';

t(fn()=>Z::from(...['k'=>1,5]));
t(fn()=>S::from(...['k'=>1,'q']));
t(fn()=>Z::from(...['value'=>7,5]));
t(fn()=>$z::from(...['k'=>1,5]));
t(fn()=>Z::$from(...['k'=>1,5]));
t(fn()=>[Z::class,'from'](...['k'=>1,5]));
t(fn()=>(Z::from(...))(...['k'=>1,5]));
t(fn()=>call_user_func_array('Z::from',['k'=>1,5]));
t(fn()=>Z::tryFrom(...['k'=>1,5]));
t(fn()=>Z::from(...['k'=>5]));
t(fn()=>Z::from(...['k'=>5],...['j'=>6]));
t(fn()=>Z::from(...['k'=>5],...['k'=>6]));
t(fn()=>Z::from(...['k'=>9],...[0]));
t(fn()=>Z::from(...['value'=>9],...[0]));
t(fn()=>$fa->offsetGet(...['k'=>0,7]));
t(fn()=>$fa->offsetSet(...['k'=>0,7,8]));
t(fn()=>$fa->setSize(...['k'=>1,-5]));
t(fn()=>$ao->offsetGet(...['k'=>'x','nope']));
t(fn()=>$ai->seek(...['k'=>0,99]));
t(fn()=>$st->offsetGet(...['k'=>0,7]));
t(fn()=>$ao->setFlags(...['k'=>0,'bad']));
t(fn()=>(new ReflectionClass(...['k'=>'Z','Nope']))->name);
t(fn()=>(new ReflectionMethod(...['k'=>'Z','from','nope']))->name);
t(fn()=>(new ReflectionClass('Z'))->getMethod(...['k'=>'from','nope'])->name);
t(fn()=>(new ReflectionClass('Z'))->getConstant(...['k'=>'One','nope']));
t(fn()=>(new SplFixedArray(...['k'=>2,-1]))->getSize());
t(fn()=>(new ArrayObject(...['k'=>[1],'bad']))->count());
t(fn()=>(new ArrayIterator(...['k'=>[1],5,6,7]))->count());
t(fn()=>(new LimitIterator(...['k'=>$ai,-1]))->valid());
t(fn()=>iterator_count(new LimitIterator(...['k'=>$ai,0,-5])));
t(fn()=>(new SplObjectStorage)->offsetGet(...['k'=>new stdClass,5]));
t(fn()=>(new DateTime(...['k'=>'2020-01-01','garbage']))->format('Y'));
t(fn()=>(new DateTimeZone(...['k'=>'UTC','Bad/Zone']))->getName());
t(fn()=>(new DateInterval(...['k'=>'P1D','bad']))->d);
t(fn()=>Closure::fromCallable(...['k'=>'strlen','nope'])('abc'));
t(fn()=>(new ReflectionFunction(...['k'=>'strlen','nope']))->name);
t(fn()=>(new ReflectionProperty(...['k'=>'Exception','message','x']))->name);
