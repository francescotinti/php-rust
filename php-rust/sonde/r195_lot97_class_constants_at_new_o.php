<?php
class E1 extends Exception{const C=NOPE;} try{throw new E1('x');}catch(Error $e){echo $e->getMessage(),$e->getLine();}
