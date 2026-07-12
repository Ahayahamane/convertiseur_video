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
    protected function displayView(string $view,array $datas=[])
    {
        $view_path = VIEW.$view;
        require_once VIEW . '/layout.php';
        exit;
    }

    /**
    * Redirige l'utilisateur vers une route spécifique avec des paramètres optionnels.
    *
    * @param string $route Chemin de la route vers laquelle rediriger.
    * @param array $params Tableau associatif de paramètres à ajouter à l'URL.
    */
    protected function redirectTo(string $route, array $params=[]) {
        $uri = $_SERVER['SCRIPT_NAME'] . "?path=" . $route;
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