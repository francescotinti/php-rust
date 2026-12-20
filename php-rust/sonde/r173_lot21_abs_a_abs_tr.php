<?php
trait T { abstract function t(); } abstract class A { use T; } class B extends A {} echo "x";
