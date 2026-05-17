<?php

namespace App\Entity;

use App\Repository\ListaReproduccionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ListaReproduccionRepository::class)]
class ListaReproduccion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private ?\DateTime $fechaCreacion = null;

    #[ORM\ManyToOne(inversedBy: 'listaReproduccion')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Usuario $usuario = null;

    /**
     * @var Collection<int, Pelicula>
     */
    #[ORM\ManyToMany(targetEntity: Pelicula::class, inversedBy: 'listaReproduccion')]
    private Collection $pelicula;

    /**
     * @var Collection<int, Visionado>
     */
    #[ORM\OneToMany(targetEntity: Visionado::class, mappedBy: 'listaReproduccion')]
    private Collection $visionado;

    public function __construct()
    {
        $this->pelicula = new ArrayCollection();
        $this->visionado = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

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

    public function getFechaCreacion(): ?\DateTime
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion(\DateTime $fechaCreacion): static
    {
        $this->fechaCreacion = $fechaCreacion;

        return $this;
    }

    public function getUsuario(): ?Usuario
    {
        return $this->usuario;
    }

    public function setUsuario(?Usuario $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }

    /**
     * @return Collection<int, Pelicula>
     */
    public function getPelicula(): Collection
    {
        return $this->pelicula;
    }

    public function addPelicula(Pelicula $pelicula): static
    {
        if (!$this->pelicula->contains($pelicula)) {
            $this->pelicula->add($pelicula);
        }

        return $this;
    }

    public function removePelicula(Pelicula $pelicula): static
    {
        $this->pelicula->removeElement($pelicula);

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
            $visionado->setListaReproduccion($this);
        }

        return $this;
    }

    public function removeVisionado(Visionado $visionado): static
    {
        if ($this->visionado->removeElement($visionado)) {
            // set the owning side to null (unless already changed)
            if ($visionado->getListaReproduccion() === $this) {
                $visionado->setListaReproduccion(null);
            }
        }

        return $this;
    }
}
