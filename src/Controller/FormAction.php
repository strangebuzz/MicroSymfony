<?php

declare(strict_types=1);

namespace App\Controller;

use App\Dto\Form\Type\RegisterFormDto;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * @see FormActionTest
 */
final class FormAction extends AbstractController
{
    /**
     * A simple form.
     */
    #[Route(path: '/form', name: self::class, methods: ['GET', 'POST'])]
    public function __invoke(Request $request): Response
    {
        $dto = new RegisterFormDto();
        // RegisterFormDto is both the data class and the form type (#[AsFormType])
        // @phpstan-ignore argument.type (the phpstan-symfony stubs don't support #[AsFormType] yet)
        $form = $this->createForm(RegisterFormDto::class, $dto)->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var RegisterFormDto $dto */
            // just for the example, the DTO has already been updated at this point
            $dto = $form->getData();
        }

        return $this->render(self::class.'.html.twig', [
            'form' => $form,
            'dto' => $dto,
        ]);
    }
}
