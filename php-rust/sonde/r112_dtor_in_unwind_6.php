<?php
class D { function __destruct() { throw new Exception("dtor"); } } function f(D $d) { throw new Exception("body"); } try { f(new D); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }
