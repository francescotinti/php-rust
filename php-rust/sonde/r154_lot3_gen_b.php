<?php
class A {} function mk() { return (function () { yield 1; yield 2; })(); } $g = mk(); $g->current(); unset($g); var_dump(new A);
