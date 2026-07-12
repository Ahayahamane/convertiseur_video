<?php

namespace app\core;



require dirname(__DIR__) . '/config/routes.php';

/**
 * Gère le routage des requêtes de l'application.
 * Charge les routes disponibles, analyse le chemin demandé,
 * vérifie les droits d'accès puis appelle le contrôleur associé.
 */

class Router
{

	private $routes;
	private $availablePaths;
	private $requestedPath;

	/**
	 * Initialise le routeur.
	 *
	 * Charge la liste des routes, récupère le chemin demandé
	 * puis lance l'analyse afin de déterminer l'action à exécuter.
	 */
	public function __construct()
	{
		// Récupération des routes déclarées dans /config/routes.php.
		$this->routes = ROUTES;

		//récup des clefs de la constante ROUTES (tableau).
		$this->availablePaths = array_keys($this->routes);

		//récup de la valeur du paramètre $_GET['route'], ou '/accueil' si le paramètre n'existe pas.
		$this->requestedPath = isset($_GET['path']) ? $_GET['path'] : 'firstLogin';

		//appel de la methode d'analyse des routes
		$this->parseRoutes();
	}

	/**
	 * Analyse le chemin demandé et recherche la route correspondante.
	 *
	 * Compare le chemin reçu avec les routes disponibles,
	 * récupère les paramètres éventuels puis exécute le contrôleur associé.
	 *
	 * Effectue également la vérification des droits d'accès
	 * avant l'appel de la méthode du contrôleur.
	 */
	private function parseRoutes(): void
	{
		$explodedRequestedPath = $this->explodePath($this->requestedPath);
		$params = [];

		foreach ($this->availablePaths as $candidatePath) {

			$foundMatch = true;
			$explodedCandidatePath = $this->explodePath($candidatePath);

			if (count($explodedCandidatePath) == count($explodedRequestedPath)) {
				foreach ($explodedRequestedPath as $key => $requestedPathPart) {
					$candidatePathPart = $explodedCandidatePath[$key];

					if ($this->isParam($candidatePathPart)) {
						$params[substr($candidatePathPart, 1, -1)] = $requestedPathPart;
					} else if ($candidatePathPart !== $requestedPathPart) {
						$foundMatch = false;
						break;
					}
				}

				if ($foundMatch) {
					$route = $this->routes[$candidatePath];
					break;
				}
			}
		}

		// Vérification des droits d'accès liés à la route.
		// Si l'accès est autorisé, instanciation du contrôleur.

		if (isset($route)) {
			$requiresAuth = $route['auth'] ?? false;
			$checkLog = new ChecklogMiddleware;
			$checkLog->check($requiresAuth);
			$controller = new $route['controller'];
			$controller->{$route['method']}(...$params);
		} else {
			header('Location:?path=accueil');
		}
	}

	/**
	 * Transforme un chemin en tableau de segments.
	 *
	 * Supprime les slash inutiles puis sépare chaque élément
	 * du chemin afin de faciliter la comparaison des routes.
	 *
	 * @param string $path Chemin à découper.
	 */
	private function explodePath(string $path): array
	{
		//rtrim: supprime le caractere /(en 2eme parametre) en fin de chaine
		//ltrim: supprime le caractere /(en 2eme parametre) en debut de chaine
		return explode("/", rtrim(ltrim($path, '/'), '/'));
	}

	/**
	 * Vérifie si un segment de route correspond à un paramètre dynamique.
	 *
	 * @param string $candidatePathPart Segment de route à analyser.
	 *
	 * Retourne true lorsque le segment contient des accolades.
	 */
	private function isParam(string $candidatePathPart): bool
	{
		return str_contains($candidatePathPart, '{') && str_contains($candidatePathPart, '}');
	}
}
