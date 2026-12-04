# Revisione PRIMA del pin s193, quinto giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 21 sonde `z01…z21` in `/private/tmp/claude-501/rev195g/` (393 casi), cancello contro s192 (×2, identico), s191, s190.

## Verdetto: NON PASSA — 20 morsi contro s192 (18 casi), tre radici

**1. Stash stantio** (`min/m1_stash.php`; `z05`, 8 casi). File debole; `S` definita in un file stretto:
```php
class S{public float|string $fs="5"; function __toString():string{try{$this->fs++;}catch(\TypeError $e){} throw new \RuntimeException("boom");}}
$w->s=new S;   // W::$s è string
```
- oracle / s192 / s191 / s190: `RuntimeException: boom`, `$s`="w"
- candidato: nessun errore, **`float(6)` in `string $s`** (idem `?string`, `string|int`, hook `set`).
`stringify_for_string_hint(..)?` esce senza rinfrescare lo stash.

**2. Privata omonima** (`min/m2_shadow.php`; `z13` #1 #2 #4 #6 #8 #13, `z10` #10), modo stretto:
```php
class P{private string $x="p"; function setP($v){$this->x=$v;}}
class K extends P{private float|string $x="k";}
(new K)->setP(5);
```
- oracle: TypeError «Cannot assign int to property P::$x of type string» · pin: TypeError (messaggio su `K::$x`)
- candidato: nessun errore, **`float(5)` in `P::$x` string** (con `private int` nel padre: `float` in `int`, oracle `int(5)`). Tipo cercato per nome, non per scope.

**3. `prepare_serialize`: memo su indirizzo di cella morta** (`min/m3_serialize.php`; `z20` #1 #3 #6 #7 #8, `z15` #5):
```php
class T{function __construct(public $v){} function __serialize():array{$x=$this->v; return ['x'=>&$x];}}
// 200 oggetti T("v$i") in un array, serialize
```
- oracle e pin: 0 `R:` · candidato: 156 `R:` falsi (161 sotto il cancello), **dati persi**; dipende dall'allocatore.

Conto: 171 differenze candidato/s192 giudicate a mano: 124 raggiungono l'oracle, **20 passi indietro**, 27 né l'uno né l'altro.

## Divergenze che NON sono passi indietro contro s192

- **Base annidata** (`min/m4_nested.php`): `$o->o->af=6` su `self|float|null` resta TypeError come s192 (oracle `float(6)`, s191/s190 `int(6)`): regola (b) morde contro s191/s190 (`z21` #1 #6 #8 #14, `z12` #13) — difetto di p.1 non curato, residuo non dichiarato.
- Slot-riferimento con solo detentore: TypeError come s192 (`z09`, 18 casi).
- `unserialize` di `R:1` non lega (`z16` #8); formato SPL; `clone()` con argomenti; ritorno `self|float` e default restano int (`z18`).
- Meglio di s192: cicli per riferimento (s192: stack overflow).

## Azioni

1. Stash: il float viaggi nell'errore di `coerce_prop_hint`, non nello stato della VM.
2. Riprendere lo stash solo se la dichiarazione risolta è quella dello slot scritto (tipo per scope).
3. Memo di `prepare_serialize`: tenere viva la cella sorgente (`Rc` nel memo). Poi `z01…z21` in `sonde/`, denti dai minimi, sesto giro.
