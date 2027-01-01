<?php
interface I{const X=NOPE;} class C implements I{} try{new C; echo 'made';}catch(Error $e){echo $e->getMessage();}
