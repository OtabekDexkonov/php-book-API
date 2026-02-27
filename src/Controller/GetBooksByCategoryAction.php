<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class GetBooksByCategoryAction extends AbstractController
{
    public function __invoke(Request $request, BookRepository $bookRepository): array
    {
        // TODO: Implement __invoke() method.
        $categoryId = $request->query->get('categoryId');

        if (!$categoryId) {
            throw new BadRequestHttpException("Kategory id'si kiritilishi shart !");
        }

        return $bookRepository->findBy(['category' => (int)$categoryId]);
    }
}
