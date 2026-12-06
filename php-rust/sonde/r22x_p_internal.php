<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
class X extends Exception{function __construct(...$a){parent::__construct(...$a);}}
class AO extends ArrayObject{}
t(fn()=>(array)new ArrayObject(...['flags'=>0],...[]));
t(fn()=>(array)new ArrayObject(...[[1,2]],...['flags'=>1]));
t(fn()=>(new ArrayObject(...[[1,2]],...['flags'=>1]))->getFlags());
t(fn()=>(array)new AO(...[[3]],...['flags'=>2]));
t(fn()=>(new Exception(...['m'],...['code'=>3]))->getCode());
t(fn()=>(new Exception(...['message'=>'m'],...['code'=>3]))->getMessage());
t(fn()=>(new X(...['m'],...['code'=>3]))->getCode());
t(fn()=>(new X(...['message'=>'m','code'=>4]))->getCode());
t(fn()=>(new X(...['code'=>4],...['message'=>'q']))->getMessage());
t(fn()=>(new DateTime(...['2020-01-02'],...['timezone'=>new DateTimeZone('UTC')]))->format('Y-m-d'));
t(fn()=>DateTime::createFromFormat(...['Y-m-d'],...['2020-01-02'])->format('Y'));
t(fn()=>DateTime::createFromFormat(...['format'=>'Y-m-d'],...['datetime'=>'2020-01-02'])->format('Y'));
t(fn()=>(new ArrayIterator(...[[1,2,3]]))->count());
t(fn()=>(new SplFixedArray(...['size'=>3]))->getSize());
t(fn()=>(new SplObjectStorage)->count(...[]));
t(fn()=>str_replace(...['a','b'],...['subject'=>'abc']));
t(fn()=>implode(...[','],...[[1,2]]));
t(fn()=>array_slice(...[[1,2,3,4]],...['offset'=>1],...['length'=>2]));
t(fn()=>in_array(...[1],...['haystack'=>[1,2]]));
t(fn()=>(new ArrayObject([3,1,2]))->offsetGet(...['key'=>1]));
t(fn()=>(new ArrayObject([3,1,2]))->offsetGet(...[1],...[]));
t(fn()=>json_encode(...[[1]],...['flags'=>0]));
t(fn()=>json_encode(...['value'=>[1]],...['flags'=>0]));
t(fn()=>intdiv(...[7],...['num2'=>2]));
t(fn()=>intdiv(...['num1'=>7],...['num2'=>2]));
t(fn()=>max(...[1,2],...[3]));
t(fn()=>sprintf(...['%d-%d'],...[1,2]));
t(fn()=>array_merge(...[[1]],...[[2]]));
t(fn()=>(new ReflectionClass('ArrayObject'))->newInstance(...[[1]],...['flags'=>0])->count());
t(fn()=>(function(){$a=[3,1,2];usort(...[&$a],...[fn($x,$y)=>$x<=>$y]);return $a;})());
t(fn()=>strlen(...['string'=>'abc']));
t(fn()=>str_pad(...['x',5],...['pad_string'=>'-']));
t(fn()=>number_format(...[1234.5],...['decimals'=>1]));
t(fn()=>array_fill(...['start_index'=>0],...['count'=>2,'value'=>'v']));
t(fn()=>round(...[1.55],...['precision'=>1]));
