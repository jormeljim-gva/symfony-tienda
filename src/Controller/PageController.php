<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Service\TeamService;
use App\Service\ProductService;

class PageController extends AbstractController
{
    private $teamService;
    private $productsService;
    public function __construct(TeamService $teamService)
    {
        // Automáticamente, Symfony sirve estos dos servicios
        $this->teamService = $teamService;
        $this->productsService = $productsService;
    }
        
    #[Route('/', name: 'index')]
    public function index(): Response
    {
        $team = $this->teamService->getTeam();
        return $this->render('page/index.html.twig', compact('team'));
    }

    #[Route('/about', name: 'about')]
    public function about(): Response
    {
        $team = $this->teamService->getTeam();
        return $this->render('page/about.html.twig', compact('team'));
    }

    #[Route('/service', name: 'service')]
    public function service(): Response
    {
        return $this->render('page/service.html.twig');
    }

    #[Route('/price', name: 'price')]
    public function price(): Response
    {
        return $this->render('page/price.html.twig');
    }

    #[Route('/team', name: 'team')]
    public function team(): Response
    {
        return $this->render('page/team.html.twig');
    }

    #[Route('/testimonial', name: 'testimonial')]
    public function testimonial(): Response
    {
        return $this->render('page/testimonial.html.twig');
    }

    #[Route('/contact', name: 'contact')]
    public function contact(): Response
    {
        return $this->render('page/contact.html.twig');
    }

    #[Route('/product', name: 'product')]
    public function product(): Response
    {
        return $this->render('product/product.html.twig');
    }

    #[Route('/blog', name: 'blog')]
    public function blog(): Response
    {
        return $this->render('blog/blog.html.twig');
    }

    #[Route('/detail', name: 'detail')]
    public function detail(): Response
    {
        return $this->render('blog/detail.html.twig');
    }
}
