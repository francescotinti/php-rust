<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function s3($a,$b=2,$c=3){return [$a,$b,$c];}
function sv($a,...$r){return [$a,$r];}
class AA implements ArrayAccess,IteratorAggregate{function offsetExists($o):bool{return true;}function offsetGet($o):mixed{return 1;}function offsetSet($o,$v):void{}function offsetUnset($o):void{}function getIterator():Iterator{return new ArrayIterator(['b'=>7,'c'=>8]);}}
class Ob{function m($a,$b=2,$c=3){return [$a,$b,$c];} static function s($a,...$r){return [$a,$r];} function __construct(public $a=0,public $b=0){}}
function gen(){yield 1;yield 'c'=>5;}
function genb(){yield 'c'=>5;yield 1;}
function genk(){yield 0=>1;yield 0=>2;yield 5=>3;}
function gens(){yield '1'=>1;yield 'b'=>2;}
function geno(){yield new stdClass=>1;}
function genf(){yield 1.5=>1;}
t(fn()=>s3(...gen()));
t(fn()=>s3(...genb()));
t(fn()=>s3(...genk()));
t(fn()=>s3(...gens()));
t(fn()=>s3(...geno()));
t(fn()=>s3(...genf()));
t(fn()=>s3(1,...new AA));
t(fn()=>s3(...new ArrayIterator([1,2])));
t(fn()=>s3(...new ArrayObject(['c'=>1,'a'=>2])));
t(fn()=>sv(...gen()));
t(fn()=>sv(...genk(),...gens()));
t(fn()=>(new Ob)->m(...gen()));
t(fn()=>(new Ob)->m(...genb()));
t(fn()=>(new Ob)->m(1,...new AA));
t(fn()=>Ob::s(...genk()));
t(fn()=>Ob::s(...gens()));
t(fn()=>new Ob(...gens())->b);
t(fn()=>(new Ob(...['b'=>4]))->b);
t(function(){$f='s3';return $f(...gen());});
t(function(){$f='s3';return $f(...genb());});
t(function(){$f='s3';return $f(...new AA,...[1]);});
t(function(){$f=s3(...);return $f(...gens());});
t(function(){$f=[new Ob,'m'];return $f(...gen());});
t(function(){$f='Ob::s';return $f(...genk());});
t(function(){$f=fn(...$r)=>$r;return $f(...gens(),...gens());});
t(function(){$a=[1,2];$r=&$a;return s3(...$r);});
t(function(){$a=['c'=>1,'a'=>2];$r=&$a;$f='s3';return $f(...$r);});
t(fn()=>s3(...null));
t(fn()=>s3(...5));
t(fn()=>s3(...'ab'));
t(function(){$f='s3';return $f(...null);});
t(function(){$f='s3';return $f(...new stdClass);});
t(fn()=>s3(...[]));
t(function(){$f='s3';return $f(...[]);});
t(fn()=>s3(...[...[1],...['c'=>9]]));
t(fn()=>s3(...s3(...['c'=>1,'a'=>2])));
t(fn()=>strlen(...['string'=>'abc']));
t(fn()=>str_pad(...['abc',5,'pad_type'=>STR_PAD_LEFT]));
t(function(){$f='str_pad';return $f(...['abc',5,'pad_type'=>STR_PAD_LEFT]);});
t(function(){$g=gen();try{s3(...$g,...$g);}catch(Throwable $e){return get_class($e).':'.$e->getMessage();}});
