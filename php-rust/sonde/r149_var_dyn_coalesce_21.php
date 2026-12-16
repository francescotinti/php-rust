<?php
class K { private $p = 2; function m($k) { return $$k ?? "d"; } } echo (new K)->m("zz"), (new K)->m("k"), "\n";
