<?php
class D { function __destruct() { throw new Exception("dtor"); } } function f() { $d = new D; g(); } function g() { throw new Exception("deep"); } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }
