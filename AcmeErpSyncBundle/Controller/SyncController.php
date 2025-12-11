<?php

namespace Acme\Bundle\ErpSyncBundle\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class SyncController extends Controller
{
    public function pullAction(Request $request)
    {
        try {
            $this->get('acme.erp_sync.service')->syncProducts();

            return new JsonResponse([
                'success' => true,
                'message' => 'Sync completed'
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
