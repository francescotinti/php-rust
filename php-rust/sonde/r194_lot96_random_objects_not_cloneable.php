<?php
foreach([new Random\Randomizer, new Random\Engine\Secure] as $o){ try{ clone $o; }catch(Error $e){ echo $e->getMessage(),"\n"; } try{ clone($o,["q"=>1]); }catch(Error $e){ echo $e->getMessage(),"\n"; } var_dump(method_exists($o,"__clone")); } var_dump((clone new Random\Engine\Mt19937(3))->generate()===(new Random\Engine\Mt19937(3))->generate());
