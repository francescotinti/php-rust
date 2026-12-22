<?php
$a=fopen("php://memory","r"); settype($a,"int"); var_dump($a > 0);
