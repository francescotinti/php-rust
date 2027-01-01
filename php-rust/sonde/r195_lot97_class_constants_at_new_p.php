<?php
class A{const X=1/0;} try{new A;}catch(Error $e){echo $e->getMessage();} class A2{public $p=[1]['k'];} try{new A2;}catch(Error $e){echo $e->getMessage();} $a=new A2;var_dump($a);
