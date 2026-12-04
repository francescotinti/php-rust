# Revisione PRIMA del pin s193 (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 21 sonde `u01…u21` in `/private/tmp/claude-501/rev195c/` (635 righe oracle), cancello `scripts/sonde-gate.py` del binario di sviluppo contro s192, s191, s190.

## Verdetto: NON PASSA — un passo indietro esiste

Cancello: **5 morsi** contro ciascuno dei tre pin. Tutti in `u18_strict_refs.php` (casi #5 #6 #7 #8 #23), una sola radice: l'allargamento int→float ora scatta anche quando l'argomento per riferimento è legato a una **proprietà tipizzata** che il float non può ospitare.

```php
declare(strict_types=1);
class A{ public int $i=1; public A|float|null $af=null; }
function br(float|string &$x){}
$o=new A; br($o->i); var_dump($o->i);
```
- oracle: `TypeError: br(): Argument #1 ($x) must be of type string|float, int given`, `$o->i` resta `int(1)`
- s192 / s191 / s190: identici all'oracle
- candidato: nessun errore, `$o->i` = `float(1)` dentro una proprietà `int` (idem `?int`, `int|string`, e via `$r=&$o->i; br($r)`).

Secondo passo indietro, che il cancello non vede perché il messaggio del pin era già diverso: `$r=&$o->i; $p->af=&$r; $r=5;` → oracle TypeError «Reference with value of type int held by property A::$i… is not compatible with property A::$af», s192 TypeError «Cannot assign int to property A::$af», candidato `ok`, con `int(5)` dentro `A|float|null` (#3, #4).

## Divergenze nuove che NON sono passi indietro (uguali su s192)

- **Valore sbagliato in silenzio, modo debole**: `int|float` con stringa numerica frazionaria: `"5.5"`→5, `".5"`→0, `"1e3"`→1000 (oracle 5.5, 0.5, 1000.0) più Deprecated falso; parametri, ritorno, proprietà, `array_map` (`u20_weak_numstr`, `u08`, `u15`).
- La cura non copre: default di parametro (`float|string $x=1` → 1, oracle 1.0; `u05`), ritorno `self|float`, `parent|float`, `self` in trait (accetta anche `"x"`; `u13`), `__get` su proprietà tipizzata (`u14`).
- `float|false`, `float|true`, `int|false`: nessun controllo (`u01`, `u11`).
- Modo stretto ignorato dai builtin: `strlen(5)`, `round("5")` (`u12`).
- «called in» col file sbagliato fra file inclusi (`u10`); incremento oltre `PHP_INT_MAX` su `int|string` (`u09`); riferimenti a proprietà in modo debole già permissivi (`u19`).

Nessun blocco né crash. Uguali all'oracle: `PHP_INT_MAX`, variadici, callback dei builtin, generatori, hook, readonly, promosse.

## Azioni

1. Fermare la promozione: nel ramo nuovo non allargare quando il valore arriva per riferimento da una proprietà tipizzata; dente da `u18` #5–#8, #23, #3.
2. Portare `u01…u21` in `sonde/` e rigiocare il cancello sui tre pin: atteso zero morsi.
3. Mettere a catalogo per nome `int|float` con stringa frazionaria in modo debole.
