<?php
declare(strict_types=1);

session_start();

// =========================
// CSRF
// =========================
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// =========================
// DB (PDO)
// =========================
try {
    $connexion = new PDO(
        "mysql:host=localhost;dbname=velolaon;charset=utf8",
        "root",
        ""
    );
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    fail(500, "Connexion DB impossible : " . $e->getMessage());
}

// =========================
// Helpers
// =========================
function cleanRouteParam(string $value): string {
    return preg_replace('/[^a-zA-Z0-9_]/', '', $value) ?? '';
}

function fail(int $code, string $message): void {
    http_response_code($code);
    echo $message;
    exit;
}

// =========================
// Menu si aucun controller/action
// =========================
$hasController = isset($_GET['controller']);
$hasAction     = isset($_GET['action']);

if (!$hasController && !$hasAction) {

    // Menu simple : tes tables
    $items = [
        ['label' => 'Stations',      'controller' => 'station'],
        ['label' => 'Vélos',         'controller' => 'velo'],
        ['label' => 'Utilisateurs',  'controller' => 'utilisateur'],
        ['label' => 'Abonnements',   'controller' => 'abonnement'],
        ['label' => 'Trajets',       'controller' => 'trajet'],
        ['label' => 'Admins',        'controller' => 'admin'],
        ['label' => 'Habilitations', 'controller' => 'habilitation'],
        ['label' => 'Log Admin',     'controller' => 'logadmin'],
        ['label' => 'Log Utilisateur','controller'=> 'logutilisateur'],
    ];

    ?><!doctype html>
    <html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VéloLaon</title>
    </head>
    <body>
        <h1>VéloLaon — Menu</h1>
        <p>Accès rapide aux listes</p>

        <div>
            <?php foreach ($items as $it): ?>
                <form method="get" action="index.php" style="display:inline-block; margin:6px;">
                    <input type="hidden" name="controller" value="<?= htmlspecialchars($it['controller'], ENT_QUOTES) ?>">
                    <input type="hidden" name="action" value="liste">
                    <button type="submit"><?= htmlspecialchars($it['label'], ENT_QUOTES) ?></button>
                </form>
            <?php endforeach; ?>
        </div>
    </body>
    </html><?php
    exit;
}

// =========================
// Routing controller/action
// =========================
$controllerKey = cleanRouteParam((string)($_GET['controller'] ?? 'station'));
$action        = cleanRouteParam((string)($_GET['action'] ?? 'liste'));

$controllerKey = $controllerKey !== '' ? strtolower($controllerKey) : 'station';
$action        = $action !== '' ? $action : 'liste';

// =========================
// MAP controllers (adapté à tes noms)
// IMPORTANT : tu as souvent "...Controllers.php" + class "...Controllers"
// =========================
$controllers = [
    'station'       => ['class' => 'StationControllers',       'file' => 'StationControllers.php'],
    'velo'          => ['class' => 'VeloControllers',          'file' => 'VeloControllers.php'],
    'utilisateur'   => ['class' => 'UserControllers',   'file' => 'UserControllers.php'],
    'abonnement'    => ['class' => 'AboControllers',    'file' => 'AboControllers.php'],
    'trajet'        => ['class' => 'TrajetControllers',        'file' => 'TrajetControllers.php'],
    'admin'         => ['class' => 'AdminControllers',         'file' => 'AdminControllers.php'],
    'habilitation'  => ['class' => 'HabilitationControllers',  'file' => 'HabilitationControllers.php'],
    'logadmin'      => ['class' => 'LogAdminControllers',      'file' => 'LogAdminControllers.php'],
    'logutilisateur'=> ['class' => 'LogUtilisateurControllers','file' => 'LogUtilisateurControllers.php'],
];

if (!isset($controllers[$controllerKey])) {
    fail(404, 'Contrôleur introuvable.');
}

$controllerClass = $controllers[$controllerKey]['class'];
$controllerFile  = __DIR__ . '/Controllers/' . $controllers[$controllerKey]['file'];

if (!is_file($controllerFile)) {
    fail(404, 'Fichier contrôleur introuvable : ' . htmlspecialchars($controllerFile));
}

require_once $controllerFile;

if (!class_exists($controllerClass)) {
    fail(500, 'Classe contrôleur inexistante : ' . htmlspecialchars($controllerClass));
}

$ref = new ReflectionClass($controllerClass);
$ctor = $ref->getConstructor();

if ($ctor && $ctor->getNumberOfParameters() >= 1) {
    $controller = $ref->newInstance($connexion);
} else {
    $controller = $ref->newInstance();
}
// =========================
// Normalisation action -> méthode
// Ton style : liste(), lister(), ajoutXxx(), modifierXxx(), supprimerXxx()
// Donc on accepte action=liste/ajout/modifier/supprimer
// et on convertit vers la méthode attendue.
// =========================
$mapActions = [
    'liste'     => 'liste',
    'lister'    => 'lister',
    'ajout'     => 'ajout',
    'ajouter'   => 'ajout',
    'modifier'  => 'modifier',
    'edit'      => 'modifier',
    'supprimer' => 'supprimer',
    'delete'    => 'supprimer',
];

// action demandée
$actionKey = strtolower($action);
$actionKey = $mapActions[$actionKey] ?? $actionKey;

// Pour CRUD : on fabrique le nom de méthode selon le controller
// Exemple : controller=station + action=ajout => ajoutStation()
$entityNameByController = [
    'station' => 'Station',
    'velo' => 'Velo',
    'utilisateur' => 'Utilisateur',
    'abonnement' => 'Abonnement',
    'trajet' => 'Trajet',
    'admin' => 'Admin',
    'habilitation' => 'Habilitation',
    'logadmin' => 'LogAdmin',
    'logutilisateur' => 'LogUtilisateur',
];

$entityName = $entityNameByController[$controllerKey] ?? '';

$methodToCall = $actionKey;

// si c’est une action CRUD "ajout/modifier/supprimer", on tente ajoutXxx/modifierXxx/supprimerXxx
if (in_array($actionKey, ['ajout','modifier','supprimer'], true) && $entityName !== '') {
    $methodToCall = $actionKey . $entityName; // ex: ajoutStation
}

// fallback doux : si la méthode demandée n’existe pas, on tente "liste"
if (!method_exists($controller, $methodToCall)) {
    if (method_exists($controller, 'liste')) {
        $methodToCall = 'liste';
    } else {
        fail(404, 'Action inexistante : ' . htmlspecialchars($methodToCall));
    }
}

// Appel action
$controller->$methodToCall();
