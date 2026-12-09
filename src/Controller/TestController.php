<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\BookRepository;

final class TestController extends AbstractController
{
//     public function __construct(
//         private readonly BookRepository $bookRepository,
//     ) {
//         dd([
//     'total' => $bookRepository->countBooks(),
//     'reserved' => $bookRepository->countReservedBooks(),
//     'unreserved' => $bookRepository->countUnreservedBooks(),
//     'byCategory' => $bookRepository->countBooksByCategory(),
//     'top5' => $bookRepository->findTopReservedBooks(),
// ]);
//     }



    #[Route('/test', name: 'app_test')]
    public function index(): Response
    {
        return $this->render('test/index.html.twig', [
            'controller_name' => 'TestController',
        ]);
        
    }
    
}

