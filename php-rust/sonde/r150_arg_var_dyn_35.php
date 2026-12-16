<?php
class D { function __destruct() { echo "dtor "; } } function touch2(&$p) {} $n = "o"; $o = new D; touch2($$n); unset($o); echo "after\n";
