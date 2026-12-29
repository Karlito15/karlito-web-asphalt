<?php

declare(strict_types=1);

namespace App\Controller\WWW\Garages;

use App\Entity\GarageApp;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route(
    path: '/{_locale<%app.supported_locales%>}/garage',
    name: 'app.garage.',
    requirements: ['id' => Requirement::DIGITS],
    options: ['expose' => false],
    methods: ['DELETE'],
    schemes: ['http', 'https'],
    format: 'html',
    utf8: true
)]
final class DeleteController extends AbstractGarageController
{
    #[Route(path: '/delete/{id}.html', name: 'delete', requirements: ['id' => Requirement::DIGITS], methods: ['POST'])]
    public function delete(Request $request, GarageApp $car): Response
    {
        if ($this->isCsrfTokenValid('delete'.$car->getId(), $request->getPayload()->getString('_token'))) {
            $this->manager->remove($car);
            $this->manager->flush();
        }

        return $this->returnRoute(self::PATHS['index']);
    }
}
