<?php

namespace app\controller;

use app\model\UserModel;
use app\core\Brevo;


class UserController extends AbstractController
{

    private array $errors = [];
    private array $validatedData = [];

    /**
     * Affiche le formulaire de connexion vierge.
     *
     * Affiche la vue contenant le formulaire de connexion.
     */
    public function firstLoginForm()
    {
        return $this->displayView('/main/login.php');
    }

    /**
     * Traite les données soumises lors d'une tentative de connexion.
     * Vérifie les informations saisies puis authentifie l'utilisateur.
     *
     * Affiche le formulaire avec les messages d'erreur en cas d'échec
     * ou redirige vers la page d'accueil après une connexion réussie.
     */
    public function loginForm()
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
            $userModel = new UserModel();
            $user = $userModel->findBy(['login' => $this->validatedData['login']]);

            if (!empty($user) && password_verify($this->validatedData['password'], $user->get('password'))) {
                $_SESSION["user"] = $user;
                $fullName = $user->get('firstname') . ' ' . $user->get('name');
                $_SESSION["message"] = "Bienvenue $fullName <br>";
                $this->redirectTo('videoList');
            } else {
                $this->errors["wrong"] = 'Utilisateur ou mot de passe erroné';
                return $this->displayView('/main/login.php', $this->errors);
            };
        } else {
            return $this->displayView('/main/login.php', $this->errors);
        }
    }

    /**
     * Affiche le formulaire de création de compte vierge.
     *
     * Affiche la vue contenant le formulaire d'inscription.
     */
    public function firstRegisterForm()
    {
        return $this->displayView('/main/newAccount.php');
    }

    /**
     * Traite les données soumises lors de la création d'un compte.
     * Valide les informations saisies, sécurise le mot de passe
     * puis enregistre le nouvel utilisateur.
     *
     * Affiche le formulaire avec les messages d'erreur en cas de
     * validation invalide ou redirige vers la page de connexion
     * après une inscription réussie.
     */
    public function registerForm()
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
            $userModel = new UserModel();
            $userModel->registerUser($this->validatedData);
            $_SESSION['message'] = 'Votre compte a été enregisté avec succes';
            $this->redirectTo('firstLogin');
        } else {
            return $this->displayView('/main/newAccount.php', $this->errors);
        }
    }

    /**
     * Déconnecte l'utilisateur de l'application.
     * Détruit la session en cours afin de supprimer
     * les informations de connexion.
     *
     * Redirige l'utilisateur vers la page de connexion.
     */
    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        $this->redirectTo('firstLogin');
    }


    /**
     * Traite une demande de réinitialisation du mot de passe.
     * Vérifie l'adresse email saisie puis génère un token temporaire
     * permettant l'accès au formulaire de changement de mot de passe.
     *
     * Affiche un message de confirmation après la demande
     * ou réaffiche le formulaire avec les erreurs de saisie.
     */
    public function resetPassword()
    {
        // récup le champ
        $email = trim($_POST['email'] ?? '');
        //vérif si erreur de remplissage
        if (empty($email)) {
            $this->errors['email'] = 'L\'adresse email est obligatoire';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'L\'adresse email n\'est pas valide';
        }
        //si erreur alors réafiche le formulaire
        if (!empty($this->errors)) {
            return $this->displayView('/main/resetPassword.php', ['errors' => $this->errors, 'email' => $email]);
        }

        //pas d'erreur donc on continue
        $userModel = new UserModel();

        //trouver le compte associé a l'email
        $user = $userModel->findBy(['email' => $email]);

        // compte trouvé donc génération d'un token
        if (!empty($user)) {

            $token = bin2hex(random_bytes(32));

            $expire = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $userModel->saveResetToken($user->get('id'), $token, $expire);

            $brevo = new Brevo();
            $mailSent  = $brevo->sendResetPasswordMail($email, $token);

            if (!$mailSent) {
                error_log(
                    date('Y-m-d H:i:s')
                        . ' - Brevo API indisponible - utilisateur : '
                        . $user->get('login')
                        . PHP_EOL,
                    3,
                    ROOT . '/app/logs/brevo_errors.log'
                );
            }
        }
        $_SESSION['message'] = "Si cette adresse existe, un email de réinitialisation a été envoyé.";
        $this->redirectTo('firstLogin');
    }

    /**
     * Affiche le formulaire de changement de mot de passe.
     *
     * Vérifie la validité du token reçu dans l'URL avant
     * d'autoriser la saisie d'un nouveau mot de passe.
     */
    public function firstChangePassword()
    {
        $token = $_GET['token'] ?? '';

        if (empty($token)) {
            $_SESSION['message'] = 'Lien de réinitialisation invalide.';
            $this->redirectTo('firstLogin');
        }

        $userModel = new UserModel();

        $user = $userModel->findBy([
            'resetToken' => $token
        ]);

        if (empty($user) || strtotime($user->get('resetTokenExpire')) < time()) {
            $_SESSION['message'] = 'Le lien de réinitialisation est expiré ou invalide.';
            $this->redirectTo('firstLogin');
        }

        return $this->displayView('/main/changePassword.php', ['token' => $token]);
    }

    /**
     * Traite la modification du mot de passe.
     *
     * Vérifie la validité du token ainsi que les règles
     * de sécurité du nouveau mot de passe avant de
     * mettre à jour le compte utilisateur.
     */
    public function changePassword()
    {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new UserModel();

        $user = $userModel->findBy([
            'resetToken' => $token
        ]);

        if (empty($user) || strtotime($user->get('resetTokenExpire')) < time()) {
            $_SESSION['message'] = 'Le lien de réinitialisation est invalide ou expiré.';
            $this->redirectTo('firstLogin');
        }

        if (empty($password)) {

            $this->errors['password'] = 'Le mot de passe est obligatoire';
        } elseif (
            strlen($password) < 12 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            $this->errors['password'] =
                'Le mot de passe doit contenir au minimum 12 caractères avec une majuscule, une minuscule, un chiffre et un caractère spécial';
        }

        if (!empty($this->errors)) {
            return $this->displayView('/main/changePassword.php', ['errors' => $this->errors, 'token' => $token]);
        }

        $userModel->updatePassword($user->get('id'), password_hash($password, PASSWORD_DEFAULT));
        $_SESSION['message'] = 'Votre mot de passe a été modifié avec succès.';
        $this->redirectTo('firstLogin');
    }
}
