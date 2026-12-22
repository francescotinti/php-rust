<?php
namespace N;
trait T { public $same = true; }
class C { use T;
 public $same = 2; }
