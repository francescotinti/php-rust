<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class WP_Widget { public $id; static $instances=[]; protected static $count=0; public $opts=[];
  function __construct($id='base',$name='n',$opts=[]){ $this->id=$id; $this->opts=$opts; static::$count++; self::$instances[static::class][]=$id; }
  function WP_Widget($id,$name){ WP_Widget::__construct($id,$name); return static::class; }
  function form($i){ return 'base-form:'.static::class.':'.$this->id; }
  function update($n,$o){ return array_merge($o,$n,['by'=>static::class]); }
  static function create(...$a){ return new static(...$a); }
  static function getCount(){ return static::$count; }
  function describe(){ return static::class.'#'.$this->id.'#'.static::getCount(); }
  function tpl(){ return static::TPL ?? 'none'; } const TPL='base';
}
class My_Widget extends WP_Widget { const TPL='my'; protected static $count=10;
  function __construct(){ WP_Widget::__construct('my','My',['x'=>1]); }
  function form($i){ return 'my>'.WP_Widget::form($i).'>'.parent::form($i); }
  function update($n,$o){ return WP_Widget::update($n,$o); }
  function old(){ return WP_Widget::WP_Widget('old','Old'); }
  function desc(){ return WP_Widget::describe().'|'.WP_Widget::tpl().'|'.WP_Widget::getCount().'|'.self::getCount(); }
  function mk(){ return get_class(WP_Widget::create('a')).'|'.get_class(self::create()).'|'.get_class(static::create()); }
}
class Sub_Widget extends My_Widget { const TPL='sub'; function form($i){ return 'sub>'.My_Widget::form($i).'>'.WP_Widget::form($i); } }
abstract class Singleton { private static $inst=[]; static function get(){ return self::$inst[static::class] ??= new static; } function name(){ return static::class; }
  function reget(){ return get_class(Singleton::get2()).'|'.get_class(self::get()).'|'.get_class(static::get()); } static function get2(){ return static::get(); } }
class SA extends Singleton { function who(){ return Singleton::name().'|'.parent::name().'|'.SA::name(); } } class SB extends SA {}
class PEAR { var $_debug=false; function PEAR_ctor(){ return static::class; } function raiseError($m){ return static::class.':'.$m; } function isError($d){ return $d instanceof PEAR_Error; } static function staticProp(){ return static::class; } }
class PEAR_Error {} 
class DB extends PEAR { function connect(){ return PEAR::raiseError('x').'|'.PEAR::isError(new PEAR_Error).'|'.PEAR::staticProp().'|'.PEAR::PEAR_ctor(); } }
class DB_mysql extends DB { function q(){ return DB::connect().'|'.PEAR::raiseError('y'); } }
class Model { protected static $table='models'; protected static $booted=[]; public $attrs=[];
  static function boot(){ static::$booted[static::class]=true; return static::class; }
  function newInstance(){ return new static; } function table(){ return static::$table; }
  function fill($a){ $this->attrs=$a; return $this; } static function make($a){ return (new static)->fill($a); }
  function replicate(){ return Model::newInstance()::class.'|'.Model::table().'|'.Model::boot().'|'.json_encode(array_keys(Model::$booted)); } }
class User extends Model { protected static $table='users'; function rep(){ return Model::replicate().'|'.parent::replicate(); } function mk(){ return get_class(Model::make([1])).get_class(User::make([1])).get_class(static::make([1])); } }
class Admin extends User { protected static $table='admins'; }
t(1, fn()=>(new My_Widget)->form(1)); t(2, fn()=>(new Sub_Widget)->form(1)); t(3, fn()=>(new My_Widget)->update(['a'=>1],['b'=>2])); t(4, fn()=>(new Sub_Widget)->update(['a'=>1],['b'=>2]));
t(5, fn()=>(new My_Widget)->old()); t(6, fn()=>(new Sub_Widget)->old()); t(7, fn()=>(new My_Widget)->desc()); t(8, fn()=>(new Sub_Widget)->desc());
t(9, fn()=>(new My_Widget)->mk()); t(10, fn()=>(new Sub_Widget)->mk()); t(11, fn()=>WP_Widget::$instances); t(12, fn()=>[WP_Widget::getCount(), My_Widget::getCount(), Sub_Widget::getCount()]);
t(13, fn()=>SA::get()->who()); t(14, fn()=>SB::get()->who()); t(15, fn()=>SA::get()->reget()); t(16, fn()=>SB::get()->reget()); t(17, fn()=>SB::get()===SB::get2());
t(18, fn()=>(new DB)->connect()); t(19, fn()=>(new DB_mysql)->connect()); t(20, fn()=>(new DB_mysql)->q());
t(21, fn()=>(new User)->replicate()); t(22, fn()=>(new Admin)->replicate()); t(23, fn()=>(new User)->rep()); t(24, fn()=>(new Admin)->rep()); t(25, fn()=>(new Admin)->mk()); t(26, fn()=>(new User)->mk());
t(27, fn()=>(new Model)->replicate()); t(28, fn()=>(new My_Widget)->describe()); t(29, fn()=>(new Sub_Widget)->tpl());
t(30, fn()=>array_map(fn($w)=>$w->form(0), [new My_Widget, new Sub_Widget, new WP_Widget]));
