<?php

namespace App\Entity;

use App\Enum\EstadoSuscripcion;
use App\Enum\TipoPlan;
use App\Repository\SuscripcionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SuscripcionRepository::class)]
class Suscripcion
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $fechaInicio = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $fechaFin = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 5, scale: 2)]
    private ?string $precioMensual = null;

    /**
     * @var Collection<int, Usuario>
     */
    #[ORM\OneToMany(targetEntity: Usuario::class, mappedBy: 'suscripcion')]
    private Collection $usuario;

    /**
     * @var Collection<int, Pelicula>
     */
    #[ORM\ManyToMany(targetEntity: Pelicula::class, inversedBy: 'suscripcion')]
    private Collection $pelicula;

    #[ORM\Column(enumType: TipoPlan::class)]
    private ?TipoPlan $tipoPlan = null;

    #[ORM\Column(enumType: EstadoSuscripcion::class)]
    private ?EstadoSuscripcion $estado = null;

    public function __construct()
    {
        $this->usuario = new ArrayCollection();
        $this->pelicula = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFechaInicio(): ?\DateTime
    {
        return $this->fechaInicio;
    }

    public function setFechaInicio(\DateTime $fechaInicio): static
    {
        $this->fechaInicio = $fechaInicio;

        return $this;
    }

    public function getFechaFin(): ?\DateTime
    {
        return $this->fechaFin;
    }

    public function setFechaFin(?\DateTime $fechaFin): static
    {
        $this->fechaFin = $fechaFin;

        return $this;
    }

    public function getPrecioMensual(): ?string
    {
        return $this->precioMensual;
    }

    public function setPrecioMensual(string $precioMensual): static
    {
        $this->precioMensual = $precioMensual;

        return $this;
    }

    /**
     * @return Collection<int, Usuario>
     */
    public function getUsuario(): Collection
    {
        return $this->usuario;
    }

    public function addUsuario(Usuario $usuario): static
    {
        if (!$this->usuario->contains($usuario)) {
            $this->usuario->add($usuario);
            $usuario->setSuscripcion($this);
        }

        return $this;
    }

    public function removeUsuario(Usuario $usuario): static
    {
        if ($this->usuario->removeElement($usuario)) {
            // set the owning side to null (unless already changed)
            if ($usuario->getSuscripcion() === $this) {
                $usuario->setSuscripcion(null);
            }
        }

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

    public function getTipoPlan(): ?TipoPlan
    {
        return $this->tipoPlan;
    }

    public function setTipoPlan(TipoPlan $tipoPlan): static
    {
        $this->tipoPlan = $tipoPlan;

        return $this;
    }

    public function getEstado(): ?EstadoSuscripcion
    {
        return $this->estado;
    }

    public function setEstado(EstadoSuscripcion $estado): static
    {
        $this->estado = $estado;

        return $this;
    }
}
