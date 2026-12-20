<?php
trait T { abstract function t(); } abstract class A { abstract function a(); } interface I { function i(); function j(); } class B extends A implements I { use T; } echo "x";
