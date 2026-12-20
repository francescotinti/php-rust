<?php
class A extends Exception{function __construct($m = "", $c = 0, $p = null, $extra = 1){parent::__construct($m);}} class B extends ArrayObject{function offsetGet($k): mixed{return 1;} function count(): int{return 3;}} class D implements JsonSerializable{function jsonSerialize(): array{return [];}} echo "ok";
