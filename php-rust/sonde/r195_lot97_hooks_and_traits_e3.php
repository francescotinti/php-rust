<?php
class A{public $me;public $v{get=>1;}} $a=new A;$o=new stdClass;$o->a=$a;$o->b=[1,$a];var_export($o);$a->me=$a;@var_export($a);
