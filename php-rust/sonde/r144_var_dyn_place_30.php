<?php
class D { function __destruct() { echo "d\n"; } } $n = "x"; $m = "y"; $$n[] = new D; echo "a\n"; unset($x); echo "b\n"; $x = new D; isset($$n); $$n->p = 1; $x = null; echo "c\n";
