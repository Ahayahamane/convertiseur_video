<?php
namespace app\controller;

abstract class AbstractController 
{

    /**
    * selection de la VIEW a afficher et transmition 
    * des données pour la completter
    *
    * @param string $view   Chemin du modele de VIEW à afficher 
    * @param array $datas    Tableau de données à transmetre pour completter le modele (optionnel)
    */
    protected function display_view(string $view,array $datas=[])
    {
        $view_path = VIEW.$view;
// var_dump(file_exists(VIEW . '/layout.php'));
// require_once VIEW . '/layout.php';
// exit;
        require_once VIEW . '/layout.php';
        exit;
    }

    /**
    * Redirige l'utilisateur vers une route spécifique avec des paramètres optionnels.
    *
    * @param string $route Chemin de la route vers laquelle rediriger.
    *                      Exemple : 'event_zoom', 'home', 'login'
    *
    * @param array $params Tableau associatif de paramètres à ajouter à l'URL.
    *                      Clé : nom du paramètre
    *                      Valeur : valeur du paramètre (sera convertie en chaîne)
    *                      Exemple : ['id' => 1]
    *                      Par défaut : tableau vide (aucun paramètre supplémentaire)
    *
    * Cette méthode ne retourne rien car elle termine l'exécution du script.
    */
    protected function redirect_to(string $route, array $params=[]) {

        //uri génére l'URL complette de la redirection
        $uri = $_SERVER['SCRIPT_NAME'] . "?path=" . $route;

        //si des parametres sont définit alors ils serront ajouté a notre URL
        if(!empty($params)) {
            $str_params = [];
            foreach ($params as $keys => $val) {
                array_push($str_params, urlencode((string) $keys) . '=' . urlencode((string) $val));
            }
            $uri .= '&' . implode('&', $str_params);
        }
        header("Location: " . $uri);
        exit;
    }

}