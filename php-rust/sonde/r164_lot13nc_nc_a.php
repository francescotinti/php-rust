<?php
class NoCtor {} new NoCtor(print("evaluated2\n")); try { new stdClass([] + 0); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { new NoCtor(nope()); } catch (Error $e) { echo $e->getMessage(), "\n"; } function se($x) { echo "se $x\n"; return $x; } $o = new NoCtor(se(1), se(2)); var_dump($o); new NoCtor(...[print("x\n")]); new NoCtor;
