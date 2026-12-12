<?php
class X extends ArrayObject {} class Y extends ArrayIterator {} class Z extends ArrayObject { function __construct($a) { parent::__construct($a); } } $o = new stdClass;
new X($o);
new Y($o);
new Z($o);
new ArrayObject(new ArrayObject([1]));
new ArrayIterator(new ArrayIterator([1]));
new RecursiveArrayIterator($o);
