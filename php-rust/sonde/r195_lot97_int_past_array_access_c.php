<?php
declare(strict_types=1);class A{public self|float|null $af=null;public float|string $fs="5";public float $f=1.0;} class H implements ArrayAccess{public $d=[];function offsetExists($k):bool{return true;}function offsetGet($k):mixed{return $this->d[$k];}function offsetSet($k,$v):void{$this->d[$k]=$v;}function offsetUnset($k):void{}} $h=new H;$h[0]=new A;$h[0]->af=6;var_dump($h[0]->af);
