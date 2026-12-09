<?php

namespace App\Controller\Admin;

use App\Controller\Admin\BookCrudController;
use App\Controller\Admin\CategoryCrudController;
use App\Controller\Admin\UserCrudController;
use App\Service\StatisticsService;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly StatisticsService $statisticsService,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            'stats' => $this->statisticsService->getDashboardStats(),
        ]);
        // $url = $this->adminUrlGenerator
        // ->setController(CategoryCrudController::class)
        // ->generateUrl();
        // return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('EasyBook');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Catégories', 'fas fa-layer-group');
        yield MenuItem::linkTo(BookCrudController::class, 'Livres', 'fas fa-book');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fas fa-users');
        yield MenuItem::linkTo(ProfilIconCrudController::class, 'Image de profil', 'fas fa-image');
    }
}
