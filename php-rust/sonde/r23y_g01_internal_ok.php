<?php
set_error_handler(function($no,$s){global $W;$W[]=preg_replace('/, called in.*/','',$s);return true;});
function t(callable $f){static $n=0;global $W;$W=[];$n++;try{$r=$f();$s="ok ".json_encode($r);}catch(\Throwable $e){$s=get_class($e).": ".preg_replace('/, called in.*/','',$e->getMessage())." @".$e->getLine();}echo "#$n $s",$W?" W=".json_encode($W):"","\n";}
class X extends Exception{} class AO extends ArrayObject{}
enum E:int{case A=1;case B=2;}
$ao=new ArrayObject([1,2,3]);$f1='str_replace';$f2='implode';$f3='array_slice';$f4='in_array';$f5='str_pad';$f6='explode';$f7='max';$f8='array_fill';$f9='range';$fa='substr';$fb='strtr';$fc='number_format';$fd='array_search';$fe='json_encode';$ff='round';
$dt=new DateTime('2020-01-02 03:04:05');$ai=new ArrayIterator([3,1,2]);$sq=new SplQueue;$so=new SplObjectStorage;$cl=fn($x)=>$x*2;

t(fn()=>$f1(...['search'=>'a'],...['b','abc']));
t(fn()=>$f1(...['search'=>'a','replace'=>'b'],...['abc']));
t(fn()=>$f1(...['a','b'],...['subject'=>'abc']));
t(fn()=>$f1(...['subject'=>'abc','search'=>'a','replace'=>'b']));
t(fn()=>$f2(...['separator'=>','],...[[1,2]]));
t(fn()=>$f3(...['array'=>[1,2,3,4]],...[1,2]));
t(fn()=>$f3(...[[1,2,3,4]],...['offset'=>1],...[2]));
t(fn()=>$f3(...['array'=>[1,2,3,4],'offset'=>1],...[2]));
t(fn()=>$f4(...['needle'=>2],...[[1,2]]));
t(fn()=>$f5(...['string'=>'a'],...[3,'-']));
t(fn()=>$f6(...['separator'=>','],...['a,b']));
t(fn()=>$f6(...['separator'=>',','string'=>'a,b'],...[1]));
t(fn()=>$f7(...['value'=>1],...[5]));
t(fn()=>$f8(...['start_index'=>0],...[2,'x']));
t(fn()=>$f9(...['start'=>1],...[3]));
t(fn()=>$fa(...['string'=>'hello'],...[1,2]));
t(fn()=>$fb(...['string'=>'hello'],...['l','L']));
t(fn()=>$fc(...['num'=>1234.5],...[1]));
t(fn()=>$fd(...['needle'=>2],...[[1,2]]));
t(fn()=>$fe(...['value'=>[1]],...[0]));
t(fn()=>$ff(...['num'=>1.555],...[2]));
t(fn()=>$ao->offsetSet(...['key'=>'x'],...['v'])??(array)$ao);
t(fn()=>$ao->offsetGet(...['key'=>1]));
t(fn()=>$ao->offsetExists(...['key'=>1],...[]));
t(fn()=>$dt->format(...['format'=>'Y'],...[]));
t(fn()=>$dt->setDate(...['year'=>2021],...[2,3])->format('Y-m-d'));
t(fn()=>$dt->setTime(...['hour'=>1],...[2],...[3])->format('H:i:s'));
t(fn()=>DateTime::createFromFormat(...['format'=>'Y-m-d'],...['2020-05-06'])->format('Y'));
t(fn()=>(new X(...['message'=>'m'],...[7]))->getCode());
t(fn()=>(new X(...['message'=>'m'],...[7],...['previous'=>null]))->getCode());
t(fn()=>(new X(...['code'=>3],...[]))->getCode());
t(fn()=>count(new AO(...['array'=>[1,2]],...[0])));
t(fn()=>count(new ArrayObject(...['array'=>[1,2]],...[0])));
t(fn()=>(new ArrayIterator(...['array'=>[1,2]],...[0]))->count());
t(fn()=>(new SplFixedArray(...['size'=>3],...[]))->getSize());
t(fn()=>E::from(...['value'=>2],...[])->name);
t(fn()=>E::tryFrom(...['value'=>9],...[]));
t(fn()=>$cl->__invoke(...['x'=>4],...[]));
t(fn()=>$cl->call(new stdClass,...['x'=>4]));
t(fn()=>array_map(...['callback'=>$cl],...[[1,2]]));
t(fn()=>$sq->push(...['value'=>1],...[])??count($sq));
t(fn()=>iterator_to_array(...['iterator'=>$ai],...[false]));
t(fn()=>array_map(...['callback'=>null],...[[1],[2]]));
t(fn()=>(new DateTimeImmutable(...['datetime'=>'2020-01-01'],...[new DateTimeZone('UTC')]))->format('Y e'));
t(fn()=>(new DateTimeZone(...['timezone'=>'UTC'],...[]))->getName());
t(fn()=>(new ReflectionClass(...['objectOrClass'=>'X'],...[]))->getShortName());
t(fn()=>(new ReflectionMethod(...['objectOrMethod'=>'X'],...['getCode']))->name);
