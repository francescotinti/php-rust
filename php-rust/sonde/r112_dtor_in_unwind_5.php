<?php
class D { function __destruct() { throw new Exception("dtor"); } } function f() { try { $d = new D; throw new Exception("body"); } finally { echo "fin\n"; } } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }
