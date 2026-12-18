<?php
class A { function m(){ eval('throw new Exception("x");'); } } try { (new A)->m(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }
