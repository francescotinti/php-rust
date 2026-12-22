<?php
$a=5; try { settype($a,"resource"); } catch (ValueError $e) { echo $e->getMessage(); } var_dump($a);
