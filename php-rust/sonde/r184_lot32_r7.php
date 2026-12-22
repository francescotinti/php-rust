<?php
class A { function m($x){ return "A$x"; } } class B extends A { function m($x){ return "B$x"; } } $c = [new B, "parent::m"]; var_dump($c(1));
