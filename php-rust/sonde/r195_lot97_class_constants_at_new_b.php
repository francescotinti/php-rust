<?php
class P{const X=NOPE;} class C extends P{const X=1;} try{new C;}catch(Error $e){echo $e->getMessage();} interface I{const Q=ZIP;} class D implements I{} try{new D;}catch(Error $e){echo $e->getMessage();}
