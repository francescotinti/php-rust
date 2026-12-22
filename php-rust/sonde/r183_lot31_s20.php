<?php
class P{ public int $i=1; } $p=new P; $r=&$p->i; try { settype($r,"string"); } catch(TypeError $e){ echo $e->getMessage(); } var_dump($p);
