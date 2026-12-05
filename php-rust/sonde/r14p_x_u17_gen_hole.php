<?php
class K{function g(int $a,int $b,int ...$r){yield 1;}}
$k=new K;
$g=$k->g(b:1,z:"q");
echo "unreached\n";
