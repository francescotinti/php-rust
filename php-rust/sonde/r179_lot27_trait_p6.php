<?php
trait T { public $prop { get { return 1; } } }
class C { use T;
 public $prop { get { return 1; } } }
