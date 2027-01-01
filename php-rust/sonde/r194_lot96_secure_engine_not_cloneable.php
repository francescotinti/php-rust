<?php
try{ $x=clone new Random\Engine\Secure; }catch(Error $e){ echo $e->getMessage(),"\n"; } try{ $x=clone(new Random\Engine\Secure,["a"=>1]); }catch(Error $e){ echo $e->getMessage(),"\n"; }
