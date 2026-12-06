# Revisione pre-pin S-195, ventiseiesimo giro

Generato con assistenza AI (Claude Fable 5.2)

ESITO: NON PASSA

14 sonde in `/private/tmp/claude-501/rev195ab/` (808 righe sorgente, 974 di uscita) più 1 minimo in `min/`. Nessun panico, timeout, rc anomalo; controllo di fuga `phpr:` = 0.
Cancello vs s192, cartella: `sonde-gate: 14 probes, 974 lines · equal to oracle: previous 243, candidate 624 · bites 0`. `min/`: `sonde-gate: 1 probes, 5 lines · equal to oracle: previous 5, candidate 1 · bites 4` (uguale contro s191).
Fuori cartella: 100 file dei cinque fuzz (semi 91000–95019), 0 morsi veri (2 K1 dichiarati; 1 caso riga-al-chiamante dichiarato, s192 sbagliava il messaggio).
0 morsi su: (c1) 51 valori di `$iteratorClass` × posizionale/stretto/nome/spread, sottoclassi, alias, autoload, Stringable interni; buchi e generatori corti × 36 vie; `from`/`tryFrom`; utenti che estendono interni; marche; allargamento stretto; `#[\Deprecated]`; serialize.

## Morsi (1 radice, 4 righe, «was right»)

1. **`ArrayObject::__construct` tocca `$iteratorClass` prima di convalidare `$array` e `$flags`** — `min/m1_ao_tostring_before_flags.php:1-4`.
   - `try{new ArrayObject([],'x',$s);}catch(Throwable){} return $s->n;` (`$s` conta le chiamate a `__toString`): oracle `ok 0`; s192 `ok 0`; candidato `ok 1`. Uguale con `$array` = `'str'` o `5`.
   - `new ArrayObject([],[],'LazyX')` con autoloader che stampa: oracle e s192 nessun caricamento; candidato `[load LazyX]`.
   Radice: `lower/prelude/spl.php`, `ArrayObject::__construct` (c1): `(string)$iteratorClass` e `is_a(…, true)` girano sempre; Zend analizza i parametri in ordine (array|object, int, classe) e si ferma al primo TypeError, senza `__toString` né autoload. s192 non leggeva il terzo argomento. Morso stretto: visibile solo con l'errore inghiottito e un effetto collaterale.

## Azioni

1. Nel costruttore del prelude convalidare prima `$array` (array|object) e `$flags` (int, regole deboli/strette) con i TypeError di Zend, poi `$iteratorClass`.
2. In alternativa minima: saltare conversione e `is_a` quando i primi due non passerebbero.
3. Dente dal minimo; matrice ordine-degli-errori × effetti collaterali (`__toString`, autoload) per ogni controllo aggiunto al prelude.

## Residui (non passi indietro)

- `$iteratorClass` non Stringable: oracle `Error: Object of class X could not be converted to string`, candidato TypeError «X given»; array: manca «Array to string conversion» e dice «array given»; null: «null given» invece di stringa vuota; risorsa, NAN, nome con NUL: testo diverso (s192 accettava tutto).
- Autoloader che lancia: oracle propaga l'eccezione, candidato TypeError.
- `$flags`/`$array` di tipo sbagliato mai rifiutati; manca il Deprecated «Using an object as a backing array» (uguali su s192).
- `#[\Deprecated]` su `__toString` non notificato; `ARRAY_AS_PROPS`/`STD_PROP_LIST`, `LimitIterator`, `P::cases(...['x'=>1])` non rifiutato, `ReflectionMethod(Z,'from')`: uguali su s192.
