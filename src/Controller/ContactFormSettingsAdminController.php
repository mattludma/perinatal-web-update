<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\GlobalSettingsService;
use Sonata\AdminBundle\Controller\CRUDController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ContactFormSettingsAdminController extends CRUDController
{
  private $globalSettingsService;

  public function __construct(GlobalSettingsService $globalSettingsService)
  {
    $this->globalSettingsService = $globalSettingsService;
  }

  public function listAction(Request $request): Response
  {
    $settings = $this->globalSettingsService->getSettings();

    return $this->redirect($this->admin->generateUrl('edit', array('id' => $settings->getId())));
  }
}
