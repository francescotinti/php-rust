<?php
class A{public $b=1{get{$this->b=5;yield $this->b;$f=function(){return gettype($this->b);};yield $f();}}} foreach((new A)->b as $x)echo $x;
