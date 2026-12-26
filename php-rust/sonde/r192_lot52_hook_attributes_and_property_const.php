<?php
class Foo {
    #[A(__PROPERTY__)]
    public string $i = __PROPERTY__ {
        #[A(__PROPERTY__)]
        get { $f = function() { return __PROPERTY__; }; $g = fn() => __PROPERTY__; var_dump(__PROPERTY__, $f(), $g(), __FUNCTION__, __METHOD__); return $this->i; }
        set (#[A(__PROPERTY__)] string $v) { $this->i = $v; }
    }
    #[A(__PROPERTY__)]
    public $plain = __PROPERTY__, $two = __PROPERTY__ . '!';
    public static $st = __PROPERTY__;
    const K = __PROPERTY__;
    function m($x = __PROPERTY__) { var_dump(__PROPERTY__, $x); }
    function __construct(#[A(__PROPERTY__)] public $promo = __PROPERTY__) {}
}
$f = new Foo; var_dump($f->i, $f->plain, $f->two, Foo::$st, Foo::K, $f->promo); $f->m(); var_dump(__PROPERTY__);
$r = new ReflectionClass('Foo');
var_dump($r->getProperty('i')->getAttributes()[0]->getArguments(), $r->getProperty('plain')->getAttributes()[0]->getArguments(), $r->getProperty('two')->getAttributes()[0]->getArguments(), $r->getProperty('promo')->getAttributes()[0]->getArguments());
