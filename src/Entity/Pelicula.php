<?php

namespace App\Entity;

use App\Repository\PeliculaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PeliculaRepository::class)]
class Pelicula
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $titulo = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private ?int $duracionMin = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $fechaEstreno = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $pais = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $clasificacionEdad = null;

    #[ORM\Column(length: 255)]
    private ?string $portadaUrl = null;

    #[ORM\Column]
    private array $audios = [];

    #[ORM\Column(nullable: true)]
    private ?array $subtitulos = null;

    #[ORM\Column]
    private array $generos = [];

    #[ORM\Column(length: 255)]
    private ?string $rutaArchivo = null;

    #[ORM\Column(length: 20)]
    private ?string $formatoVideo = null;

    /**
     * @var Collection<int, Suscripcion>
     */
    #[ORM\ManyToMany(targetEntity: Suscripcion::class, mappedBy: 'pelicula')]
    private Collection $suscripcion;

    /**
     * @var Collection<int, ListaReproduccion>
     */
    #[ORM\ManyToMany(targetEntity: ListaReproduccion::class, mappedBy: 'pelicula')]
    private Collection $listaReproduccion;

    /**
     * @var Collection<int, Visionado>
     */
    #[ORM\OneToMany(targetEntity: Visionado::class, mappedBy: 'pelicula')]
    private Collection $visionado;

    public function __construct()
    {
        $this->suscripcion = new ArrayCollection();
        $this->listaReproduccion = new ArrayCollection();
        $this->visionado = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): static
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getDuracionMin(): ?int
    {
        return $this->duracionMin;
    }

    public function setDuracionMin(int $duracionMin): static
    {
        $this->duracionMin = $duracionMin;

        return $this;
    }

    public function getFechaEstreno(): ?\DateTime
    {
        return $this->fechaEstreno;
    }

    public function setFechaEstreno(\DateTime $fechaEstreno): static
    {
        $this->fechaEstreno = $fechaEstreno;

        return $this;
    }

    public function getPais(): ?string
    {
        return $this->pais;
    }

    public function setPais(?string $pais): static
    {
        $this->pais = $pais;

        return $this;
    }

    public function getClasificacionEdad(): ?string
    {
        return $this->clasificacionEdad;
    }

    public function setClasificacionEdad(?string $clasificacionEdad): static
    {
        $this->clasificacionEdad = $clasificacionEdad;

        return $this;
    }

    public function getPortadaUrl(): ?string
    {
        return $this->portadaUrl;
    }

    public function setPortadaUrl(string $portadaUrl): static
    {
        $this->portadaUrl = $portadaUrl;

        return $this;
    }

    public function getAudios(): array
    {
        return $this->audios;
    }

    public function setAudios(array $audios): static
    {
        $this->audios = $audios;

        return $this;
    }

    public function getSubtitulos(): ?array
    {
        return $this->subtitulos;
    }

    public function setSubtitulos(?array $subtitulos): static
    {
        $this->subtitulos = $subtitulos;

        return $this;
    }

    public function getGeneros(): array
    {
        return $this->generos;
    }

    public function setGeneros(array $generos): static
    {
        $this->generos = $generos;

        return $this;
    }

    public function getRutaArchivo(): ?string
    {
        return $this->rutaArchivo;
    }

    public function setRutaArchivo(string $rutaArchivo): static
    {
        $this->rutaArchivo = $rutaArchivo;

        return $this;
    }

    public function getFormatoVideo(): ?string
    {
        return $this->formatoVideo;
    }

    public function setFormatoVideo(string $formatoVideo): static
    {
        $this->formatoVideo = $formatoVideo;

        return $this;
    }

    /**
     * @return Collection<int, Suscripcion>
     */
    public function getSuscripcion(): Collection
    {
        return $this->suscripcion;
    }

    public function addSuscripcion(Suscripcion $suscripcion): static
    {
        if (!$this->suscripcion->contains($suscripcion)) {
            $this->suscripcion->add($suscripcion);
            $suscripcion->addPelicula($this);
        }

        return $this;
    }

    public function removeSuscripcion(Suscripcion $suscripcion): static
    {
        if ($this->suscripcion->removeElement($suscripcion)) {
            $suscripcion->removePelicula($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, ListaReproduccion>
     */
    public function getListaReproduccion(): Collection
    {
        return $this->listaReproduccion;
    }

    public function addListaReproduccion(ListaReproduccion $listaReproduccion): static
    {
        if (!$this->listaReproduccion->contains($listaReproduccion)) {
            $this->listaReproduccion->add($listaReproduccion);
            $listaReproduccion->addPelicula($this);
        }

        return $this;
    }

    public function removeListaReproduccion(ListaReproduccion $listaReproduccion): static
    {
        if ($this->listaReproduccion->removeElement($listaReproduccion)) {
            $listaReproduccion->removePelicula($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Visionado>
     */
    public function getVisionado(): Collection
    {
        return $this->visionado;
    }

    public function addVisionado(Visionado $visionado): static
    {
        if (!$this->visionado->contains($visionado)) {
            $this->visionado->add($visionado);
            $visionado->setPelicula($this);
        }

        return $this;
    }

    public function removeVisionado(Visionado $visionado): static
    {
        if ($this->visionado->removeElement($visionado)) {
            // set the owning side to null (unless already changed)
            if ($visionado->getPelicula() === $this) {
                $visionado->setPelicula(null);
            }
        }

        return $this;
    }
}
