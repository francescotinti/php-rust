<?php
class Foo { public $prop { get => parent::$prop::get(); } } $foo = new Foo(); try { var_dump($foo->prop); } catch (Error $e) { echo $e->getMessage(), "\n"; } trait T { function m(){ return parent::m(); } } class U { use T; } try { (new U)->m(); } catch (Error $e) { echo $e->getMessage(), "\n"; }
