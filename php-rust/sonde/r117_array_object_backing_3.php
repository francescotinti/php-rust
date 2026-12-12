<?php
class M extends ArrayObject {} class D2 extends DateTime {} try { new M(new D2("2020-01-01")); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } new ArrayObject([1]); new ArrayIterator([]); new ArrayObject; echo "done\n";
