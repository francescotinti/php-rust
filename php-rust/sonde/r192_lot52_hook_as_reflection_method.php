<?php
#[Attribute] class A { function __construct(public $x = 0) {} }
class C {
    public int $prop {
        #[A(1)] get { return 5; }
        #[A(2)]
        final set(int $v) { echo "set $v\n"; }
    }
    public $plain = 1;
    public $virt { get => 7; }
}
class D extends C {}
$rp = new ReflectionProperty(D::class, 'prop');
$g = $rp->getHook(PropertyHookType::Get); $s = $rp->getHook(PropertyHookType::Set);
var_dump(get_class($g), $g->name, $g->class, $g->getName(), $g->getShortName(), $g->getDeclaringClass()->name);
var_dump($g->getAttributes()[0]->getName(), $g->getAttributes()[0]->getArguments(), $s->getAttributes()[0]->newInstance()->x);
var_dump($g->isPublic(), $s->isFinal(), $g->isStatic(), $g->isAbstract(), $g->getNumberOfParameters(), $s->getNumberOfParameters(), $s->getParameters()[0]->name, (string)$s->getParameters()[0]->getType());
var_dump($g->getStartLine(), $s->getStartLine(), $s->getEndLine(), true, $g->isUserDefined());
var_dump(array_keys($rp->getHooks()), count((new ReflectionProperty('C','plain'))->getHooks()), (new ReflectionProperty('C','plain'))->getHook(PropertyHookType::Get));
var_dump(array_keys((new ReflectionProperty('C','virt'))->getHooks()), (new ReflectionProperty('C','virt'))->getHook(PropertyHookType::Set));
$o = new D;
var_dump($g->invoke($o)); $s->invoke($o, 3);
echo $g, $s;
try { new ReflectionMethod('C', '$prop::get'); } catch (ReflectionException $e) { echo $e->getMessage(), "\n"; }
var_dump(method_exists('C', '$prop::get'), $g->getReturnType(), $g->getDocComment(), $g->returnsReference(), $g->getModifiers(), $s->getModifiers());
var_dump($g == $rp->getHook(PropertyHookType::Get), $g->hasPrototype(), $g->isConstructor());
