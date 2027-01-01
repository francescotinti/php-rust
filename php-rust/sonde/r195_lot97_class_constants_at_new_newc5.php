<?php
class C{static $s=NOPE; static $t=1;} try{echo C::$t;}catch(Error $e){echo $e->getMessage();}
