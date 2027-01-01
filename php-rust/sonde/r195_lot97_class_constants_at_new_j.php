<?php
ini_set("log_errors","0");
class A{const X=NOPE;} class B{function m(){return new A;}} (new B)->m();
