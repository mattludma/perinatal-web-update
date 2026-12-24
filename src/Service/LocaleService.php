<?php
declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\Request;

class LocaleService
{
  /**
   * switch locale from en to cs and conversely.
   *
   * @param string $locale
   * @param Request $request
   *
   * @return string
   */
  public function switchLocale(
    string $locale,
    Request $request
  ): string
  {
    if ($locale !== 'en'  && $locale !== 'cs') {
      return 'cs';
    }

    // set local in session if it is not set
    if ($locale !== $request->getLocale()) {
      $request->getSession()->set('_locale', $locale);
    }

    return $locale;
  }
}
