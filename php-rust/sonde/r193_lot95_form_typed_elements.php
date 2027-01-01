<?php
class T{public ?int $i=1; public string $s='a';} $t=new T; $a=['x'=>&$t->i,'n'=>['m'=>&$t->s],'p'=>5]; var_dump($a['x']='7',$a['n']['m']=12,$a['p']='q'); try{ $a['x']='zz'; }catch(TypeError $e){echo $e->getMessage(),"\n";} var_dump($t->i,$t->s); $a['new']=1; $a['x']=null; var_dump($t->i); $k='x'; $b=&$a; $b[$k]=3.0; var_dump($t->i);
