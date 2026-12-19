<?php
#[AllowDynamicProperties] class A { public $pub = 1; protected $prot = 2; private $priv = 3; } class B extends A { private $priv = 4; } $o = new B; $o->dyn = 5; $o->{"6"} = 6; var_export(get_mangled_object_vars($o)); echo "\n"; var_dump(get_mangled_object_vars(new stdClass));
