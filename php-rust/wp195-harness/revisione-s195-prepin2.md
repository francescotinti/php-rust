# Revisione PRIMA del pin s193, secondo giro (lente: semantica) — Generato con assistenza AI (Claude Fable 5.2)

Metodo: 16 sonde `v01…v16` in `/private/tmp/claude-501/rev195d/` (230 casi, 832 righe oracle), cancello contro s192, s191, s190. Minimo: `min/m1.php`.

## Verdetto: NON PASSA — 50 morsi contro ciascuno dei tre pin, tutti in modo stretto

Comune: `declare(strict_types=1); class A{public int $i=1; public int|float $if=1; public mixed $m=1; public float|string $fs="s";} function fs(float|string &$x){} function fl(float &$x){}`

**Radice 1 — la cura rigioca la COMPATIBILITÀ, Zend rifiuta OGNI conversione** quando il riferimento ha una proprietà tipizzata qualsiasi come sorgente (anche `int|float`, anche `mixed`).
- `$o=new A; fs($o->if);` (idem `$o->m`, statiche, closure, metodi, `&__get`, generatori)
  - oracle / s192 / s191 / s190: `TypeError … must be of type string|float, int given`, proprietà `int(1)`
  - candidato: nessun errore, proprietà `float(1)`
- Legatura (il cancello non la vede, messaggio del pin già diverso): `$q->fs=&$o->if;` → oracle TypeError «Reference with value of type int held by property A::$if…», s192 TypeError «Cannot assign int…», candidato ok con `1.0` in entrambe. `$r=&$o->if; $q->fs=&$r; $r=5;` → oracle e s192 TypeError, candidato ok e **`int(5)` dentro `float|string`**.

**Radice 2 — detentore stantio, TypeError falso su `float` semplice** (la condizione nuova scatta anche fuori dalle unioni):
- `$o=new A;$q=new A;$x=1; $o->i=&$x; $o->i=&$q->i; fl($x);` (idem `?float`, e `$o->i=&$o->ni`)
  - oracle / s192 / s191 / s190: ok, `$x` = `float(1)`
  - candidato: `TypeError: fl(): Argument #1 ($x) must be of type float, int given`

Conto: 121 differenze candidato/s192 giudicate a mano, 40 passi indietro (35 visti dal cancello, 5 no); 67 raggiungono l'oracle.

## Divergenze che NON sono passi indietro (a catalogo)

- **Legatura a proprietà `float` in modo debole**: `$o->f=&$q->i` → oracle TypeError; s192 metteva `1.0` nella `int`, il candidato lascia `int 1` nella `float` (`v06` #16, #17, #22–#24, #31). In modo stretto ora TypeError, messaggio diverso.
- **Statica tipizzata**: `A::$sfs=PHP_INT_MIN` resta int in `float|string` (`v11` #24; residuo dichiarato).
- Modo debole: nessun morso, permissivo come s192.
- Nessun crash né blocco; interi grandi, variadici, readonly, builtin: invariati.

## Azioni

1. Fermare la promozione. Nel legatore e in `bind_typed_ref`: se la cella ha ALMENO UNA proprietà tipizzata viva e il valore coerciato cambia tipo, rifiutare (Zend: nessuna conversione sui riferimenti tipizzati).
2. Togliere il detentore dal registro quando la proprietà viene rilegata o `unset`; limitare la condizione nuova al solo ramo allargato (non `float` semplice).
3. Portare `v01…v16` in `sonde/` e rigiocare il cancello sui tre pin: atteso zero morsi.
