<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class UA extends ArrayObject { function offsetSet($k,$v):void { parent::offsetSet($k,$v); } function extra($a,$b=1){ return [$a,$b]; } }
class UE extends Exception { }
class UE2 extends Exception { function __construct($m,$x=1,$y=2,$z=3){ parent::__construct($m); $this->z=[$x,$y,$z]; } public $z; }
$N=['message'=>'m']; 
t('exc names', fn()=>(new Exception(code:3,message:'m'))->getCode());
t('exc prev', fn()=>(new Exception(previous:new Exception('p')))->getPrevious()->getMessage());
t('exc spread', fn()=>(new Exception(...$N))->getMessage());
t('exc spread+pos', fn()=>(new Exception(...$N,...[5]))->getCode());
t('exc surplus', fn()=>(new Exception(...$N,...[5,null,7]))->getCode());
t('exc unknown', fn()=>new Exception(...['msg'=>1]));
t('exc dup', fn()=>new Exception('a',message:'b'));
t('UE spread', fn()=>(new UE(...$N,...[5]))->getCode());
t('UE surplus', fn()=>(new UE(...$N,...[5,null,7]))->getCode());
t('UE2 surplus', fn()=>(new UE2(...['m'=>'q'],...[5,6,7,8]))->z);
t('UA extra', fn()=>(new UA)->extra(...['a'=>1],...[2,3]));
t('UA offsetSet', function(){ $o=new UA; $o->offsetSet(...['key'=>'k'],...['v']); return $o->getArrayCopy(); });
t('UA offsetSet names', function(){ $o=new UA; $o->offsetSet(v:'v',k:'k'); return $o->getArrayCopy(); });
t('AO offsetSet names', function(){ $o=new ArrayObject; $o->offsetSet(value:'v',key:'k'); return $o->getArrayCopy(); });
t('AO offsetSet hole', function(){ $o=new ArrayObject; $o->offsetSet(value:'v'); return $o->getArrayCopy(); });
t('AO offsetSet surplus', function(){ $o=new ArrayObject; $o->offsetSet(...['key'=>'k'],...['v','w']); return $o->getArrayCopy(); });
t('AO append name', function(){ $o=new ArrayObject; $o->append(value:1); return $o->getArrayCopy(); });
t('AO append dup', function(){ $o=new ArrayObject; $o->append(...['value'=>1],...['value'=>2]); return $o->getArrayCopy(); });
t('SplStack push', function(){ $o=new SplStack; $o->push(value:1); return $o->top(); });
t('SFA', fn()=>(new SplFixedArray(size:3))->getSize());
t('SFA fromArray', fn()=>SplFixedArray::fromArray(array:[1,2])->getSize());
t('SFA surplus', fn()=>SplFixedArray::fromArray(...['array'=>[1,2]],...[true,3]));
t('DT', fn()=>(new DateTime(datetime:'2020-01-02', timezone:new DateTimeZone('UTC')))->format('Y'));
t('DT cff', fn()=>DateTime::createFromFormat(format:'Y-m-d', datetime:'2021-03-04')->format('m'));
t('DT setDate', fn()=>(new DateTime('2020-01-01'))->setDate(day:5,month:6,year:2001)->format('Ymd'));
t('DT setDate hole', fn()=>(new DateTime('2020-01-01'))->setDate(day:5,year:2001)->format('Ymd'));
t('wm', function(){ $w=new WeakMap; $k=new stdClass; $w->offsetSet(object:$k,value:1); return count($w); });
t('wr', fn()=>WeakReference::create(object:$GLOBALS['x'] = new stdClass)->get()===$GLOBALS['x']);
t('closure bind names', fn()=>Closure::bind(newThis:null, closure:fn()=>1)());
t('closure bindTo names', fn()=>(fn()=>1)->bindTo(newThis:null)());
t('gen send names', function(){ $g=(function(){ $x=yield 1; yield $x; })(); $g->current(); return $g->send(value:5); });
t('ii', fn()=>iterator_to_array(new IteratorIterator(iterator:new ArrayIterator([1,2]))));
t('li', fn()=>iterator_to_array(new LimitIterator(new ArrayIterator([1,2,3]),limit:1,offset:1),false));
t('str builtin', fn()=>str_replace(subject:'abc',search:'b',replace:'x'));
t('str builtin spread', fn()=>str_replace(...['subject'=>'abc','search'=>'b','replace'=>'x']));
t('builtin cufa', fn()=>call_user_func_array('str_pad',['string'=>'a','length'=>3,'pad_type'=>STR_PAD_LEFT]));
t('builtin dup', fn()=>call_user_func_array('strlen',['string'=>'a','x'=>1]));
t('in_array', fn()=>in_array(haystack:[1,'2'],needle:2,strict:true));
t('json flags', fn()=>json_encode(value:[1],flags:JSON_PRETTY_PRINT));
t('array_slice', fn()=>array_slice([1,2,3,4],offset:1,preserve_keys:true));
