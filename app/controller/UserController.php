<?php

namespace app\controller;

use app\model\UserModel;


class UserController extends AbstractController
{

    private array $errors = [];
    private array $validatedData = [];

    /**
     *Affiche le formulaire de connection vide lors de la 1ere tentative
     */
    public function first_login_form()
    {
        return $this->display_view('/main/login.php');
    }

    /**
     * Valide des informations soumises lors d'une tentative de connection 
     *
     * Retourne la vue correspondante.
     *   - Vue de connexion avec conservation des champs et indications en cas d'erreur
     *   - Vue d'accueil en cas de validation
     */
    public function login_form()
    {
        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($login)) {
            $this->errors['login'] = 'L\'identifiant est obligatoire';
        } else {
            $this->validatedData['login'] = htmlspecialchars($login);
        }

        if (empty($password)) {
            $this->errors['password'] = 'Le mot de passe est obligatoire';
        } else {
            $this->validatedData['password'] = $password;
        }

        if (empty($this->errors)) {
            $user_model = new UserModel();
            $user = $user_model->find_by(['login' => $this->validatedData['login']]);

            if (!empty($user) && password_verify($this->validatedData['password'], $user->get('password'))) {
                $_SESSION["user"] = $user;
                $fullName = $user->get('firstname') . ' ' . $user->get('name');
                $_SESSION["message"] = "Bienvenue $fullName <br>";
                $this->redirect_to('accueil');
            } else {
                $this->errors["wrong"] = 'Utilisateur ou mot de passe erroné';
                return $this->display_view('/main/login.php', $this->errors);
            };
        } else {
            return $this->display_view('/main/login.php', $this->errors);
        }
    }

    /**
     *Affiche la page contenant le formulaire d'inscription vierge
     */
    public function first_register_form()
    {
        return $this->display_view('/main/newAccount.php');
    }

    /** 
     * Traite à la fois l'affichage du formulaire d'inscription
     * et la validation des données soumises. Vérifie l'unicité de l'email,
     * valide les règles de saisie et hache le mot de passe avant stockage.
     *
     * @return:Retourne le rendu de la vue correspondante.
     *   - Vue d'inscription en cas d'erreur ou d'affichage initial
     *   - Message de succès en cas d'enregistrement validé et retour à l'accueil
     */
    public function register_form()
    {
        $login = trim($_POST['login'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation login
        if (empty($login)) {
            $this->errors['login'] = 'L\'identifiant est obligatoire';
        } elseif (strlen($login) < 6) {
            $this->errors['login'] = 'L\'identifiant doit contenir au minimum 6 caractères';
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $login)) {
            $this->errors['login'] = 'L\'identifiant ne peut contenir que des lettres, chiffres et underscores';
        } else {
            $this->validatedData['login'] = $login;
        }

        // Validation email
        if (empty($email)) {
            $this->errors['email'] = 'L\'email est obligatoire';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'L\'email n\'est pas valide';
        } else {
            $this->validatedData['email'] = $email;
        }

        // Validation mot de passe
        if (empty($password)) {
            $this->errors['password'] = 'Le mot de passe est obligatoire';
        } elseif (
            strlen($password) < 12 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            $this->errors['password'] = 'Le mot de passe doit contenir au minimum 12 caractères avec une majuscule, une minuscule, un chiffre et un caractère spécial';
        } else {
            $this->validatedData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if (empty($this->errors)) {
            $user_model = new UserModel();
            $user_model->register_user( $this->validatedData);
            $_SESSION['message'] = 'Votre compte a été enregisté avec succes';
            $this->redirect_to('first_login');
        } else {
            return $this->display_view('/main/newAccount.php', $this->errors);
        }
    }
}
