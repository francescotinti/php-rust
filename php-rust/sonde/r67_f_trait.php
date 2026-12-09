<?php
trait T { final public $a = 1; } class P { use T; }
class C extends P { public $a = 2; }
