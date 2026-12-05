<?php
class K{function __construct(public int $a,public int $b=1,public int $c=2){} static function mk(){return new static(c:1,b:"x");}}
K::mk();
