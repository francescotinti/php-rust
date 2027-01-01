<?php
class K{function f(){$args=[&$this,'k'=>&$this];$a=array_slice($args,0,1);var_dump($args);var_dump($a);[$q]=[&$this];}} (new K)->f();
