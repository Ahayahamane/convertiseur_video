<?php

namespace app\controller;

use app\controller\AbstractController;

class AccueilController extends AbstractController
{
    public function accueil()
    {
        return $this->display_view('/main/accueil.php');
    }
}
