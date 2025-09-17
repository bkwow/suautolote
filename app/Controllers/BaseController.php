<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['url', 'form', 'html', 'security'];
    protected $session;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->session = \Config\Services::session();
    }

    protected function checkAuth()
    {
        if (!$this->session->get('isLoggedIn')) {
            return redirect()->to('/auth/login')->with('error', 'Debe iniciar sesión para continuar');
        }
        return null;
    }

    protected function checkRole($rolesPermitidos = [])
    {
        $authCheck = $this->checkAuth();
        if ($authCheck) return $authCheck;

        $rolUsuario = $this->session->get('rol');

        if (!empty($rolesPermitidos) && !in_array($rolUsuario, $rolesPermitidos)) {
            return redirect()->to('/dashboard')->with('error', 'No tiene permisos para acceder a esta sección');
        }

        return null;
    }

    protected function getCurrentUser()
    {
        return [
            'id' => $this->session->get('usuario_id'),
            'nombre' => $this->session->get('nombre'),
            'email' => $this->session->get('email'),
            'rol' => $this->session->get('rol')
        ];
    }

    protected function validateAjax()
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }

        if (!$this->session->get('isLoggedIn')) {
            return $this->response->setJSON(['error' => 'No autorizado', 'redirect' => '/auth/login']);
        }

        return null;
    }

    protected function jsonResponse($success = true, $message = '', $data = null)
    {
        $response = [
            'success' => $success,
            'message' => $message
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return $this->response->setJSON($response);
    }
}