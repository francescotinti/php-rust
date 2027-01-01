---
paths:
  - "php-rust/crates/**"
  - "php-rust/sonde/**"
  - "php-rust/wp*-harness/**"
description: Metodo dei lotti di cure di phpr (script, corpus ext, matrici, gambe ORM/WordPress, ritaglio dei commit); si carica toccando crate, sonde o harness
---

# Lotti di cure di phpr (S-195)

Generato con assistenza AI (Claude Fable 5.2).

## Metodo e script

- Lotti (decisione 17/12): più correzioni SCOLLEGATE per pin, cancelli veloci nel lotto (`lot-fast.sh`), pesanti una volta
  (`lot-heavy.sh`); alla chiusura UN commit per correzione ritagliato a posteriori (solo la punta è compilata e provata: dirlo
  nel messaggio). Costo fisso ~2 h a lotto ⇒ lotti grandi, ordinati per classe di rischio (testo → errore nuovo → forma compilata).
- File sorgente NUOVO in un lotto: `git add` PRIMA di `lot-heavy.sh` (il pin si costruisce dall'albero tracciato; alla
  chiusura lo script di commit deve stampare `TREE-EQUALS-PIN`).
- Script di lotto derivati per sostituzione (`lot<N>-*.sh`, `gates19x.sh`): mai un numero nudo (`68→69` ha corrotto il
  percorso dello scratchpad, `192→193` romperebbe `s192`); solo token interi (`lot71`, `G194`, `gates194`) e `diff` di verifica.
- `sdq.sh` (cancello sonde di prova) va ripuntato al pin precedente a OGNI lotto, prima della prima corsa.
- Prima di un lotto: per ogni test coperto, `diff` dell'uscita INTERA oracle↔pin (sezione `--FILE--` in un file, solo stdout,
  `diff -a`): il runner registra solo la prima divergenza e una seconda radice nascosta toglie il test dalla resa.
- Una cura che aggiunge un RIFIUTO (clone, serializzazione) può smascherare un difetto vecchio in un test saltato: lo skip→fail
  si spiega riproducendo la forma minima su oracle e pin precedente prima di dichiararlo.
- Cura che fa COMPILARE ciò che non compilava: può scoprire radici vecchie e distinte (morsi «lost error», skip→fail).
  Non si impilano nel pin: il pin torna alla sola cura (stesso hash del primo pin = prova che l'albero è quello), le
  radici scoperte vanno in fila in ordine di dipendenza, una per pin (S-195: 104 → 105 → 106 → 107).
- Costo di un lotto da attribuire a una cura: varianti dev con UNA cura tolta ciascuna, copiate in `/private/tmp`, in una
  sola corsa `s194-orm-istruzioni.py d1=… d2=… d3=…` (~4 min); poi albero ripristinato e `cmp` del dev con la variante piena.
- Ritaglio a molti commit: `git diff -U0 HEAD` → un gruppo per hunk, versioni intermedie = HEAD + hunk dei gruppi già usciti
  (HEAD ricostruito si verifica con `git hash-object` contro `git ls-tree -r HEAD`); una riga con due cure si spoglia a mano.
  Le versioni intermedie stanno nello scratchpad ed entrano con `git hash-object -w <v>` +
  `git update-index --cacheinfo 100644,<blob>,<percorso>` per commit (l'albero di lavoro non si tocca, `TREE-EQUALS-PIN` resta la prova).
- Costo in istruzioni: mai pin contro binario di sviluppo (il dev senza LTO vale da solo ~+6 % su ORM). Una radice si pesa
  con due dev (con e senza) o pin contro pin, nella stessa corsa.
- Cura ritirabile dietro un interruttore (`const FATALS` del lotto 98): primo commit con l'interruttore spento, secondo commit
  la sola riga che lo accende; lo stato spento si compila e si prova sulle matrici PRIMA dei pesanti, non dopo il push.
- Cancello sonde: allinea le uscite all'oracle (difflib), non per numero di riga. Un export di Reflection che si allunga può
  mordere su una lista del prelude in ordine diverso da PHP (lotto 98: metodi di `ArrayIterator`): si riordinano le dichiarazioni.
- Codice scritto da sotto-agenti (in prova dal lotto 98, lo decide l'utente lotto per lotto): una scheda per radice in
  `s195-attrezzi/lotto<N>/` (`PREAMBOLO.md` fisso + `brief-<radice>.md` + matrici con l'atteso dell'oracle), un agente alla volta;
  dopo ogni consegna build, tutte le matrici e cancello sonde di prova. Un agente che «finisce» può notificare più volte, e un
  avviso di sicurezza sul suo lavoro si chiude guardando `git status`, stash, HEAD e i file fuori dal repo.

## Corpus e classificazione

- Delta di corpus: prima il `.done` e la riga `total:` (5305 Zend, 787 `ext/spl`); un'uscita assente o vuota dà una
  lista «curati» enorme e falsa.
- Corpus `ext/reflection/tests` (`total: 493`): stesso runner e stessa disciplina di `ext/spl`; non lascia residui.
- Corpus `ext/spl` e `ext/reflection` sul DEV stanno nella catena veloce, PRIMA di `lot-heavy.sh`: un regresso visto dopo
  il pin costa pin e cancelli pesanti rifatti da capo (S-195 lotto 90).
- Runner sui corpus `ext/*` con cartella di lavoro sul disco INTERNO: dal volume esterno `SplFileInfo_getInode_basic` e
  `getPerms_basic` falliscono anche sull'oracle.
- Corpus `ext/spl/tests`: i test falliti lasciano residui nell'albero dell'oracle (`test_link`, `*.tmp`, `._*`) e la corsa
  dopo esce con «error reading»: dopo ogni corsa togliere i file non `.phpt` nuovi (`find … -mmin -120 -not -name '*.phpt'`).
- Nomi dei falliti da `corpus-*.out`: righe `--- …/Zend/tests/<nome>.phpt ---` (regex `^--- .*Zend/tests/(\S+?\.phpt) ---$`,
  come `cmpf.py`); un filtro sulle righe che finiscono in `.phpt` dà insieme vuoto senza errore.
- Mai leggere il corpus file per file da uno script (999 `.phpt` dal volume esterno = 17 minuti): un solo
  `grep -l -r … --include=*.phpt` sulla cartella dei test.
- Famiglie dei falliti: l'uscita del runner sul corpus ha già la prima divergenza di ogni test e il censimento degli
  skip ⇒ si raggruppa senza rilanciare nulla (`wp195-harness/s195-famiglie-fallimenti.md`, per sintomo).
- Censimento dei saltati: `phpt-runner --list-skips --isolate <Zend/tests>` (righe `percorso\tcategoria\tmotivo`); `compile-error` = Fatal
  di compilazione atteso e non modellato ⇒ raggruppare per riga `Fatal error:` dell'`--EXPECT--` (`s195-attrezzi/scratch/skipfam.py`).
- Dopo ogni radice di compilazione: `ce-run.sh <tsv>` (runner dev sui soli saltati `compile-error`, percorsi INTERI nel tsv,
  esiti pass/skip/FAIL, atteso 0 FAIL) dice in un minuto resa e regressi, prima dei cancelli veloci.
- Sotto-agenti di classificazione (sola lettura, esiti in `s195-attrezzi/classi/`): blocchi da ~40 test ordinati per percorso,
  obbligo di citare 1–3 righe del punto di sorgente o scrivere «site not found». La citazione si verifica a macchina (cercarla
  nel file); le righe indicate sono spostate di +1.

## Matrici contro l'oracle

- Zend piega le espressioni costanti LETTERALI alla compilazione: i loro avvisi escono prima di ogni gestore. Una prova
  o un test che deve vedere un avviso di run-time usa operandi in variabile (`$n = NAN; $z . $n`), mai letterali.
- Oracle e Fatal: l'oracle stampa il Fatal su stdout E su stderr ⇒ le matrici confrontano il solo stdout
  (`2>/dev/null`) più l'rc. Con `php -r` Zend NON chiama il gestore di `set_exception_handler`: quelle forme si
  sondano da file, mai con `-r`.
- Difetto trovato da una matrice: provarlo anche sul pin promosso per distinguere regressione da difetto vecchio
  (cambia il messaggio del commit e la priorità, non la cura).
- Matrici: `${"x"}` con nome costante è per Zend una variabile COMPILATA (sta fra le CV): per provare i nomi a run-time usare
  `$n = "x"; $$n`. In cima, `get_defined_vars()` dell'oracle elenca anche `_GET`…`_SERVER`.
- Regola nuova di compilazione: la matrice ha forme NEGATIVE (ciò che deve continuare a compilare: classe con genitore, classe
  anonima, fuori da una classe, senza tipo) e forme su PIÙ RIGHE (la riga del Fatal è quella del nome dell'hook, della
  proprietà o della dichiarazione, non quella della classe).
- Regola nuova che RIFIUTA codice (Fatal di firma): oltre alle forme scritte a mano, una spazzata generata dall'oracle (una
  classe per ogni classe interna, ogni metodo ridichiarato con la firma esatta) deve restare accettata; l'insieme dei rossi
  si fissa PRIMA della cura e non deve crescere.

## Gambe ORM e WordPress

- Gamba ORM in ogni cura (i cancelli sonde+corpus non vedono i regressi su ORM): `ormleg.sh <binario> <tag>` (phpunit intero su
  untar fresco, ~1 min) e `comm -13 ormleg-s192.names ormleg-<tag>.names` deve restare vuoto; `gates1NN.sh` lo fa in coda.
  Attrezzi in `/Volumes/Extreme Pro/Claude/s195-attrezzi/scratch/`.
- WordPress intero è cancello di OGNI lotto (dev prima dei pesanti, pin alla chiusura): `cd wp194-harness && perl …/daemonize.pl <log>
  python3 s194-wp-istruzioni.py <etichetta>=<binario senza spazi>` (~15 min, rc in `out/wp-istruzioni.rc`, riga sana «Tests: 30472, …
  Failures: 2»); poi `git checkout -- wp194-harness/s194-wp-istruzioni.out`.
- Conto WordPress a gamba singola: fra due corse lo stesso binario oscilla anche di ~1 % (S-195 lotto 79: +1,22 % sul pin, +0,05 %
  nella stessa corsa). Un delta che sorprende si rifà con `s194-wp-istruzioni.py A=<pin prima> B=<pin dopo>` in UNA corsa.
