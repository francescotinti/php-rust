<?php
class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { foreach (["zz", "aa", "mm", "bb"] as $i => $n) { $$n = new D($i); } echo "end "; } f(); echo "after";
