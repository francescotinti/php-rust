<?php
class P{function __construct(public $a=1,public $b){}}
echo "#1 start\n";
new P(5);
echo "#2 not reached\n";
