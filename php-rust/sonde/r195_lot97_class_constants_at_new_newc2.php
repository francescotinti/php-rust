<?php
class C{static $s=NOPE;} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage();}
