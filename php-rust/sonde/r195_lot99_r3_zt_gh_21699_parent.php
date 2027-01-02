<?php
set_error_handler(function () {
    throw new Exception;
});
class Base {
    public static function __callStatic($name, $args)
    {
    }
}
class Child extends Base {
    public function test()
    {
        call_user_func('parent::missing');
    }
}
(new Child)->test();
