<?php
function t($f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*| in \/.*? on line \d+/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];set_error_handler(function($no,$s){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function o1($a=1,$b){return [$a,$b];}
function o3($a,$b=2,$c){return [$a,$b,$c];}
function o4($a=1,$b=2,$c,$d=4){return [$a,$b,$c,$d];}
function on(?stdClass $a=null,$b){return [$a===null,$b];}
function ov($a=1,$b,...$r){return [$a,$b,$r];}
function orf(&$a=1,$b){return [$a,$b];}
function og($a=1,$b){yield [$a,$b];}
function ot(int $a=1,string $b){return [$a,$b];}
class O{public $v;function __construct($a=1,$b){$this->v=[$a,$b];} function m($a=1,$b){return [$a,$b];} static function s($a,$b=2,$c){return [$a,$b,$c];} function __call($n,$x){return [$n,$x];} static function g($a=1,$b){yield [$a,$b];}}
$cl=function($a=1,$b){return [$a,$b];};
$ar=fn($a=1,$b)=>[$a,$b];

foreach(['o1','o3','o4','on','ov','orf','og','ot'] as $f){ t(function()use($f){$r=new ReflectionFunction($f);$o=[$r->getNumberOfParameters(),$r->getNumberOfRequiredParameters()];foreach($r->getParameters() as $p){$o[]=[$p->getName(),$p->isOptional(),$p->isDefaultValueAvailable(),$p->allowsNull(),$p->isVariadic()];}return $o;}); }
foreach(['__construct','m','s','g'] as $m){ t(function()use($m){$r=new ReflectionMethod('O',$m);$o=[$r->getNumberOfRequiredParameters()];foreach($r->getParameters() as $p){$o[]=[$p->getName(),$p->isOptional(),$p->isDefaultValueAvailable()];}return $o;}); }
t(function()use($cl){$r=new ReflectionFunction($cl);return [$r->getNumberOfRequiredParameters(),$r->getParameters()[0]->isOptional()];});
t(function()use($cl){ob_start();var_dump($cl);return preg_replace('/#\d+/','#N',preg_replace('/\s+/',' ',ob_get_clean()));});
t(fn()=>(new ReflectionFunction('o1'))->invoke(5));
t(fn()=>(new ReflectionFunction('o1'))->invokeArgs([5,6]));
t(fn()=>(new ReflectionFunction('o1'))->invokeArgs([]));
t(fn()=>(new ReflectionClass('O'))->newInstanceArgs([5])->v);
t(fn()=>(new ReflectionClass('O'))->newInstance(5,6)->v);
t(fn()=>(new ReflectionMethod('O','m'))->invoke(new O(1,2),5));
t(function(){try{o1(5);}catch(ArgumentCountError $e){return [$e->getLine()>0,count($e->getTrace())>0,$e->getTrace()[0]['function'],$e->getTrace()[0]['args']??null];}});
t(function(){try{o1(a:5);}catch(ArgumentCountError $e){return [$e->getMessage()===preg_replace('/x/','',$e->getMessage()),$e->getTrace()[0]['function']];}});
t(function(){try{o1(b:5);}catch(ArgumentCountError $e){return [$e->getMessage(),$e->getTrace()[0]['function']];}});
t(fn()=>(function($a=1,$b){return func_get_args();})(5,6));
t(fn()=>(function($a=1,$b){return func_num_args();})(5,6));
t(fn()=>is_callable('o1'));
t(fn()=>o1(...)(5,6));
t(fn()=>o1(...)(5));
t(fn()=>(new O(1,2))->nope(a:1));
abstract class AB{abstract function m($a=1,$b);} class AC extends AB{function m($a=1,$b){return [$a,$b];}}
interface IB{function q($a=1,$b);} class IC implements IB{function q($a=1,$b=3){return [$a,$b];}}
t(fn()=>(new AC)->m(5)); t(fn()=>(new AC)->m(5,6)); t(fn()=>(new IC)->q(5)); t(fn()=>(new IC)->q()); t(fn()=>(new IC)->q(b:5));
trait TR{function tm($a=1,$b){return [$a,$b];}} class TC{use TR;}
t(fn()=>(new TC)->tm(5)); t(fn()=>(new TC)->tm(a:5)); t(fn()=>(new TC)->tm(b:5)); t(fn()=>(new TC)->tm(5,6));
enum EN{case A; function em($a=1,$b){return [$a,$b];} static function es($a=1,$b){return [$a,$b];}}
t(fn()=>EN::A->em(5)); t(fn()=>EN::es(a:5)); t(fn()=>EN::es(5,6));
class PH{public function __construct(public int $a=1,public string $b){}} t(fn()=>get_object_vars(new PH(5))); t(fn()=>get_object_vars(new PH(a:5))); t(fn()=>get_object_vars(new PH(b:'x'))); t(fn()=>get_object_vars(new PH(5,'x')));
