<?php
class D { function __construct(public $n) {} function __destruct() { echo "d", $this->n, " "; } } function f() { extract(["zz" => new D(0), "aa" => new D(1), "mm" => new D(2)]); echo "end "; } f(); echo "after";
