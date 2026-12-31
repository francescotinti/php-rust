<?php
class AA implements ArrayAccess{public $n; function __construct($n){$this->n=$n;} function offsetExists($k):bool{return true;} function offsetGet($k):mixed{return new self('t');} function offsetSet($k,$v):void{} function offsetUnset($k):void{} function __destruct(){echo "~{$this->n} ";}}
class P{public $n='P'; function __destruct(){echo "~P ";}}
class M{function __get($k){return $k=='s'?new P:new AA('m');} function __isset($k){return true;}}
$h=new stdClass; $h->o=new AA('o'); $h->l=['x'=>new AA('x')]; $h->p=new P;
var_dump(isset($h->o['a'])); $h->o=null; echo "|o\n"; var_dump(isset($h->l['x']['a'])); $h->l=null; echo "|l\n"; var_dump(empty($h->p->n)); try{isset($h->p['a']);}catch(Error $e){echo $e->getMessage(),"\n";} unset($e); $h->p=null; echo "|p\n";
$h->q=new AA('q'); unset($h->q['a']); $h->q=null; echo "|u\n"; $h->z=new AA('z'); isset($h->z['a']); echo "end\n";
