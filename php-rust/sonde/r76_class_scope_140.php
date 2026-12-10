<?php
class A0 { public $foo { get { return 1; } } } class A extends A0 { public $foo { get { return parent::$foo::get() + 1; } } } echo (new A)->foo;
echo "Done\n";
