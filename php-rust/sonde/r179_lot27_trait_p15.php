<?php
trait T { public $a = 1; }
class C { use T;
 function __construct(public $a) {} }
