<?php
class P {
    public $tag = 'p';
    function im() { return 'im:' . static::class . ':' . get_class($this); }
    static function sm() { return 'sm:' . static::class; }
    function who() { return static::class . '/' . get_called_class() . '/' . get_class(new static) . '/' . static::sm(); }
    function viaName() { return P::who(); }
    function viaSelf() { return self::who(); }
    function viaStatic() { return static::who(); }
    static function sviaName() { return P::sm(); }
    static function sviaSelf() { return self::sm(); }
    function arrowS() { return (static fn() => static::class . '/' . self::class)(); }
    function arrowS2() { return (static fn() => (fn() => static::sm())())(); }
    function arrowUse() { try { return (static fn() => isset($this) ? 'has' : 'none')(); } catch (\Throwable $e) { return get_class($e) . ': ' . $e->getMessage(); } }
    function arrowThis() { try { return (static fn() => $this->tag)(); } catch (\Throwable $e) { return get_class($e) . ': ' . $e->getMessage(); } }
    function arrowPlain() { return (fn() => $this->tag . static::class)(); }
    function closS() { return (static function () { return static::class; })(); }
    function gen() { yield P::who(); yield self::who(); }
    function cuf() { return call_user_func('P::who') . '|' . call_user_func([P::class, 'who']) . '|' . call_user_func('parent::who' === 1 ? 'x' : [$this, 'who']); }
}
class K extends P {
    function viaParent() { return parent::who(); }
    function viaP() { return P::who(); }
    function viaK() { return K::who(); }
    function im() { return 'Kim>' . P::im() . '>' . parent::im(); }
}
class L extends K {
    function deep() { return K::viaP() . '|' . P::viaName() . '|' . parent::viaParent(); }
}
class U { function f() { try { return P::who(); } catch (\Throwable $e) { return get_class($e) . ': ' . $e->getMessage(); } }
          function g() { return P::sm() . '|' . K::sm() . '|' . K::sviaName() . '|' . K::sviaSelf() . '|' . L::sviaSelf(); } }
foreach ([new P, new K, new L] as $o) {
    $c = get_class($o);
    foreach (['who','viaName','viaSelf','viaStatic','sviaName','sviaSelf','arrowS','arrowS2','arrowUse','arrowThis','arrowPlain','closS','cuf','im','viaParent','viaP','viaK','deep'] as $m) {
        if (!method_exists($o, $m)) continue;
        try { $r = $o->$m(); } catch (\Throwable $e) { $r = get_class($e) . ': ' . $e->getMessage(); }
        echo "$c.$m: ", json_encode($r), "\n";
    }
    $i = 0; foreach ($o->gen() as $v) { echo "$c.gen", $i++, ": $v\n"; }
    echo "$c.bound: ", json_encode(\Closure::bind(function () { return P::who() . '|' . self::who(); }, $o, P::class)()), "\n";
    echo "$c.fcc: ", json_encode((function () { $f = P::who(...); return $f(); })->call($o)), "\n";
}
echo 'U.f: ', (new U)->f(), "\n";
echo 'U.g: ', (new U)->g(), "\n";