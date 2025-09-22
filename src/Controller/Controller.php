<?php /** @noinspection NotOptimalRegularExpressionsInspection */

namespace App\Controller;

use App\Model\User;
use http\Exception\RuntimeException;
use Twig\Environment;
use Twig\Extension\DebugExtension;
use Twig\Extra\Intl\IntlExtension;
use Twig\Loader\FilesystemLoader;
use Twig\TemplateWrapper;
use Parsedown;

class Controller
{
    protected Environment $twig;
    protected TemplateWrapper $template;
    protected ?User $userLogged = null;
    protected Parsedown $parsedown;



    public function __construct()
    {
        try {
            $this->userLogged = new User($_SESSION['user_id'] ?? 0);
        } catch (\RuntimeException $e) {
            // nothing to do
        }

        $this->parsedown = new Parsedown();

        $this->parsedown->setSafeMode(true);
        $this->parsedown->setBreaksEnabled(true);
        $this->parsedown->setUrlsLinked(true);
        $this->parsedown->setMarkupEscaped(false);

        $this->initTwig();
    }

    public function redirect(string $url)
    {
        $url = 'Location: ' . $url;
        header($url);
        die();
    }

    protected function setTemplate(string $templatePath): void
    {
        $this->template = $this->twig->load($templatePath);
    }

    protected function initTwig()
    {
        $loader = new FilesystemLoader('/var/www/html/template');
        $this->twig = new Environment($loader, [
            'debug' => true,
            'cache' => '/var/www/html/cache/twig',
        ]);

        $this->twig->addExtension(new IntlExtension());
        $this->twig->addExtension(new DebugExtension());
    }

    protected function display(string $templatePath, array $data = []): void
    {
        $this->setTemplate($templatePath);

        $data['userLogged'] = $this->userLogged ?? false;

        $this->template->display($data);
    }

    public function render(string $templatePath, array $data = []): string
    {
        $this->setTemplate($templatePath);

        return $this->template->render($data);
    }

    protected function checkAuthorisations(array $neededAuthorisations) : void
    {
        try {
            $user = new User($_SESSION['user_id'] ?? 0);

            // est ce qu'il a le role editor ou admin?
            if (!in_array($user->getRole(), $neededAuthorisations)) {

                $this->display('error/403.html.twig');
                die();
            }
        } catch(\RuntimeException $e) {
            $controller = new UserController();
            $controller->login();
            exit();
        }
    }

    public function validate(array $data, array $errors = []): array
    {
        $knownFilters = ['email', 'string', 'required', 'link', 'password', 'file'];

        foreach ($data as $key => $filters) {
            foreach (explode('|', $filters) as $filter) {
                // Vérification des filtres avec paramètres
                if (preg_match('/^(min|max):(\d+)$/', $filter, $matches)) {
                    $param = (int)$matches[2];
                    if ($matches[1] === 'min' && strlen($_POST[$key]) < $param) {
                        $errors[$key] = "Ce champ doit contenir au moins $param caractères";
                    } elseif ($matches[1] === 'max' && strlen($_POST[$key]) > $param) {
                        $errors[$key] = "Ce champ ne peut pas dépasser $param caractères";
                    }
                    continue;
                }

                // Vérification des filtres simples
                if (!in_array($filter, $knownFilters)) {
                    throw new RuntimeException("$filter n'est pas une entrée valide");
                }

                switch ($filter) {
                    case 'email':
                        if (false === filter_var($_POST[$key], FILTER_VALIDATE_EMAIL)) {
                            $errors[$key] = 'Veuillez saisir un email valide';
                        }
                        break;

                    case 'string':
                        $sanitized = filter_var($_POST[$key], FILTER_UNSAFE_RAW);
                        if ($sanitized === false || $sanitized !== $_POST[$key]) {
                            $errors[$key] = 'Veuillez saisir quelque chose de valide';
                        }
                        break;

                    case 'required':
                        if (empty($_POST[$key]) && $_POST[$key] !== '0') {
                            $errors[$key] = 'Ce champ est obligatoire';
                        }
                        break;

                    case 'link':
                        if (false === filter_var($_POST[$key], FILTER_VALIDATE_URL)) {
                            $errors[$key] = 'Veuillez saisir un lien valide';
                        }
                        break;

                    case 'password':
                        $password = $_POST[$key];
                        if (!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[^\w\d\s]).{8,}$/', $password)) {
                            $errors[$key] = 'Le mot de passe doit contenir au moins une minuscule, une majuscule, un chiffre et un caractère spécial, et faire au moins 8 caractères.';
                        }
                        break;

                    case 'file':
                        if (!isset($_FILES[$key]) || $_FILES[$key]['error'] !== UPLOAD_ERR_OK) {
                            $errors[$key] = 'Erreur lors du téléchargement du fichier';
                        }
                        break;

                    default:
                        throw new \ErrorException("$filter n'est pas une entrée valide");
                }
            }
        }

        return $errors;
    }



    public function webError(?int $error) : void
    {
        if ($error === null) {
            $error = 500;
        }
        $this->display('error/' . $error . '.twig');
    }


}