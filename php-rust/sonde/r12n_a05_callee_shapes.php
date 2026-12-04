<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

class P{ private function m($a,&...$r){return 'P'.j([$a,$r]);} function fc(){return $this->m(...);} function fc2(){return Closure::fromCallable([$this,'m']);}
 private static function ps($a,$b=2){return 'Pps'.j([$a,$b]);} static function fps(){return self::ps(...);} function bound(){return function($a,$b='d'){return get_class($this).j([$a,$b]);};}
 function st(){return static function($a,$b='d'){return j([$a,$b]);};}
 protected function pr($a,$b=1){return 'Ppr'.j([$a,$b]);} function fpr(){return [$this,'pr'];} function callpr($args){return call_user_func_array([$this,'pr'],$args);} function callps($args){return call_user_func_array('self::ps',$args);} function callps2($args){return call_user_func_array([self::class,'ps'],$args);} function callst($args){return call_user_func_array('static::ps',$args);} }
class C extends P{ function m($a,...$r){return 'C'.j([$a,$r]);} }
class Inv{function __invoke($x,$y=2){return j([$x,$y]);}}
function uf($a,$b=2){return j([$a,$b]);}
function &rf(&$a,$b=2){$a.=$b;return $a;}
set_error_handler(function($n,$s){echo "[W:$s]";return true;});
t(fn()=>call_user_func_array((new C)->fc(),['a'=>1,'z'=>2]));
t(fn()=>call_user_func_array((new C)->fc2(),['a'=>1,'z'=>2]));
t(fn()=>call_user_func_array((new P)->fc(),['a'=>1,'z'=>2]));
t(function(){$z=5;return call_user_func_array((new P)->fc(),['a'=>1,'z'=>&$z]);});
t(fn()=>call_user_func_array((new C)->fc(),[1,2]));
t(function(){$f=(new C)->fc();return $f(...['a'=>1,'q'=>2]);});
t(fn()=>call_user_func_array(P::fps(),['b'=>1,'a'=>0]));
t(fn()=>call_user_func_array(P::fps(),['a'=>0]));
t(fn()=>call_user_func_array(P::fps(),['c'=>0]));
t(fn()=>call_user_func_array((new P)->bound(),['b'=>1,'a'=>0]));
t(fn()=>call_user_func_array((new C)->bound(),['a'=>0]));
t(fn()=>call_user_func_array((new P)->st(),['b'=>1,'a'=>0]));
t(fn()=>call_user_func_array([(new P)->st(),'__invoke'],['b'=>1,'a'=>0]));
t(fn()=>call_user_func_array([(new P)->bound(),'__INVOKE'],['a'=>0]));
t(fn()=>call_user_func_array([(new P)->bound(),'call'],['a'=>0]));
t(fn()=>call_user_func_array([new Inv,'__invoke'],['y'=>1,'x'=>0]));
t(fn()=>call_user_func_array(new Inv,['y'=>1,'x'=>0]));
t(fn()=>call_user_func_array((new Inv)(...),['y'=>1,'x'=>0]));
t(fn()=>call_user_func_array((new Inv)->__invoke(...),['y'=>1,'x'=>0]));
t(fn()=>call_user_func_array((new P)->fpr(),['b'=>5,'a'=>0]));
t(fn()=>(new P)->callpr(['b'=>5,'a'=>0]));
t(fn()=>(new C)->callpr(['b'=>5,'a'=>0]));
t(fn()=>(new P)->callps(['b'=>5,'a'=>0]));
t(fn()=>(new P)->callps2(['b'=>5,'a'=>0]));
t(fn()=>(new C)->callst(['b'=>5,'a'=>0]));
t(fn()=>call_user_func_array('P::ps',['a'=>0]));
t(fn()=>call_user_func_array(['P','ps'],['a'=>0]));
t(fn()=>call_user_func_array('UF',['b'=>1,'a'=>0]));
t(fn()=>call_user_func_array('\uf',['b'=>1,'a'=>0]));
t(fn()=>call_user_func_array('\\UF',['B'=>1,'a'=>0]));
t(fn()=>call_user_func_array('uf',['A'=>0]));
t(function(){$f='uf';$r=&$f;return call_user_func_array($r,['b'=>1,'a'=>0]);});
t(function(){$f='uf';$arr=[&$f];return call_user_func_array($arr[0],['b'=>1,'a'=>0]);});
t(function(){$o=new Inv;$cb=[&$o,'__invoke'];return call_user_func_array($cb,['y'=>1,'x'=>0]);});
t(function(){$m='__invoke';$cb=[new Inv,&$m];return call_user_func_array($cb,['y'=>1,'x'=>0]);});
t(function(){$s='x';return call_user_func_array('rf',['a'=>$s,'b'=>'y']);});
t(function(){$s='x';call_user_func_array('rf',['a'=>&$s,'b'=>'y']);return $s;});
t(function(){$s='x';call_user_func_array('rf',['b'=>'y','a'=>&$s]);return $s;});
t(function(){$s='x';$f=rf(...);call_user_func_array($f,['b'=>'y','a'=>&$s]);return $s;});
t(function(){$s='x';$f=rf(...);call_user_func_array($f,['b'=>'y','a'=>$s]);return $s;});
t(function(){$s='x';$f='rf';$f(...['b'=>'y','a'=>$s]);return $s;});
t(fn()=>call_user_func_array(uf(...),['b'=>1,'a'=>0,'c'=>3]));
t(fn()=>call_user_func_array(strtoupper(...),['string'=>'a']));
t(fn()=>call_user_func_array('str_replace',['subject'=>'aXa','search'=>'X','replace'=>'-']));
t(fn()=>call_user_func_array(str_replace(...),['subject'=>'aXa','search'=>'X','replace'=>'-']));
t(fn()=>call_user_func_array([new ArrayObject([1,2,3]),'count'],[]));
t(fn()=>call_user_func_array([new ArrayObject([1,2,3]),'offsetGet'],['key'=>1]));
t(fn()=>call_user_func_array((new ArrayObject([1,2,3]))->offsetGet(...),['key'=>1]));
t(fn()=>call_user_func_array([new ArrayIterator([1,2,3]),'offsetGet'],['key'=>2]));
t(fn()=>call_user_func_array([new SplObjectStorage,'count'],['mode'=>0]));
t(fn()=>call_user_func_array('ArrayObject::count',[]));
t(fn()=>call_user_func_array([new DateTime('2020-01-02'),'format'],['format'=>'Y']));
t(fn()=>call_user_func_array('DateTime::createFromFormat',['format'=>'Y-m-d','datetime'=>'2020-01-02'])->format('d'));
t(fn()=>call_user_func_array([new Exception('m'),'getMessage'],[]));
t(fn()=>call_user_func_array('array_slice',['array'=>[1,2,3],'offset'=>1]));
t(fn()=>call_user_func_array('array_slice',['offset'=>1,'array'=>[1,2,3],'length'=>1]));
t(fn()=>call_user_func_array('in_array',['haystack'=>[1],'needle'=>'1','strict'=>true]));
t(fn()=>call_user_func_array('json_encode',['value'=>[1],'flags'=>JSON_PRETTY_PRINT]));
t(fn()=>call_user_func_array('number_format',['num'=>1234.5,'decimals'=>1,'thousands_separator'=>' ']));
t(fn()=>call_user_func_array('implode',['separator'=>',','array'=>[1,2]]));
t(fn()=>call_user_func_array('array_fill',['start_index'=>5,'count'=>2,'value'=>'x']));
t(fn()=>call_user_func_array('str_pad',['string'=>'a','length'=>3,'pad_type'=>STR_PAD_LEFT]));
