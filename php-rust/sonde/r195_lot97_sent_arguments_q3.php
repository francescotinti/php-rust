<?php
class Q{function f(){$a=['k'=>&$this];$b=&$a['k'];var_dump($a);$c=$a;$b=3;var_dump($a,$c);}} (new Q)->f();
