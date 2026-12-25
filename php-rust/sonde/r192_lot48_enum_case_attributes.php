<?php
#[Attribute] class EA { function __construct(public $v) {} }
enum Foo { #[EA('Bar')] case Bar; #[EA('K')] const K = 1; }
var_dump(count((new ReflectionClassConstant('Foo', 'Bar'))->getAttributes()), (new ReflectionClassConstant('Foo', 'Bar'))->getAttributes()[0]->newInstance()->v, count((new ReflectionClassConstant('Foo', 'K'))->getAttributes()), (new ReflectionEnum('Foo'))->getCase('Bar')->getAttributes()[0]->getName());
