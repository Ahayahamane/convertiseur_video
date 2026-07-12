<?php

namespace app\controller;

use app\controller\AbstractController;

class AccueilController extends AbstractController
{
    public function accueil()
    {
        return $this->displayView('/main/accueil.php');
    }
}
