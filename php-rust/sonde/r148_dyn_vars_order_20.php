<?php
class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { foreach (["zz", "aa", "mm", "bb"] as $i => $n) { $$n = new D($i); } $k = "aa"; unset($$k); echo "| "; $$k = new D(9); echo "end "; } f(); echo "after";
