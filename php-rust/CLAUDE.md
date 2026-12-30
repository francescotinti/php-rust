# php-rust — istruzioni di progetto

## MANDATORY: tooling per ogni sessione
È **obbligatorio** usare in OGNI sessione su questo progetto:

- **Serena** (`mcp__serena__*`) per navigazione ed editing **simbolici** del Rust —
  `find_symbol`, `get_symbols_overview`, `find_referencing_symbols`,
  `replace_symbol_body`, `insert_after_symbol`, `search_for_pattern`. All'avvio:
  `mcp__serena__initial_instructions` (progetto `php-rust`).
- **Vexp** (`mcp__vexp__*`) per il C di php-src e per orientarsi a basso costo di
  token — `get_skeleton`, `expand_vexp_ref`, `run_pipeline`, `index_status`.

grep/cat/sed/head/tail sui `.rs` via Bash sono **BLOCCATI** dall'hook `serena-vexp-guard.sh`
(il tool Read funziona, ma per navigare ed editare vale Serena)
(e `git add` di `.rs`: usare `git add -u` + `git commit -F`). Non è un fallback:
usare Serena. Vale soprattutto per i file grossi
(`crates/php-runtime/src/vm/mod.rs` ~26k righe, `run.rs` ~7,6k con cap LOC dichiarato).
Serena ha radice in `php-rust-experiment/`: i `relative_path` partono da `php-rust/crates/...`
(`crates/...` da solo dà FileNotFoundError).

**REGOLA OBBLIGATORIA — Serena + file `._*`:** quando Serena dà errore
(`UnicodeDecodeError 0xb0`, panic su `._*.rs`) per via dei file `._*` AppleDouble
(il volume esterno li ricrea durante i build), **NON** usare bash/grep come
fallback. DEVI: (1) `scripts/clean-appledouble.sh` (equivale a
`/usr/bin/find . -name '._*' -type f -not -path './.git/*' -delete`; `--git` pulisce
anche `.git/`), e (2) **riprovare ancora con Serena** la stessa operazione. Ripetere
se ricompaiono.

## Ordine di lettura (una fonte sola per ogni fatto)
1. [../AGENTS.md](../AGENTS.md) — mappa delle fonti, layout, invarianti, ambiente.
2. [REGOLE.md](REGOLE.md) — l'UNICA lista del processo (misura, pin, gate, rotazione;
   cap 25 righe).
3. [NEXT_SESSION_WORDPRESS.md](NEXT_SESSION_WORDPRESS.md) — l'UNICO posto dello STATO:
   pin correnti, batteria, corpus, ordine del giorno, veti.
4. [migration/RULEBOOK.md](migration/RULEBOOK.md) — invarianti architetturali.
5. L'ultimo `sessions/WP_SESSION_<N>.md` e `wp<N>-harness/revisione-s<N>.md`.

Apertura/chiusura sessione: skill `apri-sessione` (pre-flight meccanico) e
`chiudi-sessione` (verbale + rotazione handoff).

## Rulebook di traduzione (LEGGERE prima di toccare semantica)
Le regole del porting — posture byte-parity/functional-parity, correct-or-absent,
policy unsafe, mappature canoniche zval/refcount/destructor/GC, ecosistema
ammesso/bandito, marker `BUG(port):`/`PERF(port):`/`TODO(port):`, disciplina dei
gate per nome — sono in **[migration/RULEBOOK.md](migration/RULEBOOK.md)**
(forma del [code-migration-kit](https://github.com/anthropics/code-migration-kit-with-claude-code)
di Anthropic, adottato in WP-39). Il rulebook è read-only in sessione: gli
emendamenti passano dal sign-off dell'utente e dal handoff.

## Stato & copertura
- **[COVERAGE.md](COVERAGE.md)** è la pagina dati (misurata, non stimata): funzioni
  per estensione, corpus Zend, WordPress, aree complete. I numeri correnti di
  pin/batteria/corpus stanno SOLO in NEXT_SESSION_WORDPRESS.md. Storia:
  [PIN_REGISTRY.md](PIN_REGISTRY.md), [PERF_MAP.md](PERF_MAP.md),
  [gaps/GAP_TREND.md](gaps/GAP_TREND.md). **[README.md](README.md)** è la pagina
  di progetto; la home GitHub del repo è il README della root. Rigenerare con
  `scripts/measure-coverage.sh` / skill `gh-status-sync` a ogni pin nuovo o quando
  corpus/funzioni cambiano di ≥1 %. Divergenze note in
  [PHPR_DIVERGENCES_FROM_PHP.md](PHPR_DIVERGENCES_FROM_PHP.md) (principio
  **correct-or-absent**).

## Build & test (regole)
### Target e ricetta
- **⚠️ FILESYSTEM — il volume esterno "Extreme Pro" NON supporta la compilazione
  incrementale di Rust** (non sa hard-linkare la cache → cargo stampa "hard linking
  files … failed" e può lasciare binari stale/incoerenti). TUTTI gli artefatti di
  build vivono sul **volume principale**. **MAI** ridirigere il `target-dir` sul
  volume esterno né usare il `target/` in-repo. Sorgente e corpus stanno sul volume
  esterno ma sono solo letti.
- **Due target dir**: `~/Claude/phpr-target/dev-output` è il default del `.cargo/config.toml`
  locale (sviluppo ordinario: un semplice `cargo build --release` finisce lì). Vive nella
  sparsebundle APFS `phpr-target.sparsebundle` sul volume esterno: montarla con
  `wp182-harness/phpr-target-bundle.sh mount` (da smontata il mountpoint è bloccato e cargo
  fallisce; `status`/`compact` per spazio).
  `~/Claude/php-rust-output` è la target **CANONICA** e porta i binari pinnati in `release/`
  (il pre-flight ne confronta l'hash col pin dichiarato): ci si costruisce SOLO via
  `scripts/pin-phpr.sh` / `scripts/pin-server.sh` o nelle build di promozione, SEMPRE con
  `CARGO_TARGET_DIR=$HOME/Claude/php-rust-output` esplicito.
- Toolchain pinnata in `rust-toolchain.toml` (1.98.1): mai cambiare toolchain o
  ricetta durante un arco di misura.
- **Build di sviluppo**: `cargo build --profile dev-release` (profilo incrementale senza LTO).
  Binario in `~/Claude/phpr-target/dev-output/dev-release/phpr`: MAI pin, MAI braccio di misura,
  MAI CI. La ricetta del pin
  resta `cargo build --release` (fat LTO, cgu 1). Il profilo debug non si usa (~3,8G).
- La ricetta è deterministica solo nella STESSA target (il percorso della target entra nel
  binario): confronti di hash canonica↔canonica. `pin-server.sh` costruisce con
  `--features axum-server`: un `cargo build --release` del workspace sulla canonica cambia
  il feature set del server (non è non-determinismo).
### Gate: batteria, corpus, LOC, denti
- Interni di VM, prelude, reflection e Fatal di compilazione: `.claude/rules/vm-interni.md` (si carica alla prima lettura di un
  file sotto `crates/`). Metodo dei lotti, matrici, corpus `ext/*`, gambe ORM/WordPress e ritaglio dei commit:
  `.claude/rules/lotti.md` (si carica toccando `crates/`, `sonde/` o un harness). Aprendo un lotto LEGGERLI comunque entrambi.
- Unit: `cargo test --release` → rc dal comando, MAI da pipe; il workspace non deve
  MAI regredire la batteria dichiarata in NEXT_SESSION_WORDPRESS.md (il numero cresce
  coi denti nuovi).
- Corpus: `scripts/corpus-gate.sh <phpt-runner> <outdir>` (fail-set CONGELATO per NOME, ×2 modi). Il runner
  grezzo `~/Claude/php-rust-output/release/phpt-runner --list-fails --isolate "/Volumes/Extreme Pro/Claude/php-8.5.7/Zend/tests"`
  (foreground, timeout 600000) serve solo per indagine; delta con `comm`.
  Disciplina **zero pass→fail**.
- Potatura target a fine sessione: `scripts/target-prune.sh <pin_phpr16> <pin_server16>`
  (tiene i 3 binari pinnati). CI locale per-commit
  (allarme precoce, NON gate di record): `ci/README.md`, feed
  `/Volumes/Extreme Pro/Claude/phpr-ci/CI_FEED.log` (FUORI dal repo). Il runner parte dal
  post-receive a ogni push ed esce a coda vuota; prende il job PRIMA di aspettare, quindi coda
  vuota ≠ CI quieta: guardare `pgrep -x cargo`. Mutex con le misure (cap 4 h): lock
  `/private/tmp/phpr-measure.lock` O un processo con `harness/s1NN-`/`run-with-watchdog` nell'argv.
  `pin-phpr.sh`/`pin-server.sh` committano e pushano PIN_REGISTRY da soli: una promozione lascia
  2 commit e 2 job CI in coda oltre a quelli della sessione.
- Esito del cancello corpus della CI per un commit: `grep -rh NOMI "/Volumes/Extreme Pro/Claude/phpr-ci/out/<cartella col sha12>"`
  (`extra` = falliti fuori dalla lista congelata, `mancanti` = congelati che ora passano).
- Dente LOC: `cargo test --profile dev-release -p php-runtime --test loc_dente` (0,05 s); un
  commento si cambia a saldo di righe.
- File al cap LOC esatto (l'elenco vero è `crates/php-runtime/tests/loc_dente.rs`, non copiarlo qui): il codice nuovo va in un FILE NUOVO (non
  elencati: cap 2000) e gli agganci si pagano a saldo di righe compattando commenti; il cap sale
  SOLO nel commit di promozione (REGOLE §8). Il modulo nuovo si dichiara con `#[path = "x.rs"] mod x;`
  in un fratello NON al cap (`vm/php85.rs`, `compile/assign.rs`, `lower/php85.rs`), metodi `pub(in crate::vm)`.
- Togliere un frammento in linea da un file al cap può fondere due righe: dopo ogni edit di ritiro
  `git diff HEAD --numstat` sul file (atteso `1 1`).
- Denti di comportamento del PROCESSO (stdout, stdin, segnali): `php-cli/tests/*.rs` con
  `Command::new(env!("CARGO_BIN_EXE_phpr"))` + `env_clear()`, deterministici (SIGKILL via
  `posix_kill`, stdin scritto in una volta), rosso prima e verde dopo il fix.
- Morso del cancello sonde su una cura che MIGLIORA (la riga nuova scopre un difetto vecchio sulla riga dopo): il
  cancello non si tocca; si cura quella radice nello stesso pin e si ripassa il cancello dal pin precedente al nuovo.
- Test o cancello ESISTENTE rosso per una cura (batteria, differenziale, liste congelate, script `gates*.sh`): non si
  emenda né si allenta dentro il lotto, nemmeno per morsi dichiarati. Fermarsi, portare la prova all'utente; la cura
  esce dal lotto finché non decide (S-195 lotti 33–34: avviso NAN ritirato, 52 morsi dichiarati).
- Corpus, nome NUOVO fra i falliti: prima di chiamarlo pass→fail guardare se era SKIP (non compilava, o attendeva un
  Fatal di compilazione non modellato) rilanciando il test sul pin precedente. Skip→fail si dichiara nel criterio
  (la CI lo conta fra gli «extra» della lista congelata), non blocca.
- File al cap LOC: spostare un ciclo intero in un file nuovo libera righe (S-195 cura 91: −8 in `vm/mod.rs`),
  invece di comprimere commenti a ogni aggancio.
- Cancello sonde di PROVA prima dei denti: `python3 scripts/sonde-gate.py --jobs 6 --cache /private/tmp/phpr-sonde-cache <pin precedente> <binario dev> sonde` (~1–3 min; senza opzioni ~13, stesso verdetto; MAI con cargo altrui in corso: i timeout sotto carico finiscono in cache,
  riga finale `bites N`); solo a 0 morsi si scrivono denti, batteria, pin e corpus. Una cura che RITIRA un rifiuto
  prudente si prova sempre così (S-195 cura 113: 98 morsi al primo tentativo).
- Corpus valido solo se la testa dice `total: 5305`: un totale diverso (percorso sbagliato, variabile sovrascritta)
  dà «0 pass→fail» falso. Verificarlo prima di lanciare il cancello finale.
- Denti che includono file: lo script li crea da sé in `sys_get_temp_dir()` e li toglie in una shutdown function;
  mai percorsi dello scratchpad dentro un dente (assert nel generatore).
- Serena ferma oltre un minuto su `search_for_pattern`: fermare il task e cercare nei sorgenti letti in memoria dal REPL
  (`file().text()` su tutti i `.rs` del crate), non attendere (S-195 lotto 80: 20 minuti persi).
- `pgrep -x cargo` subito dopo un edit vede il `cargo check` dell'editor (dura pochi secondi): attendere 3 letture calme di fila prima
  di concludere che c'è una build altrui.
- Denti e matrici: un `\r` nell'atteso si perde nel sorgente del dente (a capo normalizzati) ⇒ `bin2hex()` sul valore; mai
  `var_dump` di un oggetto di reflection (l'id `#N` differisce dall'oracle) ⇒ stampare i campi.
- Morso su `r172_lot20_pc_prio_a.php` = un processo dell'utente a nice <0 (updater di Claude.app `ShipIt`) contro la cache
  del cancello: `ps -o nice,pid,comm -U $(id -u) | awk '$1<0'`, provare che oracle e pin precedente danno lo stesso valore,
  attendere che finisca; non toccare cancello né cache.
- macOS svuota i file di `/private/tmp` non toccati da 3 giorni (anche senza riavvio): ripristino con
  `cp -n "/Volumes/Extreme Pro/Claude/s195-attrezzi/scratch/"*.{sh,py} <scratchpad>/`; `fin85` deve mostrare conti di file non nulli.
- Hook `serena-vexp-guard`: blocca via Bash `grep`/`head`/`cat`/`wc`/`git` su OGNI file sotto `crates/` (`.rs`, `Cargo.toml`,
  `.tsv`) e `grep` sul C di php-8.5.7 (solo Vexp); i `.phpt` restano leggibili. Leggere col tool Read o `file().text()`; nei
  pathspec percorso costruito (`C=$(printf 'cra%s' tes); git add -A -- "$C/php-cli/tests"`) o pathspec di directory; LOC con
  `python3 -c 'import sys; print(sum(1 for _ in open(sys.argv[1],"rb")))' "$C/…"`.
### Processi, finestre, commit
- Script bash generati: mai `$this`/`$nome` PHP in doppi apici sotto `set -u` (muore a run-time,
  `bash -n` non lo vede): `\$this`, con assert nel generatore.
- **Processi e finestre** (convenzioni degli script: `.claude/rules/shell-harness.md`; misura:
  `.claude/rules/misura.md`): mai build, CI e misura
  concorrenti (S-184: swap 15G, Data 2G, phpt-runner OOM) — Data ≥10G e app pesanti
  chiuse PRIMA della finestra.
- Oracle: `/opt/homebrew/opt/php/bin/php` (PHP 8.5.7, lo stesso degli script);
  CLI nostro `phpr` = `~/Claude/php-rust-output/release/phpr` (pin). Metodo:
  `diff <(oracle x.php) <(phpr x.php)` finché IDENTICAL.
- Corpus, cura che fa PASSARE test congelati: il gate esce rc=1 lo stesso. Emenda DICHIARATA
  (script + `.out` nell'harness di sessione) di `wp109-harness/corpus-gate/corpus-s109-{off,on}.fails`
  e dei digest in `golden-content-{off,on}.tsv`; mai a mano, sempre zero pass→fail.
  La CI locale legge le liste congelate dall'albero VIVO: emendarle con commit più vecchi in coda dà `corpus-FAIL` falsi su quelli
  (la CI giudica solo la punta di ogni push) ⇒ emendare a coda vuota, o annotare i commit attesi falsi.
- Denti con atteso = stdout dell'oracle (`phpr -r`): confrontare con `.trim_end()`; nello script
  PHP niente nomi di funzione che sono builtin (`pi`, …).
- Mai `git add wp<N>-harness` intero (binari di braccio e uscite di run non tracciati): `git add -u`
  più l'elenco esplicito dei file nuovi.
- Accettazione di un passo: `wp192-harness/s192-accettazione.sh <tag>` (batteria + corpus ×2, esito
  in `.rc`). Conto in istruzioni sul carico intero: `wp194-harness/s194-{orm,wp}-istruzioni.py`.
- `scripts/next-budget.sh`: il commit si condiziona al SUO rc (mai dietro `| tail`: l'rc è della pipe). `wp<N>-harness/out/` è
  git-ignorata: un esito da committare si copia accanto agli script. `wp194-harness/s194-wp-istruzioni.out` è tracciato e si sporca
  a ogni conto: `git add -u && git reset -q wp194-harness/s194-wp-istruzioni.out`.
- Il mutex della CI vede solo `harness/s1NN-` nell'argv: uno script `s194f-…` NON la ferma ⇒ aspettare `DONE` nel feed prima di
  lanciare build/misure e non pushare finché girano.
- Un lanciatore che ASPETTA la coda CI vuota non deve avere `harness/s1NN-` nel proprio argv (attesa reciproca, la CI rinuncia
  con `skipped-busy` dopo 4 h): lanciarlo dalla sua cartella, `cd wp<N>-harness && perl …/daemonize.pl <log> bash ./s<N>-….sh`,
  e verificare con `pgrep -fl "harness/s1[0-9][0-9]-"` vuoto e uno `START` nuovo nel feed.
- Fast-forward di `main` senza checkout (solo per delibera, dopo `DONE … OK` sul commit): `git push origin <sha>:refs/heads/main` +
  `git fetch . origin/main:main`; il push accoda un altro job CI sullo stesso commit.
- Fra il pin e il suo commit l'albero resta fermo: lo script di commit fa `git add -u` e prende OGNI file tracciato
  modificato (codice della cura successiva, CLAUDE.md, criteri). Le modifiche si fanno dopo il push.
- `error: non-monotonic index .git/objects/pack/._pack-*.idx` = AppleDouble dentro `.git`: `scripts/clean-appledouble.sh --git`
  (il commit è comunque riuscito: verificare con `git rev-parse HEAD origin/<branch>`).
- Lo stesso errore con prefisso `remote:` viene dal repo della CI (`phpr-ci/repo.git`): il push è riuscito lo stesso, lo prova
  uno `START <sha>` nuovo nel feed.
- `fin85.sh` (con `--jobs`/`--cache`): ~5 min a cache piena, ~32 al primo giro dopo un riavvio (la cache sta in `/private/tmp`;
  s192 si blocca davvero su 17 sonde di `sonde/`, 30 s l'una). Attesi 17 `TIMEOUT previous` contro s192, zero contro i pin G1NN.
- Uccidere un cancello sonde lascia orfani i binari figli (girano a vuoto): `pkill -f "^/private/tmp/phpr-s195"`. Timeout presi
  sotto carico: `grep -rl '^\["\[timeout\]"\]$' /private/tmp/phpr-sonde-cache | xargs rm -f`, poi rilanciare a macchina ferma.
- Disco interno prima di OGNI cancello lungo, non solo delle misure: `df -h /System/Volumes/Data` e
  `sysctl -n vm.swapusage` (lo swap mangia il disco: 7,7 GB di swap = 149 MB liberi il 14/12). A disco pieno (ENOSPC) la shell
  non parte e le scritture falliscono: riprovare dopo qualche secondo. Recupero senza rischi, SOLO ciò che la
  sessione ha creato: i pin `/private/tmp/phpr-s<N>X-G*` tranne gli ultimi due, le cartelle `/private/tmp/claude-501/rev*` dei giri di
  revisione conclusi. Le cache fuori dal progetto (`uv cache prune` e simili) non si toccano senza il via dell'utente (decisione 18/12).
- Prima di un riavvio: `/private/tmp` e lo scratchpad si svuotano ⇒ copiare script, pin e `phpr-s<N>r` su un
  percorso durevole fuori dal repo e annotarlo nel criterio (S-195: `/Volumes/Extreme Pro/Claude/s195-attrezzi/`). Si perdono
  anche gli aiutanti del REPL e la cache delle sonde: sorgenti in `s195-attrezzi/piano26/repl-helpers.js` (da reincollare).
- NEXT_SESSION al tetto (8.000 caratteri): le sostituzioni si fanno a pari lunghezza, poi `scripts/next-budget.sh`.
- Commit **e** push a ogni step concluso (no chiedere).

## Contributi GitHub (PR e issue esterni)
- Lettura: `gh pr list/view/diff -R francescotinti/php-rust`; `git fetch origin pull/N/head:pr/N`.
- Atterraggio: branch da `main`, cherry-pick (autori preservati, `--author` se serve), commit di
  emenda separati, gate completi (build, loc_dente, batteria, corpus-gate ×2, oracle),
  `merge --ff-only` in `main`, poi `main` nella branch di lavoro. `origin` ha DUE push-URL
  (GitHub + CI locale): ogni push accoda un job CI.
- GitHub non marca merged i cherry-pick: `gh pr comment` con esito/emende/SHA e `gh pr close`; le
  issue si chiudono da sole solo con «Fixes #N» nel messaggio del commit arrivato su `main`.
