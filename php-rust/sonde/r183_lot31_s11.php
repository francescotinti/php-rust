<?php
$a=5; try { settype($a,"nope"); } catch (ValueError $e) { echo $e->getMessage(); } var_dump($a);
