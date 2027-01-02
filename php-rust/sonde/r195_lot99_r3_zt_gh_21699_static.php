<?php
set_error_handler(function () {
    throw new Exception;
});
class bar {
    public static function __callstatic($fusion, $b)
    {
    }
    public function test()
    {
        call_user_func('static::y');
    }
}
$x = new bar;
$x->test();
