<?php
class A{const X=self::Y;const Y=NOPE;} for($i=0;$i<2;$i++)try{new A;}catch(Error $e){echo $e->getMessage(),$e->getLine(),"
";} echo 'z';
