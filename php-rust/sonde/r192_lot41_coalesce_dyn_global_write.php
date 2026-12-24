<?php
class T { function __isset($x){ $GLOBALS["name"]=24; return true; } function __get($x){ return 42; } } $o=new T; $name="foo"; var_dump($o->$name ?? 12); var_dump($name);
