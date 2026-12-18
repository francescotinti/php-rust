<?php
namespace Foo; function c(){ debug_print_backtrace(); var_dump(debug_backtrace()[1]['function']); } call_user_func('Foo\\c'); \call_user_func('Foo\\c'); call_user_func_array('Foo\\c', []);
