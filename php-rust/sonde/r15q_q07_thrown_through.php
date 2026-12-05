<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function h2($a,$b){return [$a,$b];}
function hr($a,&$b,$c=1){return [$a,$b,$c];}
function bad(){return h2(b:1);}
function badd(){return call_user_func_array('h2',['b'=>1]);}
function bads(){$f='h2';return $f(...['b'=>1]);}
function badr(){return hr(c:1,b:5);}
function badg(){return call_user_func_array('hr',['b'=>5]);}
function c($f){try{return $f();}catch(ArgumentCountError $e){return "ACE:".$e->getMessage();}catch(TypeError $e){return "TE:".$e->getMessage();}catch(Throwable $e){return get_class($e).":".$e->getMessage();}}
class It2 implements Iterator{private $i=0;function __construct(public $f){} function current():mixed{return ($this->f)();} function key():mixed{return $this->i;} function next():void{$this->i++;} function rewind():void{$this->i=0;} function valid():bool{return $this->i<1;}}
class AA implements ArrayAccess{function __construct(public $f){} function offsetGet($o):mixed{return ($this->f)();} function offsetSet($o,$v):void{($this->f)();} function offsetExists($o):bool{($this->f)();return true;} function offsetUnset($o):void{($this->f)();}}
class MG{function __construct(public $f){} function __get($n){return ($this->f)();} function __set($n,$v){($this->f)();} function __toString(){return (string)json_encode(($this->f)());} function __isset($n){($this->f)();return true;}}
class DD{function __construct(public $f){} function __destruct(){try{($this->f)();}catch(Throwable $e){echo "[dtor:",get_class($e),":",$e->getMessage(),"]";}}}
class HK{function __construct(public $f){} public $p{get{return ($this->f)();} set{($this->f)();}}}
foreach(['bad','badd','bads','badr','badg'] as $B){
t(fn()=>c(fn()=>array_map(fn($x)=>$B(),[1])));
t(fn()=>c(function()use($B){$a=[2,1];usort($a,fn($x,$y)=>$B());return $a;}));
t(fn()=>c(fn()=>iterator_to_array((function()use($B){yield $B();})())));
t(fn()=>c(function()use($B){foreach(new It2($B) as $v){}return $v;}));
t(fn()=>c(fn()=>(new AA($B))[1]));
t(fn()=>c(function()use($B){$o=new AA($B);$o[1]=2;return 1;}));
t(fn()=>c(fn()=>isset((new AA($B))[1])));
t(fn()=>c(fn()=>(new MG($B))->x));
t(fn()=>c(fn()=>(string)new MG($B)));
t(fn()=>c(function()use($B){$o=new DD($B);$o=null;return "after";}));
t(fn()=>c(fn()=>(new HK($B))->p));
t(fn()=>c(function()use($B){$f=new Fiber($B);$f->start();return $f->getReturn();}));
t(fn()=>c(function()use($B){$f=new Fiber(function()use($B){Fiber::suspend(1);return $B();});$f->start();$f->resume();return 1;}));
t(fn()=>c(function()use($B){ob_start(function($b)use($B){try{$B();}catch(Throwable $e){return "[ob:".$e->getMessage()."]";}});echo "x";return ob_get_flush();}));
t(fn()=>c(function()use($B){set_error_handler(function()use($B){$B();});try{echo $undef;}finally{restore_error_handler();}return 1;}));
t(fn()=>c(function()use($B){try{return $B();}finally{echo "[fin]";}}));
t(fn()=>c(function()use($B){try{return $B();}catch(ArgumentCountError $e){throw new LogicException("wrapped",0,$e);}}));
t(fn()=>c(function()use($B){try{return $B();}catch(Throwable $e){return [get_class($e),$e->getPrevious(),$e->getCode(),count($e->getTrace())>0];}}));
t(fn()=>c(function()use($B){$g=(function()use($B){try{yield 1;yield $B();}finally{echo "[gfin]";}})();foreach($g as $v){}return 1;}));
t(fn()=>c(function()use($B){spl_autoload_register($al=function($c)use($B){$B();});try{return class_exists('Nope'.$B);}finally{spl_autoload_unregister($al);}}));
}
