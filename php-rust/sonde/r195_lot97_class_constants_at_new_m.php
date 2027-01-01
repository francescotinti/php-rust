<?php
trait T{public static $q=NOPE;} class A{use T;} try{new A;}catch(Error $e){echo $e->getMessage();}
