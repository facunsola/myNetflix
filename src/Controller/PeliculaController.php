<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use App\Repository\PeliculaRepository;
use Symfony\Component\HttpFoundation\Request;
use App\Entity\Pelicula;
use App\Controller\Admin\PeliculaCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;

class PeliculaController extends AbstractController
{
   #[Route('/reproductor', name: 'app_reproductor')]
   public function index(PeliculaRepository $peliculaRepository, Request $request, AdminUrlGenerator $adminUrlGenerator): Response
    {

        $urlCrear = $adminUrlGenerator
            ->setController(PeliculaCrudController::class)
            ->setAction(Action::NEW)
            ->generateUrl();

        // 1. Capturamos lo que el usuario envía en la URL
        $genero = $request->query->get('genero');

        // 2. Si hay un género escrito, filtramos. 
        if ($genero) {
            $peliculas = $peliculaRepository->findByGenero($genero);
        } else {
            $peliculas = $peliculaRepository->findAll();
        }

        return $this->render('pelicula/reproductor.html.twig', [
            'peliculas' => $peliculas,
            'genero_buscado' => $genero,
            'url_crear' => $urlCrear
        ]);
    }
    #[Route('/reproductor/ver/{id}', name: 'app_ver_pelicula')]
    public function verPelicula(Pelicula $pelicula): Response
    {
        // Al pasarle 'Pelicula $pelicula' y el '{id}' en la ruta,
        // Symfony busca automáticamente la película en la base de datos por ti.
        return $this->render('pelicula/ver_pelicula.html.twig', [
            'pelicula' => $pelicula,
        ]);
    }

    // Ruta para servir el vídeo (equivalente a /cancion/{songName}/play del PDF)
    #[Route('/pelicula/{nombreArchivo}/play', name: 'play_pelicula', methods: ['GET'])]
    public function playVideo(string $nombreArchivo): Response
    {
        // Tu archivo se guarda en la carpeta public/uploads/videos (gracias a EasyAdmin)
        $videoDirectory = $this->getParameter('kernel.project_dir') . '/public/uploads/videos/';
        $filePath = $videoDirectory . $nombreArchivo;

        if (!file_exists($filePath)) {
            return new Response('Archivo de vídeo no encontrado', 404);
        }

        return new BinaryFileResponse($filePath);
    }
}
