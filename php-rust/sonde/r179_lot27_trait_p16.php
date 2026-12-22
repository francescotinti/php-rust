<?php
trait T { public $a; }
class C { use T;
 function __construct(public $a) {} }
echo "ok";
