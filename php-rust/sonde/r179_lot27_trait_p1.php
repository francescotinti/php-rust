<?php
trait T { static $same = true; }
class C { use T;
 public $same = true; }
