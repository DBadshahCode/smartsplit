<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Session\Session;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    protected Session $session;

    /**
     * @var array{
     *     id: int,
     *     name: string,
     *     role: string,
     *     isLoggedIn: bool
     * }
     */
    protected array $currentUser = [
        'id'   => 0,
        'name' => '',
        'role' => 'guest',
        'isLoggedIn' => false,
    ];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->session = service('session');

        $this->currentUser = [
            'id'   => (int) ($this->session->get('user_id') ?? 0),
            'name' => (string) ($this->session->get('name') ?? ''),
            'role' => (string) ($this->session->get('role') ?? 'guest'),
            'isLoggedIn' => (bool) ($this->session->get('is_logged_in') ?? false),
        ];
    }

    /**
     * Get common data shared by application views.
     *
     * @return array{
     *     currentUser: array{
     *         id: int,
     *         name: string,
     *         role: string,
     *         isLoggedIn: bool
     *     }
     * }
     */
    protected function viewData(array $data = []): array
    {
        return array_merge(
            [
                'currentUser' => $this->currentUser,
            ],
            $data
        );
    }

    protected function jsonError(string $message, int $statusCode): ResponseInterface
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'status'  => 'error',
                'message' => $message,
            ]);
    }

    protected function badRequest(string $message): ResponseInterface
    {
        return $this->jsonError($message, 400);
    }

    protected function forbidden(string $message): ResponseInterface
    {
        return $this->jsonError($message, 403);
    }

    protected function notFound(string $message): ResponseInterface
    {
        return $this->jsonError($message, 404);
    }

    protected function serverError(string $message): ResponseInterface
    {
        return $this->jsonError($message, 500);
    }
}
