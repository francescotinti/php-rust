<?php
$r=[]; $r[0]=&$r; try { define("REC",$r); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } $r2=[]; $r2["k"]=["self"=>&$r2]; try { define("REC2",$r2); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } var_dump(defined("REC"), defined("REC2"));
