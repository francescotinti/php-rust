<?php
class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { foreach (["zz", "aa", "mm"] as $i => $n) { $$n = new D($i); } throw new Exception("x"); } try { f(); } catch (Exception $e) { echo "caught "; } echo "after";
