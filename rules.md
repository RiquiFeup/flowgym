# FlowGym - Regras de Desenvolvimento (Estilo Chinook / Professor LTW)

> **ATENÇÃO IA:** Lê este documento integralmente antes de criares, modificares ou sugerires qualquer código neste projeto. Tens de respeitar estas regras de forma estrita. O objetivo é manter um código cru, explícito e académico. Acima de tudo, queremos reutilizar css, componentes e a estrutura existente com o objetivo de minimizar o numero de linhas de css!

## 1. Filosofia Base ("The Chinook Way")
- **Zero Frameworks:** Apenas Raw/Vanilla PHP, HTML5 Semântico, CSS puro e SQLite.
- **Zero "Magia" ou Over-engineering:** O fluxo do código deve ser lido de cima a baixo. Não cries funções de *wrapper* desnecessárias (ex: não cries `redirectTo()`, usa `header('Location: ...'); exit;`).
- **Tipagem Forte:** TODOS os ficheiros PHP devem começar com `<?php declare(strict_types=1);`.
- **DRY (Don't Repeat Yourself):** Reutiliza ficheiros CSS globais (`components.css`, `cards.css`, `layout.css`) e funções de template em vez de duplicar código.

## 2. Estrutura MVC (Separação de Responsabilidades)

O projeto está dividido rigidamente nestas pastas:

### A. `database/` (Models)
- Contém a ligação (`connection.db.php`) e as classes de dados (`User.class.php`, `Plan.class.php`).
- As classes são contentores de dados puros: propriedades públicas tipadas e um construtor simples.
- Os métodos de interação com a BD **devem ser estáticos** e receber a ligação `PDO $db` como argumento (ex: `public static function getPlan(PDO $db, int $id): ?Plan`).
- **NÃO usar ORMs nem métodos genéricos complexos como `fromRow()`.** Instancia o objeto diretamente no `while ($row = $stmt->fetch())`.
- Usa arrays estáticos tradicionais no `execute`: `$stmt->execute(array($var1, $var2));`.

### B. `pages/` (Controllers GET)
- Respondem a pedidos GET (apresentar páginas ao utilizador).
- **PROIBIDO TER HTML NESTES FICHEIROS.**
- Fluxo padrão: 
  1. Instanciar `$session = new Session();`.
  2. Verificar permissões (`$session->isLoggedIn()`).
  3. Ligar à BD (`$db = getDatabaseConnection();`).
  4. Ir buscar dados aos Models (`Plan::getAllPlans($db)`).
  5. Chamar as funções de desenho da View (`drawHeader()`, `drawMinhaPagina()`, `drawFooter()`).

### C. `actions/` (Controllers POST)
- Respondem EXCLUSIVAMENTE a submissões de formulários (POST).
- **PROIBIDO TER HTML NESTES FICHEIROS.**
- Fluxo padrão:
  1. Verificar se é POST e validar o CSRF Token.
  2. Sanear e validar os inputs (`$_POST`).
  3. Executar as alterações na BD usando os Models.
  4. Adicionar mensagens flash (`$session->addMessage('success', '...')`).
  5. Redirecionar SEMPRE no final (Padrão PRG - Post/Redirect/Get) usando `header('Location: ...'); exit;`.

### D. `templates/` (Views)
- Único local onde existe HTML.
- Cada secção visual é encapsulada em funções PHP (ex: `function drawLoginForm(string $csrf): void { ... }`).
- Usa sintaxe alternativa de controlo para não quebrar o HTML (ex: `<?php foreach ($items as $item) { ?> ... <?php } ?>`).

## 3. Regras de Segurança (CRÍTICAS)

- **SQL Injection:** Todas as queries têm de usar *Prepared Statements* com `?` e `execute(array(...))`. Nunca concatenar strings em SQL.
- **XSS (Cross-Site Scripting):** Qualquer variável ou output dinâmico impresso no HTML tem de ser escapado: `<?= htmlspecialchars((string)$variavel, ENT_QUOTES, 'UTF-8') ?>`.
- **CSRF:** - Todo e qualquer formulário `<form method="post">` TEM de incluir: 
    `<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($session->getCsrf(), ENT_QUOTES, 'UTF-8') ?>">`.
  - Todas as `actions/` TÊM de começar por validar este token:
    `if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$session->validateCsrf($_POST['csrf_token'] ?? '')) { ... }`.
- **Senhas:** Usar sempre `password_hash($pass, PASSWORD_BCRYPT)` para gravar e `password_verify()` para validar.
- **Session Fixation:** Ao fazer login, executar sempre `session_regenerate_id(true);` e rodar o token CSRF `$session->rotateCsrf();`.

## 4. Regras de HTML / CSS
- **HTML Semântico:** Usa `<section>`, `<article>`, `<aside>`, `<figure>`, `<time>`, etc. Evita "div soup". Não cries `<div>` extra só para alinhar coisas se puderes usar *Grid* ou *Flexbox* diretamente nas tags semânticas pais.
- **CSS BEM/Modular:** Foca-te em reutilizar variáveis (`var(--color-primary)`, `var(--space-4)`). Quando criares uma página nova, cria um `css/pages/nova-pagina.css` pequeno, que herde e reutlize estruturas globais (ex: `.card`, `.btn`, `.grid-3`, `badges`, etc).

## 5. Como criar uma Página Nova (Workflow IA)
Sempre que o humano te pedir para criar uma página/funcionalidade nova, segue esta ordem cronológica:
1. Revê o Schema da Base de Dados (se precisares de tabelas/queries).
2. Escreve/Altera o Model em `database/` para suportar a busca/gravação de dados.
3. Escreve o Template visual em `templates/` com HTML semântico isolado em funções.
4. (Se for um formulário) Escreve o `actions/action_*.php` para tratar o POST.
5. Escreve o Controlador da página em `pages/*.php` que cola o Model à View.
6. Cria/Atualiza o CSS minimalista para a página em `css/pages/`.