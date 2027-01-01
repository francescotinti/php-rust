<?php
class C{const X=NOPE;} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage(),$e->getLine();}
