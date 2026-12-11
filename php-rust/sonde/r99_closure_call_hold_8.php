<?php
class A { function m() { return (function () { return spl_object_id($this) . "/" . spl_object_id(new stdClass); })(); } } echo (new A)->m();
