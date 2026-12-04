<?php
class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
function fd($a,$b,$c=null){return 1;}
function t($f){try{$f();}catch(Error $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
t(fn()=>fd(c:new Dt(1),a:new Dt(2)));
echo "A\n";
t(fn()=>fd(new Dt(3)));
echo "B\n";
try{fd(c:new Dt(4),a:1);}catch(Error $e){echo "c1 ";echo strlen($e->getMessage())," ";echo "c2\n";}
echo "C\n";
