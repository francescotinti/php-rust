<?php
class P{const X=NOPE;} class C extends P{} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage();}
