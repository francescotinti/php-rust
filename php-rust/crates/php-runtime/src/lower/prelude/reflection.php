// (segmento del prelude — concatenato via include_str! in lower/mod.rs;
//  NIENTE <?php qui: il tag di apertura vive solo in core.php)
// The Reflector interface every reflection object satisfies (it extends
// Stringable). phpr does not yet render the full PHP export format in the
// classes' __toString, but the interface membership itself is what code
// type-hints and tests via `instanceof Reflector`.
interface Reflector extends Stringable {}
// The Reflection base: a handful of static helpers, chiefly getModifierNames().
abstract class Reflection {
    public static function getModifierNames($modifiers) {
        $names = [];
        // Order fixed by ext/reflection: abstract, final, visibility, static,
        // readonly (NOT by bit value).
        if ($modifiers & 64)  { $names[] = 'abstract'; }   // IS_ABSTRACT
        if ($modifiers & 32)  { $names[] = 'final'; }      // IS_FINAL
        if ($modifiers & 512) { $names[] = 'virtual'; }    // IS_VIRTUAL
        if ($modifiers & 1)   { $names[] = 'public'; }     // IS_PUBLIC
        if ($modifiers & 2)   { $names[] = 'protected'; }  // IS_PROTECTED
        if ($modifiers & 4)   { $names[] = 'private'; }    // IS_PRIVATE
        if ($modifiers & 2048) { $names[] = 'protected(set)'; }
        if ($modifiers & 4096) { $names[] = 'private(set)'; }
        if ($modifiers & 16)  { $names[] = 'static'; }     // IS_STATIC
        if ($modifiers & (128 | 65536)) { $names[] = 'readonly'; }   // IS_READONLY (property | class)
        return $names;
    }
}
class ReflectionException extends Exception {}
enum PropertyHookType: string { case Get = 'get'; case Set = 'set'; }
// A loaded Zend (C) extension. phpr has no C extensions, so this reflects the
// bare name it is constructed with: enough for `new ReflectionZendExtension($n)`
// and its accessors to exist.
class ReflectionZendExtension implements Reflector {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public $name;
    public function __construct(string $name) {
        if ($name !== 'Zend OPcache') { throw new ReflectionException('Zend Extension "' . $name . '" does not exist'); } // (the only one phpr declares)
        $this->name = $name;
    }
    public function __toString(): string { return "Zend Extension [ {$this->name} " . PHP_VERSION . " Copyright (c) by Zend Technologies <http://www.zend.com/> ]\n"; }
    public function getName() { return $this->name; }
    public function getVersion() { return PHP_VERSION; }
    public function getAuthor() { return 'Zend Technologies'; }
    public function getURL() { return 'http://www.zend.com/'; }
    public function getCopyright() { return 'Copyright (c)'; }
}
class ReflectionAttribute {
    const IS_INSTANCEOF = 2;
    private function __construct(...$a) { throw new ReflectionException('Cannot directly instantiate ReflectionAttribute'); } // (lot 91) the engine builds them
    // Validate the $flags argument and apply the IS_INSTANCEOF filter. `$label` is
    // the Reflection class reported in the invalid-flag error (PHP reports the
    // declaring scope, e.g. ReflectionFunctionAbstract for func/method). When the
    // flag is set, `$all` was fetched unfiltered (host name = null) and we keep
    // only attributes whose class is `$name` or a subclass/implementor of it; the
    // filter class must exist (else PHP throws "Class X not found"). Without the
    // flag the host already applied the exact-name filter, so `$all` is as-is.
    public static function __filter($all, $name, $flags, $label) {
        if ($flags !== 0 && $flags !== self::IS_INSTANCEOF) {
            throw new Error($label . '::getAttributes(): Argument #2 ($flags) must be a valid attribute filter flag');
        }
        // isRepeated(): the same attribute class written more than once on the target (a list the host
        // filtered by exact name holds every repetition of that name).
        $seen = [];
        foreach ($all as $a) { $k = strtolower($a->name); $seen[$k] = ($seen[$k] ?? 0) + 1; }
        foreach ($all as $a) { $a->__repeated = $seen[strtolower($a->name)] > 1; }
        if (($flags & self::IS_INSTANCEOF) === 0 || $name === null) { return $all; }
        if (!class_exists($name) && !interface_exists($name)) {
            throw new Error('Class "' . $name . '" not found');
        }
        $want = strtolower($name);
        $out = [];
        foreach ($all as $a) {
            $x = $a->getName();
            $isa = strcasecmp($x, $name) === 0;
            // Only walk the hierarchy for a class that actually exists; an
            // unresolved attribute class is simply not an instance of anything but
            // its own name (mirrors PHP, which emits no warning here).
            if (!$isa && (class_exists($x) || interface_exists($x))) {
                foreach (class_parents($x) as $p) { if (strtolower($p) === $want) { $isa = true; break; } }
                if (!$isa) {
                    foreach (class_implements($x) as $i) { if (strtolower($i) === $want) { $isa = true; break; } }
                }
            }
            if ($isa) { $out[] = $a; }
        }
        return $out;
    }
    public $name;
    // Private handle to the owning class + the attribute's position in it, used by
    // the host builtins to materialise the attribute lazily. `__prop` is set for an
    // attribute that decorates a property (vs the class itself).
    public $__class;
    public $__index;
    public $__prop;
    public $__func;
    public $__method;
    public $__const;
    public $__classconst;
    public $__paramfunc;
    public $__paramclass;
    public $__parampos;
    public $__closure_val; public $__closure_m = false;
    public $__repeated = false;
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function getName() { return $this->name; }
    public function isRepeated() { return $this->__repeated; }
    // A value as the engine prints a constant expression: `[1, 'k' => 2]`, `NULL`, `new \C()`.
    public static function __exp($v) {
        if (is_array($v)) {
            $p = []; $list = array_is_list($v);
            foreach ($v as $k => $x) { $p[] = ($list ? '' : var_export($k, true) . ' => ') . self::__exp($x); }
            return '[' . implode(', ', $p) . ']';
        }
        if (is_object($v)) { return 'new \\' . get_class($v) . '()'; }
        return $v === null ? 'NULL' : var_export($v, true);
    }
    // The arguments as written (the engine never evaluates them to print), null: print the values.
    private function __text() {
        if (isset($this->__paramfunc)) { return __reflect_attr_text('param', $this->__paramclass, $this->__paramfunc, $this->__parampos, $this->__index); }
        if (isset($this->__classconst)) { return __reflect_attr_text('classconst', $this->__class, $this->__classconst, $this->__index); }
        if (isset($this->__prop)) { return __reflect_attr_text('prop', $this->__class, $this->__prop, $this->__index); }
        if (isset($this->__func)) { return __reflect_attr_text('func', $this->__func, $this->__index); }
        if (isset($this->__method)) { return __reflect_attr_text('method', $this->__class, $this->__method, $this->__index); }
        if (isset($this->__const)) { return __reflect_attr_text('const', $this->__const, $this->__index); }
        if ($this->__closure_val !== null) { return __reflect_attr_text('closure', $this->__closure_val, $this->__index); }
        return __reflect_attr_text('class', $this->__class, $this->__index);
    }
    public function __toString(): string {
        $t = $this->__text();
        if ($t !== null) { return 'Attribute [ ' . $this->name . " ] {\n" . $t . "}\n"; }
        $args = $this->getArguments();
        if (!$args) { return 'Attribute [ ' . $this->name . " ]\n"; }
        $s = 'Attribute [ ' . $this->name . " ] {\n  - Arguments [" . count($args) . "] {\n"; $i = 0;
        foreach ($args as $k => $v) {
            $s .= '    Argument #' . $i++ . ' [ ' . (is_string($k) ? $k . ' = ' : '') . self::__exp($v) . " ]\n";
        }
        return $s . "  }\n}\n";
    }
    // Attribute::TARGET_* of what the attribute decorates, from the handle the host filled.
    public function getTarget() {
        if (isset($this->__paramfunc)) { return 32; }
        if (isset($this->__classconst)) { return 16; }
        if (isset($this->__prop)) { return 8; }
        if (isset($this->__method)) { return 4; }
        if (isset($this->__func) || $this->__closure_val !== null) { return $this->__closure_m ? 4 : 2; }
        if (isset($this->__const)) { return 64; }
        return 1;
    }
    public function getArguments() {
        if (isset($this->__paramfunc)) {
            return __reflect_param_attr_args($this->__paramclass, $this->__paramfunc, $this->__parampos, $this->__index);
        }
        if (isset($this->__classconst)) {
            return __reflect_classconst_attr_args($this->__class, $this->__classconst, $this->__index);
        }
        if (isset($this->__prop)) {
            return __reflect_prop_attr_args($this->__class, $this->__prop, $this->__index);
        }
        if (isset($this->__func)) {
            return __reflect_func_attr_args($this->__func, $this->__index);
        }
        if (isset($this->__method)) {
            return __reflect_method_attr_args($this->__class, $this->__method, $this->__index);
        }
        if (isset($this->__const)) {
            return __reflect_const_attr_args($this->__const, $this->__index);
        }
        if ($this->__closure_val !== null) {
            return __reflect_closure_attr_args($this->__closure_val, $this->__index);
        }
        return __reflect_attr_arguments($this->__class, $this->__index);
    }
    public function newInstance() {
        if (isset($this->__paramfunc)) {
            return __reflect_param_attr_new($this->__paramclass, $this->__paramfunc, $this->__parampos, $this->__index);
        }
        if (isset($this->__classconst)) {
            return __reflect_classconst_attr_new($this->__class, $this->__classconst, $this->__index);
        }
        if (isset($this->__prop)) {
            return __reflect_prop_attr_new($this->__class, $this->__prop, $this->__index);
        }
        if (isset($this->__func)) {
            return __reflect_func_attr_new($this->__func, $this->__index);
        }
        if (isset($this->__method)) {
            return __reflect_method_attr_new($this->__class, $this->__method, $this->__index);
        }
        if (isset($this->__const)) {
            return __reflect_const_attr_new($this->__const, $this->__index);
        }
        if ($this->__closure_val !== null) {
            return __reflect_closure_attr_new($this->__closure_val, $this->__index);
        }
        return __reflect_attr_newinstance($this->__class, $this->__index);
    }
}
class ReflectionClass implements Reflector {
    const IS_IMPLICIT_ABSTRACT = 16; const IS_EXPLICIT_ABSTRACT = 64; const IS_FINAL = 32; const IS_READONLY = 65536;
    const SKIP_INITIALIZATION_ON_SERIALIZE = 8;
    const SKIP_DESTRUCTOR = 16;
    public $name;
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function __construct(object|string $objectOrClass) {
        $this->name = is_object($objectOrClass) ? get_class($objectOrClass) : $objectOrClass;
        // An *object* argument is always reflectable (engine values like a
        // Closure included); only a class-name string is checked for existence.
        if (!is_object($objectOrClass) && !class_exists($this->name) && !interface_exists($this->name) && !trait_exists($this->name)) {
            throw new ReflectionException(sprintf('Class "%s" does not exist', $this->name));
        }
        // Class names resolve case-insensitively but ReflectionClass::$name carries
        // the CANONICAL declared casing (a `new ReflectionClass('MY\CLASS')` reports
        // `My\Class`): normalize a string argument to it.
        if (!is_object($objectOrClass)) {
            $real = __reflect_class_real_name($this->name);
            if ($real !== false) { $this->name = $real; }
            elseif (strcasecmp($this->name, 'Closure') === 0) { $this->name = 'Closure'; } // (the engine's own classes have no table entry)
            elseif (strcasecmp($this->name, 'Generator') === 0) { $this->name = 'Generator'; }
        }
    }
    public function getFileName() { $l = __reflect_class_loc($this->name); return $l[0]; }
    public function getExtensionName() { return $this->isUserDefined() ? false : (ReflectionExtension::__named(__reflect_ext('C', $this->name)) ?? false); }
    public function getExtension() { $e = $this->getExtensionName(); return $e === false ? null : new ReflectionExtension($e); }
    public function isInternal() { return $this->getFileName() === false; }
    public function isUserDefined() { return $this->getFileName() !== false; }
    public function getDocComment() { return __reflect_class_doc($this->name); }
    public function isReadOnly() { return __reflect_class_modifiers($this->name)['readonly'] ?? false; }
    public function getStartLine() { $l = __reflect_class_loc($this->name); return $l[0] === false ? false : $l[1]; }
    public function getEndLine() { $l = __reflect_class_loc($this->name); return $l[0] === false ? false : $l[2]; }
    // phpr mangles anonymous classes exactly like PHP: `class@anonymous\0N`.
    public function isAnonymous() { return strpos($this->name, "@anonymous\0") !== false; }
    public function getName() { return $this->name; }
    // Indent every non-empty line of a stringable child (a nested Method block) by
    // $n spaces for the export format.
    private function __indent($obj, $n) {
        $pad = str_repeat(' ', $n);
        $out = '';
        foreach (explode("\n", rtrim((string) $obj, "\n")) as $l) {
            $out .= ($l === '' ? '' : $pad . $l) . "\n";
        }
        return $out;
    }
    // A method inside the class export: its docblock on a line of its own at the section's indent, its later lines
    // as written (Zend does not re-indent them), then the method block indented.
    private function __methodBlock($m) {
        $doc = $m->getDocComment(); $str = (string) $m;
        if ($doc === false || !str_starts_with($str, $doc . "\n")) { return $this->__indent($str, 4); }
        return '    ' . $doc . "\n" . $this->__indent(substr($str, strlen($doc) + 1), 4);
    }
    // The PHP `Reflection::export` string for a class (ext/reflection golden output).
    public function __toString() {
        return $this->__exportString(false, []);
    }
    // Shared class/object export body. In object mode the header word is
    // "Object of class" and a "- Dynamic properties [N]" section (from $dynNames)
    // is inserted between the declared Properties and the Methods.
    protected function __exportString($objectMode, $dynNames) {
        $src = $this->isUserDefined() ? '<user>' : '<internal' . ReflectionExtension::__tag('C', $this->name) . '>';
        $isEnum = !$this->isInterface() && !$this->isTrait() && $this->isEnum();
        $backing = $isEnum ? __reflect_enum_backing($this->name) : false;
        // An enum is shown as one (with its backing type), never as the final class it is inside.
        $classKind = $isEnum ? 'enum' : (($this->isAbstract() ? 'abstract ' : '') . ($this->isFinal() ? 'final ' : '') . ($this->isReadOnly() ? 'readonly ' : '') . 'class');
        if ($objectMode) { $head = 'Object of class'; $kind = $classKind; }
        elseif ($this->isInterface()) { $head = 'Interface'; $kind = 'interface'; }
        elseif ($this->isTrait()) { $head = 'Trait'; $kind = 'trait'; }
        else { $head = $isEnum ? 'Enum' : 'Class'; $kind = $classKind; }
        // Zend marks a class it can iterate with its own handler: a Traversable class, or any with a hooked property.
        $it = $head !== 'Interface' && $head !== 'Trait' && is_subclass_of($this->name, 'Traversable');
        if (!$it) { foreach (self::getProperties() as $p) { if (!$p->isStatic() && $p->hasHooks()) { $it = true; break; } } }
        $hdr = "$head [ $src " . ($it ? '<iterateable> ' : '') . "$kind {$this->name}" . ($backing !== false ? ': ' . $backing['name'] : '');
        $parent = $this->getParentClass();
        if ($parent !== false) { $hdr .= " extends " . $parent->getName(); }
        $ifaces = $this->getInterfaceNames();
        if (!empty($ifaces)) { $hdr .= ($head === 'Interface' ? " extends " : " implements ") . implode(', ', $ifaces); }
        $s = $hdr . " ] {\n";
        $file = $this->getFileName();
        if ($file !== false) {
            $s .= "  @@ $file " . $this->getStartLine() . "-" . $this->getEndLine() . "\n";
        }
        $consts = $this->getReflectionConstants();
        $props = self::getProperties(); // (the class's own list: a ReflectionObject adds the dynamic ones, printed apart)
        $sprops = []; $iprops = [];
        foreach ($props as $p) { if ($p->isStatic()) { $sprops[] = $p; } else { $iprops[] = $p; } }
        $methods = $this->getMethods();
        $smeth = []; $imeth = [];
        foreach ($methods as $m) { if ($m->isStatic()) { $smeth[] = $m; } else { $imeth[] = $m; } }
        if ($isEnum) {
            // The cases have a section of their own, ahead of the constants proper.
            $cases = []; $plain = [];
            foreach ($consts as $c) { if ($c->isEnumCase()) { $cases[] = $c; } else { $plain[] = $c; } }
            $consts = $plain;
            // (Zend prints the section only when there is a case.)
            if ($cases) { $s .= "\n  - Enum cases [" . count($cases) . "] {\n"; }
            foreach ($cases as $c) { $s .= "    Case " . $c->getName() . ($backing !== false ? ' = ' . $c->getValue()->value : '') . "\n"; }
            if ($cases) { $s .= "  }\n"; }
        }
        $s .= "\n  - Constants [" . count($consts) . "] {\n";
        foreach ($consts as $c) {
            // (the docblock goes on its own line, as written; the constant after it at the section's indent)
            $doc = $c->getDocComment(); $str = (string) $c;
            if ($doc !== false) { $s .= "    " . $doc . "\n"; $str = substr($str, strlen($doc) + 1); }
            $s .= "    " . rtrim($str, "\n") . "\n";
        }
        $s .= "  }\n";
        $s .= "\n  - Static properties [" . count($sprops) . "] {\n";
        foreach ($sprops as $p) { $s .= "    " . rtrim((string) $p, "\n") . "\n"; }
        $s .= "  }\n";
        $s .= "\n  - Static methods [" . count($smeth) . "] {\n";
        foreach ($smeth as $i => $m) { $s .= ($i > 0 ? "\n" : '') . $this->__methodBlock($m); }
        $s .= "  }\n";
        $s .= "\n  - Properties [" . count($iprops) . "] {\n";
        foreach ($iprops as $p) {
            $doc = $p->getDocComment();
            if ($doc !== false) { $s .= "    " . $doc . "\n"; }
            $s .= "    " . rtrim((string) $p, "\n") . "\n";
        }
        $s .= "  }\n";
        if ($objectMode) {
            $s .= "\n  - Dynamic properties [" . count($dynNames) . "] {\n";
            foreach ($dynNames as $dn) { $s .= "    Property [ <dynamic> public \$$dn ]\n"; }
            $s .= "  }\n";
        }
        $s .= "\n  - Methods [" . count($imeth) . "] {\n";
        foreach ($imeth as $i => $m) { $s .= ($i > 0 ? "\n" : '') . $this->__methodBlock($m); }
        $s .= "  }\n";
        return $s . "}\n";
    }
    public function getShortName() {
        $p = strrpos($this->name, '\\');
        return $p === false ? $this->name : substr($this->name, $p + 1);
    }
    // Attributes are retained at lowering; the host builds one ReflectionAttribute
    // per attribute declared on the class (optionally filtered by name).
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        return ReflectionAttribute::__filter(__reflect_class_attributes($this->name, $hostName), $name, $flags, 'ReflectionClass');
    }
    public function newInstance(...$args) { $this->__checkCtorPublic($args); return new $this->name(...$args); }
    public function newInstanceArgs(array $args = []) { $this->__checkCtorPublic($args); return new $this->name(...$args); }
    private function __checkCtorPublic($args) {
        // Zend: reflection_class_new_instance refuses a non-public constructor
        // with ReflectionException (the `new` below would otherwise raise the
        // scope-based Error naming ReflectionClass as the calling scope).
        $ctor = $this->getConstructor();
        if ($ctor !== null && !$ctor->isPublic()) {
            throw new ReflectionException('Access to non-public constructor of class ' . $this->name);
        }
        if ($ctor === null && $args !== []) { throw new ReflectionException('Class ' . $this->name . ' does not have a constructor, so you cannot pass any constructor arguments'); }
        if ($args !== []) { __reflect_ctor_byref($this->name, $args); }
    }
    public function newInstanceWithoutConstructor() {
        // Internal final classes cannot skip their constructor (Zend rejects
        // it; doctrine/instantiator's PDORow probe relies on the refusal).
        if ($this->isInternal() && $this->isFinal()) {
            throw new ReflectionException('Class ' . $this->name . ' is an internal class marked as final that cannot be instantiated without invoking its constructor');
        }
        return __reflect_new_no_ctor($this->name);
    }
    const SKIP_INITIALIZATION_ON_SERIALIZE = 8;
    const SKIP_DESTRUCTOR = 16;
    private function __lazyOptionsCheck($method, $argno, $options, $valid) {
        if (($options & ~$valid) !== 0) {
            // SKIP_DESTRUCTOR alone gets the dedicated wording; any other
            // stray bit is "invalid flags" (Zend's order).
            if (($options & ~($valid | self::SKIP_DESTRUCTOR)) === 0 && ($options & self::SKIP_DESTRUCTOR)) {
                throw new ReflectionException(sprintf('ReflectionClass::%s(): Argument #%d ($options) does not accept ReflectionClass::SKIP_DESTRUCTOR', $method, $argno));
            }
            throw new ReflectionException(sprintf('ReflectionClass::%s(): Argument #%d ($options) contains invalid flags', $method, $argno));
        }
    }
    public function newLazyGhost(callable $initializer, int $options = 0) {
        $this->__lazyOptionsCheck('newLazyGhost', 2, $options, self::SKIP_INITIALIZATION_ON_SERIALIZE);
        return __reflect_new_lazy_ghost($this->name, $initializer, $options);
    }
    public function newLazyProxy(callable $factory, int $options = 0) {
        $this->__lazyOptionsCheck('newLazyProxy', 2, $options, self::SKIP_INITIALIZATION_ON_SERIALIZE);
        return __reflect_new_lazy_proxy($this->name, $factory, $options);
    }
    public function resetAsLazyGhost($object, callable $initializer, int $options = 0) {
        $this->__lazyOptionsCheck('resetAsLazyGhost', 3, $options, self::SKIP_INITIALIZATION_ON_SERIALIZE | self::SKIP_DESTRUCTOR);
        if (__lazy_is_initializing($object)) { throw new Error('Can not reset an object while it is being initialized'); }
        if (__lazy_is_uninitialized($object)) { throw new ReflectionException('Object is already lazy'); }
        return __reflect_reset_lazy($this->name, $object, false, $initializer, $options);
    }
    public function resetAsLazyProxy($object, callable $factory, int $options = 0) {
        $this->__lazyOptionsCheck('resetAsLazyProxy', 3, $options, self::SKIP_INITIALIZATION_ON_SERIALIZE | self::SKIP_DESTRUCTOR);
        if (__lazy_is_initializing($object)) { throw new Error('Can not reset an object while it is being initialized'); }
        if (__lazy_is_uninitialized($object)) { throw new ReflectionException('Object is already lazy'); }
        return __reflect_reset_lazy($this->name, $object, true, $factory, $options);
    }
    public function isUninitializedLazyObject($object) { return __lazy_is_uninitialized($object); }
    public function getLazyInitializer($object) { return __lazy_get_initializer($object); }
    public function initializeLazyObject($object) { return __lazy_initialize($object); }
    public function markLazyObjectAsInitialized($object) { return __lazy_mark_initialized($object); }
    public function isInstantiable() {
        if (!class_exists($this->name, false) || $this->isAbstract() || $this->isEnum()) { return false; }
        if ($this->name === 'Closure') { return false; }
        // the constructor in force, a private one of a parent included
        for ($c = $this->name; $c !== false; $c = get_parent_class($c)) {
            $i = __reflect_method_info($c, '__construct');
            if ($i !== false) { return $i['visibility'] === 'public'; }
        }
        return true;
    }
    public function isCloneable() {
        if ($this->isInterface() || $this->isTrait() || $this->isAbstract() || $this->isEnum()) { return false; }
        // (lot 92) Internal classes whose objects have no clone handler (taken from PHP 8.5.7), and whatever extends them.
        static $no = null;
        $no ??= array_flip(explode(' ', 'internaliterator exception error generator weakreference fiber opensslcertificate opensslcertificatesigningrequest opensslasymmetrickey sqlite3 sqlite3stmt sqlite3result inflatecontext deflatecontext curlmultihandle curlsharehandle curlsharepersistenthandle dba\\connection recursiveiteratoriterator iteratoriterator callbackfilteriterator parentiterator regexiterator globiterator splfileobject ffi ffi\\ctype finfo ftp\\connection gdimage gdfont collator intllistformatter resourcebundle intliterator ldap\\connection ldap\\result ldap\\resultentry directory mysqli_driver mysqli mysqli_warning mysqli_result mysqli_stmt odbc\\connection odbc\\result pdo pdostatement pdorow pgsql\\connection pgsql\\result pgsql\\lob random\\engine\\secure random\\randomizer reflectionfunction reflectiongenerator reflectionparameter reflectionnamedtype reflectionuniontype reflectionintersectiontype reflectionmethod reflectionclass reflectionproperty reflectionclassconstant reflectionextension reflectionzendextension reflectionreference reflectionattribute reflectionfiber reflectionconstant shmop snmp soapserver soap\\url soap\\sdl socket addressinfo sysvmessagequeue sysvsemaphore sysvsharedmemory tidy tidynode dom\\implementation domnodelist dom\\nodelist domnamednodemap dom\\namednodemap dom\\dtdnamednodemap dom\\htmlcollection domxpath dom\\xpath dom\\tokenlist xmlparser xmlreader xmlwriter xsltprocessor ziparchive'));
        for ($c = $this->name; $c !== false; $c = get_parent_class($c)) { if (isset($no[strtolower($c)])) { return false; } }
        if ($this->hasMethod('__clone')) {
            return $this->getMethod('__clone')->isPublic();
        }
        return true;
    }
    public function isInterface() { return interface_exists($this->name); }
    public function isTrait() { return trait_exists($this->name); }
    public function isEnum() { return in_array('UnitEnum', class_implements($this->name)); }
    public function isFinal() { return __reflect_class_modifiers($this->name)['final'] || in_array(strtolower($this->name), ['generator', 'closure', 'fiber'], true); } // (lot 91: the engine's own final classes)
    public function isAbstract() { return __reflect_class_modifiers($this->name)['abstract']; }
    // Bitmask of class modifiers. Only an *explicit* `abstract class` sets 64;
    // interfaces/traits (whose methods are implicitly abstract) return 0, as does
    // a plain class. `final` is 32.
    public function getModifiers() {
        $m = 0;
        if (!$this->isInterface() && !$this->isTrait() && $this->isAbstract()) { $m |= 64; }
        if ($this->isFinal()) { $m |= 32; }
        if ($this->isReadOnly()) { $m |= 65536; }
        return $m;
    }
    public function isInstance($object) { return $object instanceof $this->name; }
    // A class is iterable when it implements Traversable (via Iterator or
    // IteratorAggregate); class_implements includes inherited interfaces.
    public function isIterateable() {
        if (!class_exists($this->name, false) || __reflect_class_modifiers($this->name)['abstract']) { return false; } // (an interface, a trait, an abstract class: nothing to iterate)
        return in_array('Traversable', class_implements($this->name), true);
    }
    public function isIterable() { return $this->isIterateable(); }
    // Static properties as a `name => value` map (own + inherited), values current.
    public function getStaticProperties() {
        $all = __reflect_static_props($this->name);
        // (lot 92) A private static of an ancestor is not a property of this class.
        if (get_parent_class($this->name) !== false) { foreach ($all as $n => $_) { if (!self::hasProperty($n)) { unset($all[$n]); } } }
        return $all;
    }
    public function getStaticPropertyValue(string $name, $default = null) {
        $props = $this->getStaticProperties();
        if (array_key_exists($name, $props)) { return $props[$name]; }
        if (func_num_args() >= 2) { return $default; }
        // A typed static still uninitialized is not listed: reading it is the engine's error.
        if (property_exists($this->name, $name)) {
            $p = new ReflectionProperty($this->name, $name);
            if ($p->isStatic()) { throw new Error(sprintf('Typed property %s::$%s must not be accessed before initialization', $this->name, $name)); }
        }
        throw new ReflectionException(sprintf('Property %s::$%s does not exist', $this->name, $name));
    }
    public function setStaticPropertyValue(string $name, $value) {
        if (!__reflect_static_prop_set($this->name, $name, $value)) {
            throw new ReflectionException(sprintf('Class %s does not have a property named %s', $this->name, $name));
        }
    }
    public function hasProperty($name) {
        if (ReflectionProperty::__enumInfo($this->name, $name) !== false) { return true; }
        if (!property_exists($this->name, $name)) { return false; }
        // An ancestor's PRIVATE property is invisible to a subclass' reflection
        // surface: hasProperty() must agree with getProperty()/new
        // ReflectionProperty() (which throw for it), else a caller that guards a
        // getProperty() with hasProperty() still hits the exception
        // (Doctrine ORM ClassMetadata::isTypedProperty, GH11199).
        $decl = __reflect_prop_declaring_class($this->name, $name);
        if ($decl !== false && strcasecmp($decl, $this->name) !== 0) {
            $info = __reflect_prop_details($decl, $name);
            if (is_array($info) && ($info['visibility'] ?? null) === 'private') {
                return false;
            }
        }
        return true;
    }
    public function getProperty(string $name) {
        if (($at = strpos($name, '::')) !== false) { // (lot 91) `Base::prop`: the property as the named base class declares it
            $cn = substr($name, 0, $at); $pn = substr($name, $at + 2);
            if (!class_exists($cn) && !interface_exists($cn) && !trait_exists($cn)) { throw new ReflectionException('Class "' . strtolower($cn) . '" does not exist'); }
            $cn = (new ReflectionClass($cn))->name;
            if (!is_a($this->name, $cn, true)) { throw new ReflectionException('Fully qualified property name ' . $cn . '::$' . $pn . ' does not specify a base class of ' . $this->name); }
            if (!property_exists($cn, $pn)) { throw new ReflectionException('Property ' . $cn . '::$' . $pn . ' does not exist'); }
            return new ReflectionProperty($cn, $pn);
        }
        return new ReflectionProperty($this->name, $name);
    }
    public function getProperties($filter = null) {
        $out = [];
        // The host lists [declaring class, name] in Zend's order (own declarations first, static ones
        // included, an ancestor's private ones left out); the filter keeps a property that has ANY of its bits.
        foreach (__reflect_prop_list($this->name) as $pair) {
            $rp = new ReflectionProperty($pair[0], $pair[1]);
            if ($filter !== null && ($rp->getModifiers() & $filter) === 0) { continue; }
            $out[] = $rp;
        }
        if (enum_exists($this->name, false)) {
            foreach (is_subclass_of($this->name, 'BackedEnum') ? ['name', 'value'] : ['name'] as $n) {
                $rp = new ReflectionProperty($this->name, $n);
                if ($filter === null || ($rp->getModifiers() & $filter) !== 0) { $out[] = $rp; }
            }
        }
        return $out;
    }
    // A trait's constants cannot be read as `T::C` (Zend refuses): Reflection reads its table.
    // (lot 92) A private constant of an ancestor is not a constant of this class.
    private function __constHidden($n) {
        if (get_parent_class($this->name) === false) { return false; }
        $i = __reflect_class_const_info($this->name, $n);
        return $i !== false && $i['visibility'] === 'private' && strcasecmp($i['declaringClass'], $this->name) !== 0;
    }
    public function hasConstant($name) { return !self::__constHidden($name) && (defined($this->name . '::' . $name) || ($this->isTrait() && array_key_exists($name, __reflect_class_constants($this->name)))); }
    public function getConstant(string $name) {
        if (!$this->hasConstant($name)) {
            __deprecated_from_caller('ReflectionClass::getConstant() for a non-existent constant is deprecated, use ReflectionClass::hasConstant() to check if the constant exists');
            return false;
        }
        return $this->isTrait() ? __reflect_class_constants($this->name)[$name] : constant($this->name . '::' . $name);
    }
    public function getConstants($filter = null) {
        $all = $filter === null
            ? __reflect_class_constants($this->name)
            : __reflect_class_constants($this->name, $filter);
        if (get_parent_class($this->name) !== false) { foreach ($all as $n => $_) { if (self::__constHidden($n)) { unset($all[$n]); } } }
        return self::__inhFirst($all);
    }
    // (lot 93) The inherited constants come in the parent's order: before its own for an internal class, after them for a user class.
    private function __inhFirst($all) {
        $p = get_parent_class($this->name);
        if ($p === false) { return $all; }
        $inh = [];
        foreach ((new ReflectionClass($p))->getConstants() as $n => $_) {
            if (array_key_exists($n, $all) && strcasecmp(__reflect_class_const_info($this->name, $n)['declaringClass'], $this->name) !== 0) { $inh[$n] = $all[$n]; }
        }
        return $this->getFileName() === false ? $inh + $all : array_diff_key($all, $inh) + $inh;
    }
    public function getReflectionConstant($name) {
        if (self::__constHidden($name)) { return false; }
        try { return new ReflectionClassConstant($this->name, $name); }
        catch (ReflectionException $e) { return false; }
    }
    public function getReflectionConstants($filter = null) {
        $out = [];
        foreach (__reflect_class_const_names($this->name) as $n) {
            if (self::__constHidden($n)) { continue; }
            $rc = new ReflectionClassConstant($this->name, $n);
            if ($filter === null || ($rc->getModifiers() & $filter)) { $out[$n] = $rc; }
        }
        return array_values(self::__inhFirst($out));
    }
    public function implementsInterface(ReflectionClass|string $interface) {
        $n = $interface instanceof ReflectionClass ? $interface->name : $interface;
        if (!interface_exists($n)) {
            if (!class_exists($n, false) && !trait_exists($n, false)) { throw new ReflectionException('Interface "' . $n . '" does not exist'); }
            throw new ReflectionException((new ReflectionClass($n))->name . ' is not an interface');
        }
        return is_a($this->name, $n, true); // (an interface implements itself)
    }
    public function isSubclassOf(ReflectionClass|string $class) {
        $n = $class instanceof ReflectionClass ? $class->name : $class;
        if (!class_exists($n) && !interface_exists($n, false) && !trait_exists($n, false)) { throw new ReflectionException('Class "' . $n . '" does not exist'); }
        return strcasecmp(ltrim($n, '\\'), $this->name) !== 0 && is_a($this->name, $n, true);
    }
    public function getParentClass() {
        $p = get_parent_class($this->name);
        return $p === false ? false : new ReflectionClass($p);
    }
    public function getInterfaceNames() { return array_values(class_implements($this->name)); }
    public function getInterfaces() {
        $out = [];
        foreach (class_implements($this->name) as $i) { $out[$i] = new ReflectionClass($i); }
        return $out;
    }
    public function getTraitNames() { return array_values(class_uses($this->name)); }
    public function getTraits() {
        $out = [];
        foreach (class_uses($this->name) as $t) { $out[$t] = new ReflectionClass($t); }
        return $out;
    }
    public function getTraitAliases() { return []; }
    public function getDefaultProperties() { return __reflect_prop_defaults($this->name); }
    public function getNamespaceName() {
        $p = strrpos($this->name, '\\');
        return $p === false ? '' : substr($this->name, 0, $p);
    }
    public function inNamespace() { return strpos($this->name, '\\') !== false; }
    public function getMethod(string $name) { return $this->name === 'Closure' && strcasecmp($name, '__invoke') === 0 ? $this->__ci() : new ReflectionMethod($this->name, $name); }
    // (lot 81) `Closure::__invoke` as the class alone has it: no parameters (a ReflectionObject has the closure's own).
    public function __ci() { return ReflectionMethod::__made('Closure', '__invoke', ReflectionMethod::__engineInfo(null, 'Closure', '__invoke', true), null); }
    public function getConstructor() {
        return method_exists($this->name, '__construct')
            ? new ReflectionMethod($this->name, '__construct') : null;
    }
    public function getMethods($filter = null) {
        $out = [];
        // All visibilities, parent chain included (get_class_methods filters
        // to public outside the class -- PHPUnit's #[Before] hooks are protected).
        foreach (__reflect_method_names($this->name) as $m) {
            $rm = new ReflectionMethod($this->name, $m);
            if ($filter !== null && ($rm->getModifiers() & $filter) === 0) { continue; }
            $out[] = $rm;
        }
        // The engine's own methods of an enum come after the declared ones.
        foreach (['cases', 'from', 'tryFrom'] as $m) {
            if (ReflectionMethod::__engineInfo(null, $this->name, $m) === false || method_exists($this->name, $m) && __reflect_method_info($this->name, $m) !== false) { continue; }
            $rm = new ReflectionMethod($this->name, $m);
            if ($filter === null || ($rm->getModifiers() & $filter) !== 0) { $out[] = $rm; }
        }
        if ($this->name === 'Closure' && ($filter === null || ($filter & 1) !== 0)) { $out[] = $this->__ci(); }
        return $out;
    }
    public function hasMethod($name) {
        // (lot 98) A name in "__" may be the engine's own: the info host does not know it then.
        if (method_exists($this->name, $name) && (strncmp($name, '__', 2) !== 0 || __reflect_method_info($this->name, $name) !== false) || ReflectionMethod::__engineInfo(null, $this->name, $name) !== false || (strcasecmp($this->name, 'Closure') === 0 && strcasecmp($name, '__invoke') === 0)) { return true; }
        for ($c = get_parent_class($this->name); $c !== false; $c = get_parent_class($c)) { if (method_exists($c, $name) && (strncmp($name, '__', 2) !== 0 || __reflect_method_info($c, $name) !== false)) { return true; } } // (lot 91) an ancestor's private method counts
        return false;
    }
}
abstract class ReflectionType {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    abstract public function allowsNull(): bool;
    abstract public function __toString(): string;
}
class ReflectionUnionType extends ReflectionType {
    public $__types; public $__nullable;
    public function getTypes() { return $this->__types; }
    public function allowsNull(): bool { return $this->__nullable; }
    public function __toString(): string {
        $parts = [];
        foreach ($this->__types as $t) { $parts[] = $t instanceof ReflectionIntersectionType ? '(' . $t . ')' : $t->getName(); } // (lot 98)
        return implode('|', $parts);
    }
    public static function __fromInfo($t) {
        $r = new ReflectionUnionType();
        $types = [];
        foreach ($t['types'] as $m) { $types[] = ReflectionNamedType::__fromInfo($m); }
        $r->__types = $types;
        $r->__nullable = $t['nullable'];
        return $r;
    }
}
class ReflectionIntersectionType extends ReflectionType {
    public $__types;
    public function getTypes() { return $this->__types; }
    public function allowsNull(): bool { return false; }
    public function __toString(): string {
        $parts = [];
        foreach ($this->__types as $t) { $parts[] = $t->getName(); }
        return implode('&', $parts);
    }
    public static function __fromInfo($t) {
        $r = new ReflectionIntersectionType();
        $types = [];
        foreach ($t['types'] as $m) { $types[] = ReflectionNamedType::__fromInfo($m); }
        $r->__types = $types;
        return $r;
    }
}
class ReflectionNamedType extends ReflectionType {
    public $__name; public $__builtin; public $__nullable;
    public function getName() { return $this->__name; }
    public function allowsNull(): bool { return $this->__nullable; }
    public function isBuiltin() { return $this->__builtin; }
    public function __toString(): string {
        $q = ($this->__nullable && $this->__name !== 'mixed' && $this->__name !== 'null') ? '?' : '';
        return $q . $this->__name;
    }
    public static function __fromInfo($t) {
        if ($t === false) { return null; }
        if (isset($t['kind'])) {
            return $t['kind'] === 'intersection'
                ? ReflectionIntersectionType::__fromInfo($t)
                : ReflectionUnionType::__fromInfo($t);
        }
        $r = new ReflectionNamedType();
        $r->__name = $t['name']; $r->__builtin = $t['builtin']; $r->__nullable = $t['nullable'];
        return $r;
    }
}
class ReflectionParameter implements Reflector {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public $name;
    public $__pos; public $__optional; public $__variadic; public $__byref;
    public $__type; public $__hasDefault; public $__default;
    public $__declClass; public $__declFunc; public $__defaultConst; public $__defaultError; public $__promoted; public $__raw; public $__text;
    public function __construct($function = null, int|string $param = null) {
        if (func_num_args() === 0) { return; } // internal factory path (__fromInfo)
        if (func_num_args() === 1) { throw new ArgumentCountError('ReflectionParameter::__construct() expects exactly 2 arguments, 1 given'); }
        if ($function instanceof Closure) {
            $info = __reflect_closure_info($function);
            if ($info !== false && strncmp($info['name'] ?? '', '{closure', 8) === 0) { foreach ($info['params'] as $k => $p) { $info['params'][$k]['declFunc'] = $function; } } // (found again by value)
        } elseif (is_string($function)) {
            $info = __reflect_func_info($function);
            if ($info === false) { throw new ReflectionException('Function ' . $function . '() does not exist'); }
        } elseif (is_array($function)) {
            $c = $function[0] ?? null; $m = $function[1] ?? null;
            if ($c === null || $m === null) { throw new ReflectionException('Expected array($object, $method) or array($classname, $method)'); }
            if (!is_object($c) && !class_exists($c) && !interface_exists($c, false) && !trait_exists($c, false)) { throw new ReflectionException('Class "' . $c . '" does not exist'); }
            $info = __reflect_method_info(is_object($c) ? get_class($c) : $c, $m);
            if ($info === false) { $info = ReflectionMethod::__engineInfo($c, is_object($c) ? get_class($c) : $c, $m); }
            if ($info === false) { throw new ReflectionException('Method ' . (new ReflectionClass($c))->name . '::' . $m . '() does not exist'); }
        } elseif (is_object($function)) {
            $info = __reflect_method_info($function, '__invoke');
            if ($info === false) { throw new ReflectionException('Method ' . get_class($function) . '::__invoke() does not exist'); }
        } else {
            throw new ReflectionException('ReflectionParameter::__construct(): Argument #1 ($function) must be a string, an array(class, method), or a callable object, ' . get_debug_type($function) . ' given');
        }
        if (is_int($param) && $param < 0) { throw new ValueError('ReflectionParameter::__construct(): Argument #2 ($param) must be greater than or equal to 0'); }
        foreach ($info['params'] as $p) {
            if ((is_int($param) && $p['position'] === $param) || $p['name'] === $param) {
                $this->__init($p); return;
            }
        }
        throw new ReflectionException('The parameter specified by its ' . (is_int($param) ? 'offset' : 'name') . ' could not be found');
    }
    public function __init($p) {
        $this->name = $p['name']; $this->__pos = $p['position'];
        $this->__optional = $p['optional']; $this->__variadic = $p['variadic'];
        $this->__byref = $p['byref']; $this->__type = $p['type'];
        $this->__hasDefault = $p['hasDefault'] && $p['optional']; $this->__default = $p['default']; // (lot 91) a default before a required parameter is dropped, like Zend
        $this->__declClass = $p['declClass'] ?? ''; $this->__declFunc = $p['declFunc'] ?? '';
        $this->__defaultConst = $p['defaultConstant'] ?? false;
        $this->__defaultError = $p['defaultError'] ?? false;
        $this->__promoted = $p['promoted'] ?? false;
        $this->__text = $p['text'] ?? null; // (lot 95) a default that stays an expression, as Zend prints it
        $this->__raw = $p['raw'] ?? null; // (lot 81) the default of an internal function, as text
    }
    public function isPromoted() { return $this->__promoted; }
    public function isDefaultValueConstant() {
        if (!$this->__hasDefault) {
            throw new ReflectionException('Internal error: Failed to retrieve the default value');
        }
        return $this->__defaultConst !== false;
    }
    public function getDefaultValueConstantName() {
        if (!$this->__hasDefault) {
            throw new ReflectionException('Internal error: Failed to retrieve the default value');
        }
        return $this->__defaultConst === false ? null : $this->__defaultConst;
    }
    public static function __fromInfo($p) { $r = new ReflectionParameter(); $r->__init($p); return $r; }
    public function getName() { return $this->name; }
    public function getPosition() { return $this->__pos; }
    public function isOptional() { return $this->__optional; }
    public function isVariadic() { return $this->__variadic; }
    public function isPassedByReference() { return (bool) $this->__byref; }
    public function canBePassedByValue() { return $this->__byref !== true; } // (2: by reference when it can, as array_multisort())
    public function hasType() { return $this->__type !== false; }
    public function getType() { return ReflectionNamedType::__fromInfo($this->__type); }
    public function allowsNull() { return $this->__type === false ? true : $this->__type['nullable']; }
    public function isDefaultValueAvailable() { return $this->__hasDefault; }
    public function getDefaultValue() {
        if (!$this->__hasDefault) {
            throw new ReflectionException('Internal error: Failed to retrieve the default value');
        }
        if ($this->__raw !== null) { // (lot 81) internal: the constant by its name, else the value the table carries
            return $this->__defaultConst !== false && defined($this->__defaultConst) ? constant($this->__defaultConst) : (is_string($this->__default) ? unserialize(base64_decode($this->__default)) : $this->__default);
        }
        // A default that could not be evaluated surfaces its error here (lazily),
        // never at ReflectionParameter construction (PHP evaluates on demand).
        if ($this->__defaultError !== false) {
            throw new Error($this->__defaultError);
        }
        return $this->__default;
    }
    // The declaring function/method of this parameter.
    public function getDeclaringFunction() {
        if ($this->__declFunc instanceof Closure) { return $this->__declClass === 'Closure' ? new ReflectionMethod($this->__declFunc, '__invoke') : new ReflectionFunction($this->__declFunc); }
        return $this->__declClass !== ''
            ? new ReflectionMethod($this->__declClass, $this->__declFunc)
            : new ReflectionFunction($this->__declFunc);
    }
    // The class the parameter is declared in, or null for a plain function.
    public function getDeclaringClass() {
        if ($this->__declClass === '') { return null; } // (Zend's class factory: a ReflectionEnum for an enum; asked once per class)
        static $enums = []; $c = $this->__declClass; return ($enums[$c] ??= enum_exists($c, false)) ? new ReflectionEnum($c) : new ReflectionClass($c);
    }
    // Deprecated (pre-8.0): the ReflectionClass of a class-typed parameter, else
    // null. `self`/`parent`/`static` resolve against the declaring class.
    #[\Deprecated(message: "use ReflectionParameter::getType() instead", since: "8.0")]
    public function getClass() {
        $t = $this->__type;
        if ($t !== false && ($t['kind'] ?? '') === 'union') { // (lot 96) scalars beside ONE class: that class
            $of = [];
            foreach ($t['types'] as $m) { if (isset($m['kind']) || !$m['builtin']) { $of[] = $m; } }
            if (count($of) !== 1) { return null; }
            $t = $of[0];
        }
        if ($t === false || isset($t['kind']) || $t['builtin']) { return null; }
        $n = $t['name'];
        if ($this->__declFunc instanceof Closure && (strcasecmp($n, 'self') === 0 || strcasecmp($n, 'parent') === 0)) { // (lot 91) a closure answers from its scope class
            $sc = (new ReflectionFunction($this->__declFunc))->getClosureScopeClass();
            if ($sc === null) { throw new ReflectionException('Parameter uses "' . strtolower($n) . '" as type but function is not a class member'); }
            if (strcasecmp($n, 'self') === 0) { $n = $sc->name; }
            else { $n = get_parent_class($sc->name); if ($n === false) { throw new ReflectionException('Parameter uses "parent" as type although class does not have a parent'); } }
        }
        elseif (strcasecmp($n, 'self') === 0 || strcasecmp($n, 'static') === 0) { $n = $this->__declClass; }
        elseif (strcasecmp($n, 'parent') === 0) { $n = get_parent_class($this->__declClass); }
        return $n === '' || $n === false ? null : new ReflectionClass($n);
    }
    // Deprecated type predicates (pre-8.0): true for a bare `array`/`callable` hint.
    #[\Deprecated(message: "use ReflectionParameter::getType() instead", since: "8.0")]
    public function isArray() {
        return $this->__type !== false && !isset($this->__type['kind'])
            && strcasecmp($this->__type['name'], 'array') === 0;
    }
    #[\Deprecated(message: "use ReflectionParameter::getType() instead", since: "8.0")]
    public function isCallable() {
        return $this->__type !== false && !isset($this->__type['kind'])
            && strcasecmp($this->__type['name'], 'callable') === 0;
    }
    // `Parameter #N [ <optional> Type $name = DEFAULT ]` (oracle format).
    // PHPUnit's mock generator parses the piece after ' = ' as *source code*
    // for an object default, so enum cases render `\FQCN::CASE`.
    public function __toString() {
        // A variadic is <optional> without a default; the ` = DEFAULT` suffix is
        // driven separately by whether a default value is available.
        $opt = $this->isOptional();
        $hasDefault = $this->isDefaultValueAvailable();
        $s = 'Parameter #' . $this->getPosition() . ' [ <' . ($opt ? 'optional' : 'required') . '> ';
        $t = $this->getType();
        $ts = '';
        if ($t !== null) {
            if (!($t instanceof ReflectionNamedType)) {
                $ts = (string) $t; // (lot 98)
            } else {
                $ts = $t->getName();
                if ($t->allowsNull() && $ts !== 'null' && $ts !== 'mixed') { $ts = '?' . $ts; }
            }
        }
        $s .= ($ts !== '' ? $ts . ' ' : '') . ($this->isPassedByReference() ? '&' : '') . ($this->isVariadic() ? '...' : '') . '$' . $this->getName();
        if ($hasDefault && !$this->isVariadic()) {
            $v = $this->__default; $k = $this->__defaultConst;
            // (lot 80) a default that is a constant shows its name as compiled; a class constant of a named class is fully qualified
            if ($this->__raw !== null) { $d = $this->__raw; }
            elseif ($this->__text !== null) { $d = $this->__text; }
            elseif ($k !== false) { $c = strstr($k, '::', true); $d = ($c === false || strpos($c, '\\') === false) ? $k : '\\' . $k; } // (a namespaced class: fully qualified)
            elseif ($v === null) { $d = 'NULL'; }
            elseif (is_object($v)) {
                $d = ($v instanceof UnitEnum) ? '\\' . get_class($v) . '::' . $v->name : 'new \\' . get_class($v) . '(...)';
            }
            elseif (is_array($v) || is_string($v)) { $d = ReflectionProperty::__val($v); }
            else { $d = var_export($v, true); }
            $s .= ' = ' . $d;
        } elseif ($this->__defaultError === true) { $s .= ' = <default>'; } // (lot 81) Closure::__invoke: optional, value not retrievable
        return $s . ' ]';
    }
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        return ReflectionAttribute::__filter(__reflect_param_attributes($this->__declClass, $this->__declFunc, $this->__pos, $hostName), $name, $flags, 'ReflectionParameter');
    }
}
class ReflectionObject extends ReflectionClass {
    // The reflected instance is held host-side (keyed by this object's id) rather
    // than as a property, so a var_dump of a ReflectionObject shows only `name`
    // (matching Zend, which keeps the pointer internally).
    public function __construct($object) {
        parent::__construct($object);
        if (is_object($object)) { __reflect_object_bind($this, $object); }
    }
    // Full export format with the object's dynamic properties. The dynamic-prop
    // names come from a host that reads the property table directly, so a lazy
    // object is NOT initialized (init_trigger_reflection_object_toString).
    public function __toString() {
        return $this->__exportString(true, __reflect_object_dynprops($this));
    }
    // Unlike ReflectionClass, the instance's *dynamic* properties are part of
    // the surface (PHPUnit's assertObjectHasProperty polyfill keys off this).
    public function hasProperty($name) {
        return parent::hasProperty($name)
            || in_array($name, __reflect_object_dynprops($this), true);
    }
    public function getMethod($name) {
        $o = __reflect_object_instance($this);
        return new ReflectionMethod($o instanceof Closure ? $o : $this->name, $name);
    }
    public function __ci() { return new ReflectionMethod(__reflect_object_instance($this), '__invoke'); }
    public function getProperties($filter = null) {
        $out = parent::getProperties($filter);
        if ($filter === null || ($filter & 1) !== 0) { // (a dynamic property is public)
            $o = __reflect_object_instance($this);
            foreach (__reflect_object_dynprops($this) as $n) { $out[] = new ReflectionProperty($o, (string) $n); }
        }
        return $out;
    }
    public function getProperty($name) {
        if (!parent::hasProperty($name)
            && in_array($name, __reflect_object_dynprops($this), true)) {
            return new ReflectionProperty(__reflect_object_instance($this), $name);
        }
        return parent::getProperty($name);
    }
}
// A reference an array element holds (7.4). `fromArrayElement` returns null when
// the element is not a `&`-reference; `getId` yields the same string for two
// elements aliasing the same reference (Symfony var-exporter / deepclone rely on
// this to preserve shared references across a clone).
final class ReflectionReference {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    private $id;
    private function __construct() {}
    public static function fromArrayElement(array $array, int|string $key): ?ReflectionReference {
        if (!array_key_exists($key, $array)) {
            throw new ReflectionException('Array key not found');
        }
        $id = __reflect_ref_id($array, $key);
        if ($id === false) { return null; }
        $ref = new ReflectionReference();
        $ref->id = $id;
        return $ref;
    }
    public function getId(): string { return $this->id; }
}
// Reflects a suspended Generator: its current execution point, bound $this and
// the underlying function. Backed by the host, which reads the parked frame.
final class ReflectionGenerator {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    private $__gen;
    public function __construct(Generator $generator) { $this->__gen = $generator; }
    private function __live() { $i = __reflect_gen_info($this->__gen); if ($i[4]) { throw new ReflectionException('Cannot fetch information from a closed Generator'); } return $i; }
    public function getExecutingLine(): int { return $this->__live()[0]; }
    public function getExecutingFile() { return $this->__live()[1]; }
    public function getThis() { return $this->__live()[2]; }
    public function getFunction(): ReflectionFunctionAbstract {
        $name = __reflect_gen_info($this->__gen)[3];
        if (strpos($name, '::') !== false) {
            [$c, $m] = explode('::', $name, 2);
            return new ReflectionMethod($c, $m);
        }
        return new ReflectionFunction($name);
    }
    public function getExecutingGenerator(): Generator { $this->__live(); return $this->__gen; }
    public function isClosed(): bool { return __reflect_gen_info($this->__gen)[4]; }
    // The suspended call stack is not modelled; return an empty trace rather than
    // erroring (best-effort; the other accessors are exact).
    public function getTrace($options = 1): array { $this->__live(); return []; }
}
// Reflects a suspended Fiber: its current execution point and the callable it
// runs. Backed by the host, which reads the fiber's parked frame.
final class ReflectionFiber {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    private $__fiber;
    public function __construct(Fiber $fiber) { $this->__fiber = $fiber; }
    public function getFiber(): Fiber { return $this->__fiber; }
    // (lot 81) nothing to tell of a fiber that has not started or has ended
    private function __live() { if (!$this->__fiber->isStarted() || $this->__fiber->isTerminated()) { throw new Error('Cannot fetch information from a fiber that has not been started or is terminated'); } return __reflect_fiber_info($this->__fiber); }
    public function getExecutingLine(): int { return $this->__live()[0]; }
    public function getExecutingFile() { return $this->__live()[1]; }
    public function getCallable(): callable {
        if ($this->__fiber->isTerminated()) { throw new Error('Cannot fetch the callable from a fiber that has terminated'); }
        return __reflect_fiber_info($this->__fiber)[2];
    }
    // The suspended call stack is not modelled (see ReflectionGenerator::getTrace).
    public function getTrace($options = 1): array { $this->__live(); return []; }
}
class ReflectionConstant {
    public $name;
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function __construct(string $name) {
        if (!defined($name)) {
            throw new ReflectionException(sprintf('Constant "%s" does not exist', $name));
        }
        $this->name = $name;
    }
    public function getName() { return $this->name; }
    public function getValue() { return constant($this->name); }
    public function getNamespaceName() { $n = ltrim($this->name, '\\'); $p = strrpos($n, '\\'); return $p === false ? '' : substr($n, 0, $p); }
    public function getShortName() { $n = ltrim($this->name, '\\'); $p = strrpos($n, '\\'); return $p === false ? $n : substr($n, $p + 1); }
    // The extension is the group get_defined_constants(true) files the constant under; a script's own constant has none.
    public function getExtensionName() {
        $n = ltrim($this->name, '\\');
        foreach (get_defined_constants(true) as $e => $cs) { if ($e !== 'user' && array_key_exists($n, $cs)) { return ReflectionExtension::__named($e) ?? false; } }
        return false;
    }
    public function getExtension() { $e = $this->getExtensionName(); return $e === false ? null : new ReflectionExtension($e); }
    public function isDeprecated() { return count($this->getAttributes('Deprecated')) > 0; }
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        return ReflectionAttribute::__filter(__reflect_const_attributes($this->name, $hostName), $name, $flags, 'ReflectionConstant');
    }
    // `Constant [ <persistent> int NAME ] { VALUE }`: an engine or extension constant is persistent, one the script
    // declared is not; the value is printed as a string cast gives it (`Array` for an array).
    public function __toString() {
        $v = constant($this->name);
        $tmap = ['integer' => 'int', 'double' => 'float', 'boolean' => 'bool', 'NULL' => 'null'];
        $t = gettype($v);
        $val = is_array($v) ? 'Array' : (string) $v; // (an object constant refuses the cast, as in Zend)
        $user = get_defined_constants(true)['user'] ?? [];
        return sprintf("Constant [ %s%s %s ] { %s }\n", array_key_exists($this->name, $user) ? '' : '<persistent> ', $tmap[$t] ?? $t, $this->name, $val);
    }
}
class ReflectionClassConstant implements Reflector {
    const IS_PUBLIC = 1;
    const IS_PROTECTED = 2;
    const IS_PRIVATE = 4;
    const IS_FINAL = 32;
    public $name;
    public $class;
    public $__info;
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function __construct(object|string $class, string $constant) {
        $cls = is_object($class) ? get_class($class) : $class;
        $info = __reflect_class_const_info($cls, $constant);
        if ($info === false) {
            throw new ReflectionException(sprintf('Constant %s::%s does not exist', $cls, $constant));
        }
        $this->name = $constant;
        $this->class = $info['declaringClass'];
        $this->__info = $info;
    }
    public function getName() { return $this->name; }
    public function getValue() { return $this->__info['value']; }
    public function getDeclaringClass() { static $enums = []; $c = $this->class; return ($enums[$c] ??= enum_exists($c, false)) ? new ReflectionEnum($c) : new ReflectionClass($c); } // (Zend's class factory: a ReflectionEnum for an enum)
    public function isPublic() { return $this->__info['visibility'] === 'public'; }
    public function isProtected() { return $this->__info['visibility'] === 'protected'; }
    public function isPrivate() { return $this->__info['visibility'] === 'private'; }
    public function isFinal() { return $this->__info['final']; }
    public function isDeprecated() { return count($this->getAttributes('Deprecated')) > 0; }
    public function getDocComment() { return $this->__info['doc'] ?? false; }
    public function isEnumCase() { return $this->__info['enumCase']; }
    // PHP 8.3 typed class constants (lot 80): the declared type, as the host hands it out.
    public function getType() { return ReflectionNamedType::__fromInfo($this->__info['type'] ?? false); }
    public function hasType() { return ($this->__info['type'] ?? false) !== false; }
    public function getModifiers() {
        $m = 0;
        if ($this->__info['visibility'] === 'public') { $m |= self::IS_PUBLIC; }
        elseif ($this->__info['visibility'] === 'protected') { $m |= self::IS_PROTECTED; }
        else { $m |= self::IS_PRIVATE; }
        if ($this->__info['final']) { $m |= self::IS_FINAL; }
        return $m;
    }
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        return ReflectionAttribute::__filter(__reflect_classconst_attributes($this->class, $this->name, $hostName), $name, $flags, 'ReflectionClassConstant');
    }
    // `Constant [ VIS TYPE NAME ] { VALUE }` (ext/reflection golden output). The
    // type shown matches the declared type for a typed constant and the value's
    // type for an untyped one; for scalars they coincide, so derive from the value.
    public function __toString() {
        $vis = $this->__info['visibility'];
        $v = $this->getValue();
        $tmap = ['integer' => 'int', 'double' => 'float', 'boolean' => 'bool', 'NULL' => 'null'];
        $t = gettype($v);
        $type = $tmap[$t] ?? $t; $dt = $this->getType();
        if (is_bool($v)) { $val = $v ? '1' : ''; } // (the engine prints the string value)
        elseif ($v === null) { $val = ''; }
        elseif (is_string($v)) { $val = $v; }
        elseif (is_object($v)) { $type = get_class($v); $val = 'Object'; } // (an enum case, or an object constant)
        elseif (is_array($v)) { $val = 'Array'; }
        else { $val = (string) $v; }
        if ($dt !== null) { $type = (string) $dt; }
        $doc = $this->getDocComment();
        return ($doc === false ? '' : $doc . "\n") . 'Constant [ ' . ($this->__info['final'] ? 'final ' : '') . "$vis $type {$this->name} ] { $val }\n";
    }
}
class ReflectionEnumUnitCase extends ReflectionClassConstant {
    public function __construct(object|string $class, string $constant) {
        parent::__construct($class, $constant);
        $v = $this->getValue();
        if (!($v instanceof UnitEnum) || $v->name !== $constant || strcasecmp(get_class($v), $this->class) !== 0) {
            throw new ReflectionException(sprintf('Constant %s::%s is not a case', $this->class, $constant));
        }
        if (static::class !== 'ReflectionEnumUnitCase' && $this instanceof ReflectionEnumBackedCase && !($v instanceof BackedEnum)) {
            throw new ReflectionException(sprintf('Enum case %s::%s is not a backed case', $this->class, $constant));
        }
    }
    // getValue() is inherited: __reflect_class_const_info returns the case
    // singleton as the constant's value.
    public function getEnum() { return new ReflectionEnum($this->class); }
}
class ReflectionEnumBackedCase extends ReflectionEnumUnitCase {
    public function __construct(object|string $class, string $constant) { parent::__construct($class, $constant); }
    public function getBackingValue() { return $this->getValue()->value; }
}
class ReflectionEnum extends ReflectionClass {
    public function __construct(object|string $objectOrClass) {
        parent::__construct($objectOrClass);
        if (!enum_exists($this->name, false)) { throw new ReflectionException(sprintf('Class "%s" is not an enum', $this->name)); }
    }
    public function isBacked() { return in_array('BackedEnum', class_implements($this->name)); }
    public function getBackingType() { return ReflectionNamedType::__fromInfo(__reflect_enum_backing($this->name)); }
    public function hasCase($name) {
        $cls = $this->name;
        foreach ($cls::cases() as $c) { if ($c->name === $name) { return true; } }
        return false;
    }
    public function getCase($name) {
        if (!$this->hasCase($name)) {
            throw new ReflectionException(sprintf($this->hasConstant($name) ? '%s::%s is not a case' : 'Case %s::%s does not exist', $this->name, $name));
        }
        return $this->isBacked()
            ? new ReflectionEnumBackedCase($this->name, $name)
            : new ReflectionEnumUnitCase($this->name, $name);
    }
    public function getCases() {
        $out = [];
        $cls = $this->name;
        $backed = $this->isBacked();
        foreach ($cls::cases() as $c) {
            $out[] = $backed
                ? new ReflectionEnumBackedCase($this->name, $c->name)
                : new ReflectionEnumUnitCase($this->name, $c->name);
        }
        return $out;
    }
}
abstract class ReflectionFunctionAbstract implements Reflector {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    // A closure's whole synthetic name is its short name, whatever it contains.
    public function getShortName() {
        $p = strncmp($this->name, '{closure', 8) === 0 ? false : strrpos($this->name, '\\');
        return $p === false ? $this->name : substr($this->name, $p + 1);
    }
    public function getNamespaceName() {
        $p = strncmp($this->name, '{closure', 8) === 0 ? false : strrpos($this->name, '\\');
        return $p === false ? '' : substr($this->name, 0, $p);
    }
    public function inNamespace() { return $this->getNamespaceName() !== ''; }
}
class ReflectionFunction extends ReflectionFunctionAbstract {
    const IS_DEPRECATED = 2048;
    public $name;
    public $__info;
    public $__closure;
    public function __construct(Closure|string $function) {
        $name = $function;
        if ($name instanceof Closure) {
            $this->__closure = $name;
            $this->__info = __reflect_closure_info($name);
            // Zend reports the wrapped callable's name: the bare method name for
            // a method-backed closure, the function name for a first-class
            // callable, `{closure:file:line}` for a genuinely anonymous one.
            $this->name = ($this->__info !== false && isset($this->__info['name']))
                ? $this->__info['name'] : '{closure}';
        } else {
            $this->name = is_string($name) ? $name : '{closure}';
            $this->__info = __reflect_func_info($this->name);
            // A callable INTERNAL builtin (registry/host) has no lowered body
            // to introspect: reflect it as an internal function with an empty
            // parameter list (declared residue: real param metadata absent —
            // the reflection corpus' check_all only needs the walk to not
            // throw, WP-17).
            if ($this->__info === false && function_exists($this->name)) {
                $this->__info = array('params' => array(), 'returnType' => false);
            }
        }
        if ($this->__info === false) {
            throw new ReflectionException(sprintf('Function %s() does not exist', $this->name));
        }
    }
    public function getName() { return $this->name; }
    public function getParameters() {
        $out = [];
        foreach ($this->__info['params'] as $p) {
            $rp = ReflectionParameter::__fromInfo($p);
            // A closure has no name to find its parameters' attributes by: the host takes the value.
            if ($this->__closure !== null) { $rp->__declFunc = $this->__closure; }
            $out[] = $rp;
        }
        return $out;
    }
    public function getNumberOfParameters() { return count($this->__info['params']); }
    public function getNumberOfRequiredParameters() {
        $n = 0;
        foreach ($this->__info['params'] as $p) { if (!$p['optional']) { $n++; } }
        return $n;
    }
    public function isVariadic() {
        foreach ($this->__info['params'] as $p) { if ($p['variadic']) { return true; } }
        return false;
    }
    public function getDocComment() { return $this->__info['doc'] ?? false; }
    public function getReturnType() { return ReflectionNamedType::__fromInfo($this->__info['returnType']); }
    public function hasReturnType() { return $this->__info['returnType'] !== false; }
    public function getFileName() { return $this->__info['file'] ?? false; }
    public function getStartLine() { return $this->__info['startLine'] ?? false; }
    public function getEndLine() { return $this->__info['endLine'] ?? false; }
    public function isUserDefined() { return ($this->__info['file'] ?? false) !== false; }
    public function isInternal() { return ($this->__info['file'] ?? false) === false; }
    public function isClosure() { return $this->__closure !== null; }
    public function getExtensionName() { return $this->isUserDefined() || $this->__closure !== null ? false : (ReflectionExtension::__named(__reflect_ext('f', $this->name)) ?? false); }
    public function getExtension() { $e = $this->getExtensionName(); return $e === false ? null : new ReflectionExtension($e); }
    public function isDisabled() {
        __deprecated_from_caller('Method ReflectionFunction::isDisabled() is deprecated since 8.0, as ReflectionFunction can no longer be constructed for disabled functions');
        return false;
    }
    // Anonymous = a genuine `function () {}` literal; a first-class callable
    // or method-backed closure reports the named function (Zend checks the
    // ZEND_ACC_ANON_FUNCTION flag, visible here as the `{closure:…}` name).
    public function isAnonymous() {
        return $this->__closure !== null && strncmp($this->name, '{closure', 8) === 0;
    }
    // Closure binding surface: null for a named-function reflection.
    public function getClosureThis() {
        return $this->__closure !== null ? __reflect_closure_bind($this->__closure)[0] : null;
    }
    public function getClosureScopeClass() {
        if ($this->__closure === null) { return null; }
        $s = __reflect_closure_bind($this->__closure)[1];
        return $s === null ? null : new ReflectionClass($s);
    }
    // The called scope: the bound $this's class when bound, else the closure's
    // called class (the creating frame's), else the scope class — oracle-pinned.
    public function getClosureCalledClass() {
        if ($this->__closure === null) { return null; }
        $b = __reflect_closure_bind($this->__closure);
        if (is_object($b[0])) { return new ReflectionClass(get_class($b[0])); }
        $c = $b[3] ?? $b[1];
        return $c === null ? null : new ReflectionClass($c);
    }
    public function isStatic() {
        return $this->__closure !== null && __reflect_closure_bind($this->__closure)[2];
    }
    public function getClosureUsedVariables() {
        return $this->__closure !== null ? __reflect_closure_uses($this->__closure) : [];
    }
    public function getStaticVariables() { return __reflect_static_vars(null, $this->name); }
    public function isGenerator() { return $this->__info['isGenerator'] ?? false; }
    public function returnsReference() { return $this->__info['byRef'] ?? false; }
    // Deprecated via the #[\Deprecated] attribute (8.4).
    public function isDeprecated() { return ($this->__info['deprecated'] ?? false) || count($this->getAttributes('Deprecated')) > 0; }
    public function invoke(...$args) { return call_user_func_array($this->__closure ?? $this->name, $args); }
    public function invokeArgs($args) { return call_user_func_array($this->__closure ?? $this->name, $args); }
    // The underlying closure (for a Closure-reflection) or the named function
    // wrapped as one.
    public function getClosure() {
        return $this->__closure !== null ? $this->__closure : Closure::fromCallable($this->name);
    }
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        $all = $this->__closure !== null
            ? __reflect_closure_attributes($this->__closure, $hostName)
            : __reflect_func_attributes($this->name, $hostName);
        return ReflectionAttribute::__filter($all, $name, $flags, 'ReflectionFunctionAbstract');
    }
    // The PHP `Reflection::export` string for a function (ext/reflection golden output).
    public function __toString() {
        $src = ($this->__info['file'] ?? false) !== false ? '<user>' : ('<internal' . ($this->__closure === null ? ReflectionExtension::__tag('f', $this->name) : '') . '>');
        $kind = $this->__closure !== null ? 'Closure' : 'Function';
        $doc = $this->getDocComment();
        $s = ($doc === false ? '' : $doc . "\n") . "$kind [ $src function {$this->name} ] {\n";
        if (($this->__info['file'] ?? false) !== false) {
            $s .= "  @@ " . $this->__info['file'] . " " . ($this->__info['startLine'] ?? 0) . " - " . ($this->__info['endLine'] ?? 0) . "\n";
        }
        $params = $this->getParameters();
        if (count($params) > 0 || $this->hasReturnType()) {
            $s .= "\n  - Parameters [" . count($params) . "] {\n";
            foreach ($params as $p) { $s .= "    " . $p . "\n"; }
            $s .= "  }\n";
            if ($this->hasReturnType()) { $s .= "  - Return [ " . $this->getReturnType() . " ]\n"; }
        }
        return $s . "}\n";
    }
}
class ReflectionMethod extends ReflectionFunctionAbstract {
    const IS_STATIC = 16;
    const IS_PUBLIC = 1;
    const IS_PROTECTED = 2;
    const IS_PRIVATE = 4;
    const IS_ABSTRACT = 64;
    const IS_FINAL = 32;
    public $name;
    public $class;
    public $__cls; // (S-195 lot 90) the class asked for: the scope of calls; `class` is the declaring one, like Zend
    public $__info;
    public $__hook = null;
    public function getName() { return $this->name; }
    // A declared method is never a closure (ReflectionFunctionAbstract).
    public function isClosure() { return false; }
    public function getModifiers() {
        $bits = 0;
        if ($this->isPublic()) { $bits |= 1; }
        if ($this->isProtected()) { $bits |= 2; }
        if ($this->isPrivate()) { $bits |= 4; }
        if ($this->isStatic()) { $bits |= 16; }
        if ($this->isFinal()) { $bits |= 32; }
        if ($this->isAbstract()) { $bits |= 64; }
        return $bits;
    }
    public function getParameters() {
        $out = [];
        foreach ($this->__info['params'] as $p) { $out[] = ReflectionParameter::__fromInfo($p); }
        return $out;
    }
    public function getNumberOfParameters() { return count($this->__info['params']); }
    public function getNumberOfRequiredParameters() {
        $n = 0;
        foreach ($this->__info['params'] as $p) { if (!$p['optional']) { $n++; } }
        return $n;
    }
    public function isVariadic() {
        foreach ($this->__info['params'] as $p) { if ($p['variadic']) { return true; } }
        return false;
    }
    public function getDocComment() { return $this->__info['doc'] ?? false; }
    public function getReturnType() { return ReflectionNamedType::__fromInfo($this->__info['returnType']); }
    public function hasReturnType() { return $this->__info['returnType'] !== false; }
    // The hierarchy annotation Zend appends inside `<user...>` (see
    // ext/reflection _function_string): `inherits X` when the body lives in an
    // ancestor, `overwrites X` when this class redeclares a parent method, and
    // `prototype X` for the topmost interface/abstract origin. Order matches Zend:
    // inherits|overwrites, then prototype, then ctor.
    private function __hierAnnot() {
        $scope = $this->__cls;
        $declaring = $this->__info['declaringClass'];
        $out = '';
        if (strcasecmp($declaring, $scope) !== 0) {
            $out .= ", inherits $declaring";
        } else {
            $parent = get_parent_class($scope);
            if ($parent !== false && method_exists($parent, $this->name)) {
                $pm = new ReflectionMethod($parent, $this->name);
                $ps = $pm->getDeclaringClass()->getName();
                if (strcasecmp($ps, $scope) !== 0 && !$pm->isPrivate()) {
                    $out .= ", overwrites $ps";
                }
            }
        }
        $proto = $this->__protoScope();
        // (the methods the engine gives an enum come from its two interfaces)
        if ($proto === null && $this->__info['file'] === false && enum_exists($declaring, false)) { $proto = ['cases' => 'UnitEnum', 'from' => 'BackedEnum', 'tryfrom' => 'BackedEnum'][strtolower($this->name)] ?? null; }
        if ($proto !== null && strcasecmp($proto, $scope) !== 0) { $out .= ", prototype $proto"; }
        if ($this->isConstructor()) { $out .= ', ctor'; }
        return $out;
    }
    // Zend's `fptr->common.prototype->common.scope`: the topmost class or
    // interface that declares this method (independent of which subclass reflects
    // it, so computed from the declaring class). Interfaces are the ultimate
    // origin; among ancestor classes the furthest one wins. Returns null when the
    // method has no inherited counterpart (its prototype pointer is NULL in Zend).
    private function __protoScope() {
        $name = $this->name;
        $declaring = $this->__info['declaringClass'];
        // A root interface method that declares this name wins as the prototype.
        foreach (class_implements($declaring) as $iface) {
            if (method_exists($iface, $name)) {
                $rm = new ReflectionMethod($iface, $name);
                $root = $rm->getDeclaringClass()->getName();
                // topmost interface: one whose own super-interfaces do not declare it
                $topmost = true;
                foreach (class_implements($root) as $sup) {
                    if (strcasecmp($sup, $root) !== 0 && method_exists($sup, $name)) { $topmost = false; break; }
                }
                if ($topmost) { return $root; }
            }
        }
        // Otherwise the furthest ancestor class that declares it.
        $best = null;
        for ($p = get_parent_class($declaring); $p !== false; $p = get_parent_class($p)) {
            if (method_exists($p, $name)) {
                $rm = new ReflectionMethod($p, $name);
                if ($rm->isPrivate()) { break; }
                $best = $rm->getDeclaringClass()->getName();
            }
        }
        return $best;
    }
    // The PHP `Reflection::export` string for a method (ext/reflection golden output).
    public function __toString() {
        $src = $this->isUserDefined() ? ('<user' . $this->__hierAnnot() . '>') : ('<internal' . ($this->__closureInvoke() ? '' : ReflectionExtension::__tag('C', $this->__info['declaringClass'])) . $this->__hierAnnot() . '>');
        $mods = '';
        if ($this->isAbstract()) { $mods .= 'abstract '; }
        if ($this->isFinal()) { $mods .= 'final '; }
        if ($this->isStatic()) { $mods .= 'static '; }
        $vis = $this->isPublic() ? 'public' : ($this->isProtected() ? 'protected' : 'private');
        $doc = $this->__hook === null ? $this->getDocComment() : false; // (lot 54) the docblock opens the export, as written
        $s = ($doc === false ? '' : $doc . "\n") . "Method [ $src {$mods}{$vis} method {$this->name} ] {\n";
        // An internal (prelude) method has no source location, so PHP omits the `@@`.
        if ($this->isUserDefined()) {
            $s .= "  @@ " . $this->getFileName() . " " . $this->getStartLine() . " - " . $this->getEndLine() . "\n";
        }
        $known = isset($this->__info['tentativeType']); // (lot 98) a method of PHP's own table always shows the block
        if ($known || !$this->isAbstract()) {
            $params = $this->getParameters();
            // The parameters/return block appears only when there is something in it.
            if ($known || count($params) > 0 || $this->hasReturnType()) {
                $s .= "\n  - Parameters [" . count($params) . "] {\n";
                foreach ($params as $p) { $s .= "    " . $p . "\n"; }
                $s .= "  }\n";
                if ($this->hasTentativeReturnType()) { $s .= "  - Tentative return [ " . $this->getTentativeReturnType() . " ]\n"; }
                if ($this->hasReturnType()) { $s .= "  - Return [ " . $this->getReturnType() . " ]\n"; }
            }
        }
        return $s . "}\n";
    }
    // (lot 96) A method the engine describes by itself: no lookup, no constructor.
    public static function __made($class, $name, $info, $hook) {
        __FiberExit::$made = [$name, $info, $hook, $class, $class];
        return new ReflectionMethod($class);
    }
    public function __construct(object|string $objectOrMethod, ?string $method = null) {
        if (__FiberExit::$made !== null) { [$this->name, $this->__info, $this->__hook, $this->__cls, $this->class] = __FiberExit::$made; __FiberExit::$made = null; return; }
        $objectOrClass = $objectOrMethod;
        if ($method === null) {
            if (func_num_args() === 1) {
                __deprecated_from_caller('Calling ReflectionMethod::__construct() with 1 argument is deprecated, use ReflectionMethod::createFromMethodName() instead');
            }
            if (!is_object($objectOrClass) && strpos($objectOrClass, '::') === false) { throw new ReflectionException('ReflectionMethod::__construct(): Argument #1 ($objectOrMethod) must be a valid method name'); }
            if (is_object($objectOrClass)) { throw new ValueError('ReflectionMethod::__construct(): Argument #2 ($method) cannot be null when argument #1 ($objectOrMethod) is an object'); }
        }
        // A class-name string autoloads (Zend does; the info lookup below is
        // autoload-blind and would report "does not exist" for a not-yet-loaded
        // class).
        if (is_string($objectOrClass)) { class_exists(strpos($objectOrClass, '::') !== false ? explode('::', $objectOrClass, 2)[0] : $objectOrClass); }
        if ($method === null && is_string($objectOrClass) && strpos($objectOrClass, '::') !== false) {
            $parts = explode('::', $objectOrClass, 2);
            $objectOrClass = $parts[0]; $method = $parts[1];
        }
        $this->__cls = is_object($objectOrClass) ? get_class($objectOrClass) : $objectOrClass;
        if (is_string($objectOrClass) && !class_exists($objectOrClass, false) && !interface_exists($objectOrClass, false) && !trait_exists($objectOrClass, false)) { throw new ReflectionException('Class "' . $objectOrClass . '" does not exist'); }
        $this->name = $method;
        $this->__info = is_string($method) && ($method[0] ?? '') === '$' ? false : __reflect_method_info($this->__cls, $method);
        if ($this->__info === false) {
            $this->__info = self::__engineInfo($objectOrClass, $this->__cls, $method);
            if ($this->__info === false) {
                throw new ReflectionException(sprintf('Method %s::%s() does not exist', $this->__cls, $method));
            }
            $this->name = $this->__info['name'];
            $this->__cls = $this->__info['declaringClass'];
        } elseif (is_string($this->__info['name'] ?? null)) { $this->name = $this->__info['name']; } // (the name as declared, whatever the case asked)
        $this->class = is_string($this->__info['declaringClass'] ?? null) ? $this->__info['declaringClass'] : $this->__cls;
    }
    // Methods the engine supplies and no class body declares: `cases`/`from`/`tryFrom` of an enum, and
    // the `__invoke` of a closure OBJECT (the class name alone has none). A descriptor shaped like the
    // host's, or false.
    public static function __engineInfo($target, $class, $method, $bare = false) {
        if (!is_string($method) || !is_string($class)) { return false; }
        $lc = strtolower($method);
        if ($lc === '__invoke' && ($target instanceof Closure || $bare)) { // (lot 81) internal: no file, no default values
            $i = $bare ? ['params' => [], 'returnType' => false, 'isGenerator' => false, 'byRef' => false] : __reflect_closure_info($target);
            if ($i === false) { return false; }
            foreach ($i['params'] as $k => $p) {
                $p['hasDefault'] = false; $p['default'] = null; $p['defaultConstant'] = false; $p['raw'] = null;
                $p['defaultError'] = $p['optional'] && !$p['variadic']; // (true: shown as `<default>`)
                $p['declClass'] = 'Closure'; $p['declFunc'] = $target;
                $i['params'][$k] = $p;
            }
            return ['name' => '__invoke', 'static' => false, 'final' => false, 'visibility' => 'public', 'abstract' => false, 'declaringClass' => 'Closure',
                'file' => false, 'startLine' => false, 'endLine' => false, 'doc' => false] + $i;
        }
        if (!enum_exists($class, false)) { return false; }
        $names = ['cases' => 'cases', 'from' => 'from', 'tryfrom' => 'tryFrom'];
        if (!isset($names[$lc]) || ($lc !== 'cases' && !is_subclass_of($class, 'BackedEnum'))) { return false; }
        $real = __reflect_class_real_name($class);
        $params = [];
        if ($lc !== 'cases') {
            $params[] = ['name' => 'value', 'position' => 0, 'optional' => false, 'variadic' => false, 'byref' => false,
                'type' => ['kind' => 'union', 'nullable' => false, 'types' => [
                    ['name' => 'string', 'builtin' => true, 'nullable' => false], ['name' => 'int', 'builtin' => true, 'nullable' => false]]],
                'hasDefault' => false, 'default' => null, 'defaultError' => false, 'defaultConstant' => false, 'promoted' => false,
                'declClass' => $real, 'declFunc' => $names[$lc]];
        }
        $ret = $lc === 'cases'
            ? ['name' => 'array', 'builtin' => true, 'nullable' => false]
            : ['name' => 'static', 'builtin' => false, 'nullable' => $lc === 'tryfrom'];
        return ['name' => $names[$lc], 'returnType' => $ret, 'params' => $params, 'doc' => false, 'isGenerator' => false,
            'byRef' => false, 'file' => false, 'startLine' => false, 'endLine' => false, 'static' => true, 'final' => false,
            'visibility' => 'public', 'abstract' => false, 'declaringClass' => $real];
    }
    public function isConstructor() { return strcasecmp($this->name, '__construct') === 0; }
    // Named constructor (8.3): build from a "Class::method" string.
    public static function createFromMethodName(string $method): static {
        $parts = explode('::', $method, 2);
        if (count($parts) !== 2) {
            throw new ReflectionException('ReflectionMethod::createFromMethodName(): Argument #1 ($method) must be a valid method name');
        }
        return new static($parts[0], $parts[1]);
    }
    public function hasPrototype() { return $this->__protoScope() !== null; }
    public function getPrototype() {
        $proto = $this->__protoScope();
        if ($proto === null) {
            throw new ReflectionException(sprintf('Method %s::%s does not have a prototype', $this->__cls, $this->name));
        }
        return new ReflectionMethod($proto, $this->name);
    }
    public function returnsReference() { return $this->__info['byRef'] ?? false; }
    // A method is deprecated when it carries the #[\Deprecated] attribute (8.4);
    // not inherited (an override without the attribute is not deprecated).
    public function isDeprecated() { return count($this->getAttributes('Deprecated')) > 0; }
    public function getStaticVariables() { return __reflect_static_vars($this->__cls, $this->name); }
    public function isGenerator() { return $this->__info['isGenerator'] ?? false; }
    public function hasTentativeReturnType() { return ($this->__info['tentativeType'] ?? false) !== false; } // (lot 98)
    public function getTentativeReturnType() { return ReflectionNamedType::__fromInfo($this->__info['tentativeType'] ?? false); }
    public function isUserDefined() { return ($this->__info['file'] ?? false) !== false; }
    public function isInternal() { return ($this->__info['file'] ?? false) === false; }
    public function isDestructor() { return strcasecmp($this->name, '__destruct') === 0; }
    public function getDeclaringClass() { static $enums = []; $c = $this->__info['declaringClass']; return ($enums[$c] ??= enum_exists($c, false)) ? new ReflectionEnum($c) : new ReflectionClass($c); } // (Zend's class factory: a ReflectionEnum for an enum)
    public function getExtensionName() { return $this->isUserDefined() || $this->__closureInvoke() ? false : (ReflectionExtension::__named(__reflect_ext('C', $this->__info['declaringClass'])) ?? false); } // (lot 98)
    public function getExtension() { $e = $this->getExtensionName(); return $e === false ? null : new ReflectionExtension($e); }
    private function __closureInvoke() { return $this->name === '__invoke' && $this->__info['declaringClass'] === 'Closure'; } // (made by the engine, for no extension)
    public function getFileName() { return $this->__info['file']; }
    public function getStartLine() { return $this->__info['startLine']; }
    public function getEndLine() { return $this->__info['endLine']; }
    public function isStatic() { return $this->__info['static']; }
    public function isFinal() { return $this->__info['final']; }
    public function isAbstract() { return $this->__info['abstract']; }
    public function isPublic() { return $this->__info['visibility'] === 'public'; }
    public function isProtected() { return $this->__info['visibility'] === 'protected'; }
    public function isPrivate() { return $this->__info['visibility'] === 'private'; }
    #[\Deprecated(message: "as it has no effect since PHP 8.1", since: "8.5")]
    public function setAccessible(bool $accessible) {}
    public function invoke($object = null, ...$args) { // (untyped: Zend refuses an abstract method before it reads the arguments)
        if ($this->__info['abstract'] ?? false) { throw new ReflectionException('Trying to invoke abstract method ' . $this->__cls . '::' . $this->name . '()'); }
        if (func_num_args() === 0) { throw new ArgumentCountError('ReflectionMethod::invoke() expects at least 1 argument, 0 given'); }
        if ($object !== null && !is_object($object)) { throw new TypeError('ReflectionMethod::invoke(): Argument #1 ($object) must be of type ?object, ' . (is_bool($object) ? ($object ? 'true' : 'false') : get_debug_type($object)) . ' given'); }
        if ($this->__cls === 'Closure' && $this->name === '__invoke') { return ReflectionMethod::__ciCall($object, $args); }
        $this->__receiver($object);
        if ($this->__hook !== null) { return __reflect_hook_invoke($object, $this->__cls, $this->__hook[0], $this->__hook[1], $args[0] ?? null); }
        return __reflect_invoke($object, $this->__cls, $this->name, $args);
    }
    // (lot 81) Closure::__invoke is the closure GIVEN, whichever one the method was reflected from.
    public static function __ciCall($object, $args) {
        if (!($object instanceof Closure)) { throw new ReflectionException('Given object is not an instance of the class this method was declared in'); }
        return $args === null ? $object : call_user_func_array($object, $args);
    }
    public function invokeArgs($object, $args) { // (untyped, as invoke(); the count is still the engine's)
        if ($this->__info['abstract'] ?? false) { throw new ReflectionException('Trying to invoke abstract method ' . $this->__cls . '::' . $this->name . '()'); }
        if ($object !== null && !is_object($object)) { throw new TypeError('ReflectionMethod::invokeArgs(): Argument #1 ($object) must be of type ?object, ' . (is_bool($object) ? ($object ? 'true' : 'false') : get_debug_type($object)) . ' given'); }
        if (!is_array($args)) { throw new TypeError('ReflectionMethod::invokeArgs(): Argument #2 ($args) must be of type array, ' . (is_bool($args) ? ($args ? 'true' : 'false') : get_debug_type($args)) . ' given'); }
        if ($this->__cls === 'Closure' && $this->name === '__invoke') { return ReflectionMethod::__ciCall($object, $args); }
        $this->__receiver($object);
        if ($this->__hook !== null) { return __reflect_hook_invoke($object, $this->__cls, $this->__hook[0], $this->__hook[1], $args[0] ?? null); }
        return __reflect_invoke($object, $this->__cls, $this->name, $args);
    }
    // The method a property hook is (`ReflectionProperty::getHook()`), named `$prop::get` / `$prop::set`; null when
    // the property has no such hook. A get hook returns the property's type, a set hook void.
    public static function __fromHook($class, $prop, $kind) {
        $info = __reflect_hook_info($class, $prop, $kind);
        if ($info === false) { return null; }
        $ptype = __reflect_prop_type($info['declaringClass'], $prop);
        $info['returnType'] = $kind === 'set' ? ['name' => 'void', 'builtin' => true, 'nullable' => false] : $ptype;
        // The implicit `$value` of a set hook has the property's type (an explicit parameter always states its own).
        if ($kind === 'set' && isset($info['params'][0]) && $info['params'][0]['type'] === false) { $info['params'][0]['type'] = $ptype; }
        return ReflectionMethod::__made($info['declaringClass'], '$' . $prop . '::' . $kind, $info, [$prop, $kind]);
    }
    // The object an instance method is invoked on must be one of the declaring class (never so for a trait's).
    private function __receiver($object) {
        if ($this->__info['abstract'] ?? false) { throw new ReflectionException('Trying to invoke abstract method ' . $this->__cls . '::' . $this->name . '()'); }
        $refusal = __reflect_receiver($object, $this->__cls, $this->name);
        if ($refusal !== true) { throw new ReflectionException($refusal); }
    }
    // A Closure bound to the method: a static method ignores $object, an instance
    // method binds it (8.0+ allows null for a static method).
    public function getClosure($object = null) {
        if ($object !== null && !is_object($object)) { throw new TypeError('ReflectionMethod::getClosure(): Argument #1 ($object) must be of type ?object, ' . get_debug_type($object) . ' given'); }
        // Made from the declaring class's scope, on its own method: reflection bypasses visibility and overrides.
        if ($object === null && !$this->isStatic()) { throw new ValueError('ReflectionMethod::getClosure(): Argument #1 ($object) cannot be null for non-static methods'); }
        if ($this->__cls === 'Closure' && $this->name === '__invoke') { return ReflectionMethod::__ciCall($object, null); }
        $c = __reflect_method_closure($object, $this->__cls, $this->name);
        if ($c === false) { throw new ReflectionException('Given object is not an instance of the class this method was declared in'); }
        return $c;
    }
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        return ReflectionAttribute::__filter(__reflect_method_attributes($this->__cls, $this->name, $hostName), $name, $flags, 'ReflectionFunctionAbstract');
    }
}
class ReflectionProperty implements Reflector {
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function getDocComment() { return $this->__info['doc'] ?? false; }
    // `private(set)` on a wider property makes it final (8.4).
    public function isFinal() { return ($this->__info['final'] ?? false) || (($this->__info['setVis'] ?? '') === 'private' && $this->__info['visibility'] !== 'private'); }
    public function isAbstract() { return $this->__info['abstract'] ?? false; }
    // Asymmetric visibility and hooks (8.4), from `__reflect_prop_details` (ORM's
    // RuntimeReflectionService probes these on each mapped field).
    public function isProtectedSet() { return ($this->__info['setVis'] ?? '') === 'protected'; }
    public function isPrivateSet() { return ($this->__info['setVis'] ?? '') === 'private'; }
    public function isVirtual() { return $this->__info['virtual'] ?? false; }
    public function hasHooks() { return ($this->__info['hooks'] ?? []) !== []; }
    public function getHooks() { $out = []; foreach (['get', 'set'] as $k) { $h = $this->getHook($k); if ($h !== null) { $out[$k] = $h; } } return $out; }
    public function hasHook($type) { return in_array($type instanceof PropertyHookType ? $type->value : $type, $this->__info['hooks'] ?? [], true); }
    public function getHook($type) { return ReflectionMethod::__fromHook($this->class, $this->name, $type instanceof PropertyHookType ? $type->value : $type); }
    public function isDynamic() { return $this->__info['dynamic'] ?? false; }
    // A declared property is a "default" property; a dynamic one is not.
    public function isDefault() { return !$this->isDynamic(); }
    // Constructor-promoted iff the declaring class's constructor has a promoted
    // parameter of the same name (derived from ReflectionParameter::isPromoted).
    public function isPromoted() {
        $ctor = (new ReflectionClass($this->class))->getConstructor();
        if ($ctor === null) { return false; }
        foreach ($ctor->getParameters() as $p) {
            if (strcasecmp($p->getName(), $this->name) === 0 && $p->isPromoted()) { return true; }
        }
        return false;
    }
    // The property's storage key in the object's property table: public keeps its
    // name, protected is `\0*\0name`, private is `\0DeclaringClass\0name` (matches
    // a `(array)` cast of the instance).
    public function getMangledName() {
        if ($this->isPublic()) { return $this->name; }
        if ($this->isProtected()) { return "\0*\0" . $this->name; }
        return "\0" . $this->__info['declaringClass'] . "\0" . $this->name;
    }
    // Without asymmetric visibility modelled, the settable type equals the type.
    public function getSettableType() { return $this->getType(); }
    #[\Deprecated(message: "as it has no effect since PHP 8.1", since: "8.5")]
    public function setAccessible(bool $accessible) {}
    public function isLazy($object = null) {
        return $object !== null && __lazy_prop_is_lazy($object, $this->class, $this->name);
    }
    const IS_STATIC = 16;
    const IS_READONLY = 128;
    const IS_PUBLIC = 1;
    const IS_PROTECTED = 2;
    const IS_PRIVATE = 4;
    const IS_ABSTRACT = 64;
    const IS_PROTECTED_SET = 2048; const IS_PRIVATE_SET = 4096;
    const IS_VIRTUAL = 512; const IS_FINAL = 32;
    public $name;
    public $class;
    public $__info;
    // The `name` of every enum case and the `value` of a backed one: readonly properties the engine
    // declares on the enum itself. A descriptor shaped like the host's, or false.
    public static function __enumInfo($cls, $property) {
        if (!is_string($cls) || !is_string($property) || !enum_exists($cls, false)) { return false; }
        if ($property !== 'name' && !($property === 'value' && is_subclass_of($cls, 'BackedEnum'))) { return false; }
        $t = $property === 'name' ? 'string' : __reflect_enum_backing($cls)['name'];
        return ['visibility' => 'public', 'static' => false, 'readonly' => true, 'final' => false, 'hasDefault' => false,
            'default' => null, 'declaringClass' => __reflect_class_real_name($cls), 'setVis' => 'protected',
            'enumType' => ['name' => $t, 'builtin' => true, 'nullable' => false]];
    }
    public function __construct(object|string $class, $property) {
        $cls = is_object($class) ? get_class($class) : $class;
        if (!is_object($class) && !class_exists($class) && !interface_exists($class, false) && !trait_exists($class, false)) { throw new ReflectionException('Class "' . $class . '" does not exist'); }
        $enum = self::__enumInfo($cls, $property);
        if ($enum !== false) {
            $this->name = $property; $this->class = $enum['declaringClass']; $this->__info = $enum;
            return;
        }
        // A dynamic property is reflectable when the INSTANCE is given.
        if (!property_exists($cls, $property)
            && !(is_object($class) && property_exists($class, $property))) {
            throw new ReflectionException(sprintf('Property %s::$%s does not exist', $cls, $property));
        }
        // The declaring class is the most-derived class that declares the property
        // itself (a child redeclaration shadows the parent's); mirrors
        // ReflectionProperty::$class. The host resolves it from the per-class
        // declared-property lists, which `property_exists` (inherited too) can't.
        $this->name = $property;
        $decl = __reflect_prop_declaring_class($cls, $property);
        $this->class = $decl === false ? $cls : $decl;
        $this->__info = __reflect_prop_details($this->class, $this->name);
        // An ancestor's PRIVATE property is invisible to the subclass's
        // reflection surface (Zend: getProperty throws; realize_skipped).
        if (is_array($this->__info) && isset($this->__info['visibility'])
            && $this->__info['visibility'] === 'private'
            && strcasecmp($this->class, $cls) !== 0) {
            throw new ReflectionException(sprintf('Property %s::$%s does not exist', $cls, $property));
        }
        if (!is_array($this->__info) || !property_exists($cls, $property)) {
            // A dynamic property: public, untyped, no default.
            $this->__info = ['visibility' => 'public', 'static' => false, 'readonly' => false,
                'hasDefault' => false, 'default' => null, 'declaringClass' => $this->class,
                'dynamic' => true];
        }
    }
    public function getName() { return $this->name; }
    public function getValue(?object $object = null) {
        if (isset($this->__info['enumType'])) { return $object->{$this->name}; }
        if (__reflect_prop_is_static($this->class, $this->name)) {
            return __reflect_static_prop_get($this->class, $this->name);
        }
        if ($object === null) { throw new TypeError('ReflectionProperty::getValue(): Argument #1 ($object) must be provided for instance properties'); }
        $c = $this->class; if (!($object instanceof $c)) { throw new ReflectionException('Given object is not an instance of the class this property was declared in'); }
        // (lot 54) a hooked property is read through its `get` hook; only getRawValue() reaches the backing value
        if (is_object($object) && $this->hasHook('get')) { return __reflect_hook_invoke($object, $this->isPrivate() ? $this->class : get_class($object), $this->name, 'get'); }
        return __reflect_prop_get($this->class, $this->name, $object);
    }
    public function setValue($object, $value = null) {
        if (__reflect_prop_is_static($this->class, $this->name)) {
            // Static form: setValue($value) and setValue(null, $value) both write
            // the class-level slot (Composer pokes InstalledVersions::$selfDir).
            if (func_num_args() === 1) {
                __deprecated_from_caller('Calling ReflectionProperty::setValue() with a single argument is deprecated');
                $value = $object;
            } elseif ($object !== null && !is_object($object)) {
                __deprecated_from_caller('Calling ReflectionProperty::setValue() with a 1st argument which is not null or an object is deprecated');
            }
            __reflect_static_prop_set($this->class, $this->name, $value);
            return;
        }
        if (func_num_args() < 2) {
            throw new ArgumentCountError('ReflectionProperty::setValue() expects exactly 2 arguments, 1 given');
        }
        if (!is_object($object)) { throw new TypeError('ReflectionProperty::setValue(): Argument #1 ($objectOrValue) must be of type object, ' . (is_bool($object) ? ($object ? 'true' : 'false') : get_debug_type($object)) . ' given'); }
        if (isset($this->__info['enumType'])) { throw new Error('Cannot modify readonly property ' . $this->class . '::$' . $this->name); }
        // (lot 54) written through the `set` hook; a virtual property that has none is read-only
        if (is_object($object) && $this->hasHooks()) {
            if ($this->hasHook('set')) { __reflect_hook_invoke($object, $this->isPrivate() ? $this->class : get_class($object), $this->name, 'set', $value); return; }
            if ($this->isVirtual()) { throw new Error('Property ' . $this->class . '::$' . $this->name . ' is read-only'); }
        }
        __reflect_prop_set($this->class, $this->name, $object, $value);
    }
    // PHP 8.4 raw accessors: the backing value, past the hooks; a virtual property has none.
    public function getRawValue($object) {
        if ($this->isVirtual() && $this->hasHook('get')) { throw new Error('Must not read from virtual property ' . get_class($object) . '::$' . $this->name); }
        if (__reflect_prop_is_static($this->class, $this->name)) { return __reflect_static_prop_get($this->class, $this->name); }
        $c = $this->class; if (!($object instanceof $c)) { throw new ReflectionException('Given object is not an instance of the class this property was declared in'); }
        return __reflect_prop_get($this->class, $this->name, $object);
    }
    public function setRawValue($object, $value) {
        if ($this->isVirtual()) { throw new Error('Must not write to virtual property ' . $this->class . '::$' . $this->name); }
        __reflect_prop_set($this->class, $this->name, $object, $value);
    }
    public function getAttributes($name = null, $flags = 0) {
        $hostName = ($flags & ReflectionAttribute::IS_INSTANCEOF) ? null : $name;
        return ReflectionAttribute::__filter(__reflect_prop_attributes($this->class, $this->name, $hostName), $name, $flags, 'ReflectionProperty');
    }
    public function isStatic() { return __reflect_prop_is_static($this->class, $this->name); }
    public function hasType() { return isset($this->__info['enumType']) || __reflect_prop_type($this->class, $this->name) !== false; }
    public function getType() { return ReflectionNamedType::__fromInfo($this->__info['enumType'] ?? __reflect_prop_type($this->class, $this->name)); }
    public function isPublic() { return $this->__info['visibility'] === 'public'; }
    public function isProtected() { return $this->__info['visibility'] === 'protected'; }
    public function isPrivate() { return $this->__info['visibility'] === 'private'; }
    public function isReadOnly() { return $this->__info['readonly']; }
    public function getModifiers() {
        $m = 0;
        if ($this->__info['visibility'] === 'public') { $m |= self::IS_PUBLIC; }
        elseif ($this->__info['visibility'] === 'protected') { $m |= self::IS_PROTECTED; }
        else { $m |= self::IS_PRIVATE; }
        if ($this->__info['static']) { $m |= self::IS_STATIC; }
        if ($this->__info['readonly']) { $m |= self::IS_READONLY; }
        // PHP 8.4 asymmetric visibility (a `public readonly` property is implicitly protected(set)).
        $sv = $this->__info['setVis'] ?? '';
        if ($sv === 'protected') { $m |= self::IS_PROTECTED_SET; } elseif ($sv === 'private') { $m |= self::IS_PRIVATE_SET; }
        if ($this->__info['virtual'] ?? false) { $m |= 512; }
        if ($this->isFinal()) { $m |= 32; }
        if ($this->__info['abstract'] ?? false) { $m |= 64; }
        return $m;
    }
    public function getDeclaringClass() { static $enums = []; $c = $this->__info['declaringClass']; return ($enums[$c] ??= enum_exists($c, false)) ? new ReflectionEnum($c) : new ReflectionClass($c); } // (Zend's class factory: a ReflectionEnum for an enum)
    public function hasDefaultValue() { return $this->__info['hasDefault']; }
    // A default as the engine prints it (format_default_value): a string raw between quotes, `[1, 'k' => 2]`, `E::Case`.
    // (lot 80) smart_str_append_escaped: control bytes, the backslash and bytes past 126 are escaped, a quote is not.
    public static function __esc($s) {
        if (!preg_match('/[^\x20-\x5b\x5d-\x7e]/', $s)) { return $s; }
        $o = ''; $n = strlen($s);
        for ($i = 0; $i < $n; $i++) {
            $c = $s[$i]; $b = ord($c);
            if ($b >= 32 && $b <= 126 && $b !== 92) { $o .= $c; continue; }
            $o .= match ($b) { 10 => '\n', 13 => '\r', 9 => '\t', 12 => '\f', 11 => '\v', 92 => '\\\\', 27 => '\e', default => sprintf('\x%02X', $b) };
        }
        return $o;
    }
    public static function __val($v) {
        if (is_string($v)) { return "'" . self::__esc($v) . "'"; }
        if (is_array($v)) {
            $p = []; $list = array_is_list($v);
            foreach ($v as $k => $x) { $p[] = ($list ? '' : (is_string($k) ? "'" . self::__esc($k) . "'" : $k) . ' => ') . self::__val($x); }
            return '[' . implode(', ', $p) . ']';
        }
        if ($v instanceof UnitEnum) { return get_class($v) . '::' . $v->name; }
        if (is_object($v)) { return 'object(' . get_class($v) . ')'; }
        return $v === null ? 'NULL' : var_export($v, true);
    }
    public function getDefaultValue() {
        if (!$this->__info['hasDefault']) {
            __deprecated_from_caller('ReflectionProperty::getDefaultValue() for a property without a default value is deprecated, use ReflectionProperty::hasDefaultValue() to check if the default value exists');
            return null;
        }
        return ($this->__info['dynamic'] ?? false) || isset($this->__info['enumType']) ? $this->__info['default'] : __reflect_prop_default($this->class, $this->name, $this->__info['default']);
    }
    // `Property [ VIS [static ][readonly ]TYPE $name[ = DEFAULT] ]` (export format).
    // Asymmetric set-visibility (`protected(set)`) is not modelled, so a readonly
    // property renders without it.
    public function __toString() {
        $mods = ($this->isAbstract() ? 'abstract ' : '') . ($this->isFinal() ? 'final ' : '') . ($this->isPublic() ? 'public' : ($this->isProtected() ? 'protected' : 'private'));
        if ($this->isProtectedSet()) { $mods .= ' protected(set)'; } elseif ($this->isPrivateSet()) { $mods .= ' private(set)'; }
        if ($this->isStatic()) { $mods .= ' static'; }
        if ($this->isReadOnly()) { $mods .= ' readonly'; }
        if ($this->isVirtual()) { $mods .= ' virtual'; }
        $type = '';
        if ($this->hasType()) {
            $t = $this->getType();
            if ($t instanceof ReflectionNamedType) {
                $tn = $t->getName();
                if ($t->allowsNull() && $tn !== 'null' && $tn !== 'mixed') { $tn = '?' . $tn; }
            } else {
                $tn = (string) $t;
            }
            $type = $tn . ' ';
        }
        $s = 'Property [ ' . (($this->__info['dynamic'] ?? false) ? '<dynamic> ' : '') . "$mods {$type}\$" . $this->name;
        if ($this->hasDefaultValue()) { $s .= ' = ' . self::__val($this->getDefaultValue()); }
        // The hooks, in Zend's order (get, set): `{ get; set; }`, each with its own `final`.
        $hooks = '';
        foreach ($this->__info['hooks'] ?? [] as $h) { $hooks .= (($this->__info[$h === 'get' ? 'finalGet' : 'finalSet'] ?? false) ? 'final ' : '') . $h . '; '; }
        if ($hooks !== '') { $s .= ' { ' . $hooks . '}'; }
        return $s . " ]\n";
    }
    public function isInitialized(?object $object = null) {
        if (!$this->__info['static'] && !isset($this->__info['enumType'])) {
            if ($object === null) { throw new TypeError('ReflectionProperty::isInitialized(): Argument #1 ($object) must be provided for instance properties'); }
            $c = $this->class; if (!($object instanceof $c)) { throw new ReflectionException('Given object is not an instance of the class this property was declared in'); }
        } else { $object = null; }
        return $this->isVirtual() || __reflect_prop_initialized($this->class, $this->name, $object); } // (a static: `$object` is null)
    public function skipLazyInitialization($object) {
        $msg = __lazy_skip_init($object, $this->class, $this->name);
        if ($msg !== null) { throw new ReflectionException($msg); }
    }
    public function setRawValueWithoutLazyInitialization($object, $value) {
        $msg = __lazy_set_raw($object, $this->class, $this->name, $value);
        if ($msg !== null) { throw new ReflectionException($msg); }
    }
}
class ReflectionExtension implements Reflector {
    public $name;
    public function __clone() { throw new Error('Trying to clone an uncloneable object of class ' . static::class); }
    public function __construct(string $name) {
        if (!extension_loaded($name)) {
            throw new ReflectionException(sprintf('Extension "%s" does not exist', $name));
        }
        // Canonical casing as get_loaded_extensions reports it, mirroring
        // ReflectionExtension::getName().
        foreach (get_loaded_extensions() as $ext) {
            if (strcasecmp($ext, $name) === 0) { $name = $ext; break; }
        }
        $this->name = $name;
    }
    public function getName() { return $this->name; }
    public function getVersion() { return phpversion($this->name); }
    // phpr's registered extensions are all statically built in, never runtime-loaded.
    public function isPersistent() { return true; }
    public function isTemporary() { return false; }
    public function getDependencies() { return __reflect_ext('d', $this->name); }
    public function getFunctions() {
        $r = [];
        foreach (get_extension_funcs($this->name) ?: [] as $f) { $r[$f] = new ReflectionFunction($f); }
        return $r;
    }
    // The classes PHP 8.5.7 gives the extension, kept where they exist here.
    public function getClassNames() {
        $r = [];
        foreach (__reflect_ext('c', $this->name) as $c) {
            if (class_exists($c, false) || interface_exists($c, false) || trait_exists($c, false) || enum_exists($c, false)) { $r[] = $c; }
        }
        return $r;
    }
    public function getClasses() {
        $r = [];
        foreach ($this->getClassNames() as $c) { $r[$c] = enum_exists($c, false) ? new ReflectionEnum($c) : new ReflectionClass($c); }
        return $r;
    }
    public function getINIEntries() {
        $r = [];
        foreach (__reflect_ext('i', $this->name) as $n) { $v = ini_get($n); if ($v !== false) { $r[$n] = $v; } }
        return $r;
    }
    // (lot 98) ":SPL", as the exports write it after "internal"; nothing for what no extension owns.
    public static function __tag($kind, $name) { $e = __reflect_ext($kind, $name); return $e === false ? '' : ':' . (self::__named($e) ?? $e); }
    // The name of an extension as get_loaded_extensions() spells it; null when it is not loaded here.
    public static function __named($e) {
        if ($e === false) { return null; }
        foreach (get_loaded_extensions() as $x) { if (strcasecmp($x, $e) === 0) { return $x; } }
        return null;
    }
    // info() prints the phpinfo() block for the extension. phpr models these
    // extensions with Rust crates, not the C internals whose text this reports,
    // so it emits nothing (the OpenSSL-text-rendering class of rabbit hole);
    // callers parse it defensively (e.g. Composer regexes for an optional
    // sub-library version and simply skips it when absent).
    public function info() {}
    public function __toString() { return ''; }
    // Constants per extension. pcntl's table is what real consumers read
    // (monolog's SignalHandler maps signo -> "SIG*" name through it); values
    // are the macOS oracle's. Other extensions read as empty for now.
    public function getConstants() {
        if (strcasecmp($this->name, 'pcntl') === 0) {
            return [
                'WNOHANG' => 1, 'WUNTRACED' => 2, 'WCONTINUED' => 16, 'WEXITED' => 4,
                'WSTOPPED' => 8, 'WNOWAIT' => 32, 'P_ALL' => 0, 'P_PID' => 1, 'P_PGID' => 2,
                'SIG_IGN' => 1, 'SIG_DFL' => 0, 'SIG_ERR' => -1, 'SIGHUP' => 1, 'SIGINT' => 2,
                'SIGQUIT' => 3, 'SIGILL' => 4, 'SIGTRAP' => 5, 'SIGABRT' => 6, 'SIGIOT' => 6,
                'SIGBUS' => 10, 'SIGFPE' => 8, 'SIGKILL' => 9, 'SIGUSR1' => 30, 'SIGSEGV' => 11,
                'SIGUSR2' => 31, 'SIGPIPE' => 13, 'SIGALRM' => 14, 'SIGTERM' => 15,
                'SIGCHLD' => 20, 'SIGCONT' => 19, 'SIGSTOP' => 17, 'SIGTSTP' => 18,
                'SIGTTIN' => 21, 'SIGTTOU' => 22, 'SIGURG' => 16, 'SIGXCPU' => 24,
                'SIGXFSZ' => 25, 'SIGVTALRM' => 26, 'SIGPROF' => 27, 'SIGWINCH' => 28,
                'SIGIO' => 23, 'SIGINFO' => 29, 'SIGSYS' => 12, 'SIGBABY' => 12,
                'PRIO_PGRP' => 1, 'PRIO_USER' => 2, 'PRIO_PROCESS' => 0,
                'PRIO_DARWIN_BG' => 4096, 'PRIO_DARWIN_THREAD' => 3, 'SIG_BLOCK' => 1,
                'SIG_UNBLOCK' => 2, 'SIG_SETMASK' => 3, 'PCNTL_EINTR' => 4,
                'PCNTL_ECHILD' => 10, 'PCNTL_EINVAL' => 22, 'PCNTL_EAGAIN' => 35,
                'PCNTL_ESRCH' => 3, 'PCNTL_EACCES' => 13, 'PCNTL_EPERM' => 1,
                'PCNTL_ENOMEM' => 12, 'PCNTL_E2BIG' => 7, 'PCNTL_EFAULT' => 14,
                'PCNTL_EIO' => 5, 'PCNTL_EISDIR' => 21, 'PCNTL_ELOOP' => 62,
                'PCNTL_EMFILE' => 24, 'PCNTL_ENAMETOOLONG' => 63, 'PCNTL_ENFILE' => 23,
                'PCNTL_ENOENT' => 2, 'PCNTL_ENOEXEC' => 8, 'PCNTL_ENOTDIR' => 20,
                'PCNTL_ETXTBSY' => 26, 'PCNTL_ENOSPC' => 28, 'PCNTL_EUSERS' => 68,
            ];
        }
        return [];
    }
}
