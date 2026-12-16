<?php
class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { $c1 = new D("c1"); foreach (["zz", "aa"] as $i => $n) { $$n = new D($i); } $c2 = new D("c2"); echo "end "; } f(); echo "after";
