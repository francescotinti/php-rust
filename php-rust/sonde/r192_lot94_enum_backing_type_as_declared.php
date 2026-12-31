<?php
enum A{} enum B:int{} enum C:string{} enum D:string{const X=1;} foreach(['A','B','C','D'] as $e){$r=new ReflectionEnum($e); echo $e,' ',$r->getBackingType()??'null',' ',var_export($r->isBacked(),true),"\n";}
