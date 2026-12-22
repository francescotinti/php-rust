<?php
$a="x"; $b=&$a; settype($a,"array"); var_dump($b);
