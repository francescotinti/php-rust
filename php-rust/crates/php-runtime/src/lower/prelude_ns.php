<?php
namespace Pdo;
class Sqlite extends \PDO {
    public const DETERMINISTIC = 2048;
    public const OPEN_READONLY = 1;
    public const OPEN_READWRITE = 2;
    public const OPEN_CREATE = 4;
    public const ATTR_OPEN_FLAGS = 1000;
    public const ATTR_READONLY_STATEMENT = 1001;
    public const ATTR_EXTENDED_RESULT_CODES = 1002;
    public const ATTR_BUSY_STATEMENT = 1003;
    public const ATTR_EXPLAIN_STATEMENT = 1004;
    public const ATTR_TRANSACTION_MODE = 1005;
    public const TRANSACTION_MODE_DEFERRED = 0;
    public const TRANSACTION_MODE_IMMEDIATE = 1;
    public const TRANSACTION_MODE_EXCLUSIVE = 2;
    public const EXPLAIN_MODE_PREPARED = 0;
    public const EXPLAIN_MODE_EXPLAIN = 1;
    public const EXPLAIN_MODE_EXPLAIN_QUERY_PLAN = 2;
    public const OK = 0;
    public const DENY = 1;
    public const IGNORE = 2;
    // PHP 8.4 driver method: a PHP callable as a sqlite scalar function
    // (the WordPress sqlite-database-integration plugin registers ~45 MySQL
    // compatibility functions through this). Delegates to the parent's BC
    // sqliteCreateFunction, which holds the private connection handle.
    public function createFunction(string $function_name, callable $callback, int $num_args = -1, int $flags = 0): bool {
        return $this->__sqliteUdf($function_name, $callback, $num_args, $flags);
    }
}

namespace Dom;

// ext/dom "new DOM" API subset (PHP 8.4+): the surface symfony/dom-crawler's
// HTML5 parse path consumes. Handles carry (docId, nodeId) into the same
// arena as the legacy DOM* classes; HTML parsing is host-side
// (__dom_load_html, an HTML5-lite tree builder). The companion constant
// `Dom\HTML_NO_DEFAULT_NS` is seeded host-side (vm/mod.rs) — prelude
// top-level statements never execute.

class Node {
    public $__d = -1;
    public $__n = -1;
    public static function __wrapNew($d, $n) {
        if ($d < 0 || $n < 0) { return null; }
        $i = \__dom_info($d, $n);
        switch ($i[0]) {
            case 1: $c = 'Dom\\Element'; break;
            case 3: $c = 'Dom\\Text'; break;
            case 4: $c = 'Dom\\CDATASection'; break;
            case 7: $c = 'Dom\\ProcessingInstruction'; break;
            case 8: $c = 'Dom\\Comment'; break;
            case 9: $c = 'Dom\\HTMLDocument'; break;
            case 10: $c = 'Dom\\DocumentType'; break;
            default: $c = 'Dom\\Node';
        }
        $r = new \ReflectionClass($c);
        $o = $r->newInstanceWithoutConstructor();
        $o->__d = $d;
        $o->__n = $n;
        return $o;
    }
    public function __get($name) {
        switch ($name) {
            case 'nodeType': return \__dom_info($this->__d, $this->__n)[0];
            case 'nodeName': return \__dom_info($this->__d, $this->__n)[1];
            case 'nodeValue':
                $i = \__dom_info($this->__d, $this->__n);
                if ($i[0] === 1 || $i[0] === 11) { return \__dom_text($this->__d, $this->__n); }
                return $i[2];
            case 'textContent': return \__dom_text($this->__d, $this->__n);
            case 'parentNode': return Node::__wrapNew($this->__d, \__dom_nav($this->__d, $this->__n, 0));
            case 'firstChild': return Node::__wrapNew($this->__d, \__dom_nav($this->__d, $this->__n, 1));
            case 'lastChild': return Node::__wrapNew($this->__d, \__dom_nav($this->__d, $this->__n, 2));
            case 'nextSibling': return Node::__wrapNew($this->__d, \__dom_nav($this->__d, $this->__n, 3));
            case 'previousSibling': return Node::__wrapNew($this->__d, \__dom_nav($this->__d, $this->__n, 4));
            case 'ownerDocument':
                $i = \__dom_info($this->__d, $this->__n);
                return $i[0] === 9 ? null : Node::__wrapNew($this->__d, 0);
            case 'childNodes':
                $items = array();
                foreach (\__dom_children($this->__d, $this->__n) as $c) {
                    $items[] = Node::__wrapNew($this->__d, $c);
                }
                return NodeList::__make($items);
            // Subclass magic props share this one __get (data/tagName/… read
            // as null on node kinds that lack them, a documented shortcut).
            case 'data': return \__dom_info($this->__d, $this->__n)[2];
            case 'target': return \__dom_info($this->__d, $this->__n)[1];
            case 'tagName': return \__dom_info($this->__d, $this->__n)[1];
            case 'attributes':
                if (\__dom_info($this->__d, $this->__n)[0] !== 1) { return null; }
                $items = array();
                foreach (\__dom_attr($this->__d, $this->__n, 4, '', '') as $an) {
                    $items[$an] = Attr::__wrapAttr($this->__d, $this->__n, $an);
                }
                return NamedNodeMap::__make($items);
            case 'documentElement': return Node::__wrapNew($this->__d, \__dom_doc_element($this->__d));
            case 'inputEncoding':
                $m = \__dom_doc_meta($this->__d);
                return isset($m[2]) ? $m[2] : 'UTF-8';
        }
        return null;
    }
    public function hasChildNodes() { return \__dom_nav($this->__d, $this->__n, 1) >= 0; }
}

class CharacterData extends Node {}
class Text extends CharacterData {}
class CDATASection extends Text {}
class Comment extends CharacterData {}
class ProcessingInstruction extends CharacterData {}
class DocumentType extends Node {}
class Element extends Node {
    public function getAttribute($qualifiedName) {
        $v = \__dom_attr($this->__d, $this->__n, 0, (string)$qualifiedName, '');
        return $v === false ? null : $v;
    }
    public function hasAttribute($qualifiedName) {
        return \__dom_attr($this->__d, $this->__n, 2, (string)$qualifiedName, '');
    }
    public function getElementsByTagName($qualifiedName) {
        $items = array();
        foreach (\__dom_by_tag($this->__d, $this->__n, (string)$qualifiedName) as $n) {
            $items[] = Node::__wrapNew($this->__d, $n);
        }
        return NodeList::__make($items);
    }
}
class Attr extends Node {
    public $__e = -1; // owner element node id
    public $__a = '';
    public static function __wrapAttr($d, $e, $name) {
        $a = new Attr();
        $a->__d = $d;
        $a->__e = $e;
        $a->__a = (string)$name;
        return $a;
    }
    public function __get($name) {
        switch ($name) {
            case 'name': case 'nodeName': case 'localName': return $this->__a;
            case 'value': case 'nodeValue': case 'textContent':
                $v = \__dom_attr($this->__d, $this->__e, 0, $this->__a, '');
                return $v === false ? '' : $v;
            case 'nodeType': return 2;
            case 'specified': return true;
            case 'ownerElement': return Node::__wrapNew($this->__d, $this->__e);
        }
        return null;
    }
}
class Document extends Node {}
class HTMLDocument extends Document {
    public static function createFromString(string $source, int $options = 0, ?string $overrideEncoding = null): HTMLDocument {
        $d = \__dom_load_html($source, $overrideEncoding);
        $r = new \ReflectionClass('Dom\\HTMLDocument');
        $o = $r->newInstanceWithoutConstructor();
        $o->__d = $d;
        $o->__n = 0;
        return $o;
    }
}
class NodeList implements \IteratorAggregate, \Countable {
    public $length = 0;
    public $__items = array();
    public static function __make($items) {
        $l = new NodeList();
        $l->__items = $items;
        $l->length = count($items);
        return $l;
    }
    public function item($index) { return isset($this->__items[$index]) ? $this->__items[$index] : null; }
    public function count(): int { return $this->length; }
    public function getIterator(): \Iterator { return new \ArrayIterator($this->__items); }
}
class NamedNodeMap implements \IteratorAggregate, \Countable {
    public $length = 0;
    public $__items = array(); // name => Attr
    public static function __make($items) {
        $m = new NamedNodeMap();
        $m->__items = $items;
        $m->length = count($items);
        return $m;
    }
    public function getNamedItem($name) { return isset($this->__items[$name]) ? $this->__items[$name] : null; }
    public function item($index) {
        $i = 0;
        foreach ($this->__items as $v) { if ($i === (int)$index) { return $v; } $i++; }
        return null;
    }
    public function count(): int { return $this->length; }
    public function getIterator(): \Iterator { return new \ArrayIterator($this->__items); }
}
// ext/random, Secure engine only (Laravel's Arr::random/shuffle, Symfony
// ByteString, nette Random). The output is CSPRNG data, so any uniform
// algorithm is observably PHP's. Seeded engines (Mt19937, PcgOneseq128XslRr64,
// Xoshiro256StarStar) need PHP's exact sequences: correct-or-absent, not
// declared; a user-defined Engine is rejected rather than mis-driven.
namespace Random;
class RandomError extends \Error {}
class BrokenRandomEngineError extends RandomError {}
class RandomException extends \Exception {}
interface Engine { public function generate(): string; }
interface CryptoSafeEngine extends Engine {}
namespace Random\Engine;
final class Secure implements \Random\CryptoSafeEngine {
    public function generate(): string { return \random_bytes(8); }
}
namespace Random;
final class Randomizer {
    public $engine;
    public function __construct(?Engine $engine = null) {
        if ($engine !== null && !($engine instanceof Engine\Secure)) {
            throw new \Error('Random\Randomizer: only the Random\Engine\Secure engine is supported by phpr');
        }
        $this->engine = $engine ?? new Engine\Secure();
    }
    public function nextInt(): int { return \random_int(0, \PHP_INT_MAX); }
    public function nextFloat(): float { return \random_int(0, (1 << 53) - 1) / (float) (1 << 53); }
    public function getInt(int $min, int $max): int {
        if ($max < $min) {
            throw new \ValueError('Random\Randomizer::getInt(): Argument #2 ($max) must be greater than or equal to argument #1 ($min)');
        }
        return \random_int($min, $max);
    }
    public function getBytes(int $length): string {
        if ($length < 1) {
            throw new \ValueError('Random\Randomizer::getBytes(): Argument #1 ($length) must be greater than 0');
        }
        return \random_bytes($length);
    }
    public function shuffleArray(array $array): array {
        $a = \array_values($array);
        for ($i = \count($a) - 1; $i > 0; $i--) {
            $j = \random_int(0, $i);
            $t = $a[$i]; $a[$i] = $a[$j]; $a[$j] = $t;
        }
        return $a;
    }
    public function shuffleBytes(string $bytes): string {
        for ($i = \strlen($bytes) - 1; $i > 0; $i--) {
            $j = \random_int(0, $i);
            $t = $bytes[$i]; $bytes[$i] = $bytes[$j]; $bytes[$j] = $t;
        }
        return $bytes;
    }
    public function pickArrayKeys(array $array, int $num): array {
        if ($array === []) {
            throw new \ValueError('Random\Randomizer::pickArrayKeys(): Argument #1 ($array) must not be empty');
        }
        $keys = \array_keys($array);
        $n = \count($keys);
        if ($num < 1 || $num > $n) {
            throw new \ValueError('Random\Randomizer::pickArrayKeys(): Argument #2 ($num) must be between 1 and the number of elements in argument #1 ($array)');
        }
        // Choose $num distinct positions, then report them in array order (as PHP does).
        $pos = \range(0, $n - 1);
        for ($i = 0; $i < $num; $i++) {
            $j = \random_int($i, $n - 1);
            $t = $pos[$i]; $pos[$i] = $pos[$j]; $pos[$j] = $t;
        }
        $chosen = \array_slice($pos, 0, $num);
        \sort($chosen);
        $out = [];
        foreach ($chosen as $p) { $out[] = $keys[$p]; }
        return $out;
    }
    public function getBytesFromString(string $string, int $length): string {
        if ($string === '') {
            throw new \ValueError('Random\Randomizer::getBytesFromString(): Argument #1 ($string) must not be empty');
        }
        if ($length < 1) {
            throw new \ValueError('Random\Randomizer::getBytesFromString(): Argument #2 ($length) must be greater than 0');
        }
        $max = \strlen($string) - 1;
        $out = '';
        for ($i = 0; $i < $length; $i++) { $out .= $string[\random_int(0, $max)]; }
        return $out;
    }
}
