<?php
namespace App\Controller\Admin;

use App\Entity\Pelicula;
use App\Controller\Admin\PeliculaCrudController; // <-- 1. IMPORTA EL CONTROLADOR
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('LabSymfony1');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        // 2. USA EL CONTROLADOR EN LUGAR DE LA ENTIDAD
       yield MenuItem::linkTo(PeliculaCrudController::class, 'Peliculas', 'fas fa-list')
            ->setAction('index');
    }
}
