<?php
class A{const X=NOPE;} try{(new ReflectionClass('A'))->newInstanceWithoutConstructor();}catch(Error $e){echo $e->getMessage();}try{(new ReflectionClass('A'))->newInstance();}catch(Error $e){echo $e->getMessage();}
