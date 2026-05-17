<?php

namespace App\Entity;

use App\Enum\EstadoUsuario;
use App\Enum\MetodoPago;
use App\Repository\UsuarioRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UsuarioRepository::class)]
class Usuario
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $passwordHash = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\Column]
    private ?\DateTime $fechaRegistro = null;

    #[ORM\Column(length: 100)]
    private ?string $metodoPagoEnmascarado = null;

    #[ORM\ManyToOne(inversedBy: 'usuario')]
    private ?Suscripcion $suscripcion = null;

    /**
     * @var Collection<int, ListaReproduccion>
     */
    #[ORM\OneToMany(targetEntity: ListaReproduccion::class, mappedBy: 'usuario')]
    private Collection $listaReproduccion;

    /**
     * @var Collection<int, Visionado>
     */
    #[ORM\OneToMany(targetEntity: Visionado::class, mappedBy: 'usuario')]
    private Collection $visionado;

    #[ORM\Column(enumType: EstadoUsuario::class)]
    private ?EstadoUsuario $estado = null;

    #[ORM\Column(enumType: MetodoPago::class)]
    private ?MetodoPago $metodoPagoTipo = null;

    public function __construct()
    {
        $this->listaReproduccion = new ArrayCollection();
        $this->visionado = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function setPasswordHash(string $passwordHash): static
    {
        $this->passwordHash = $passwordHash;

        return $this;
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

    public function getFechaRegistro(): ?\DateTime
    {
        return $this->fechaRegistro;
    }

    public function setFechaRegistro(\DateTime $fechaRegistro): static
    {
        $this->fechaRegistro = $fechaRegistro;

        return $this;
    }

    public function getMetodoPagoEnmascarado(): ?string
    {
        return $this->metodoPagoEnmascarado;
    }

    public function setMetodoPagoEnmascarado(string $metodoPagoEnmascarado): static
    {
        $this->metodoPagoEnmascarado = $metodoPagoEnmascarado;

        return $this;
    }

    public function getSuscripcion(): ?Suscripcion
    {
        return $this->suscripcion;
    }

    public function setSuscripcion(?Suscripcion $suscripcion): static
    {
        $this->suscripcion = $suscripcion;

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
            $listaReproduccion->setUsuario($this);
        }

        return $this;
    }

    public function removeListaReproduccion(ListaReproduccion $listaReproduccion): static
    {
        if ($this->listaReproduccion->removeElement($listaReproduccion)) {
            // set the owning side to null (unless already changed)
            if ($listaReproduccion->getUsuario() === $this) {
                $listaReproduccion->setUsuario(null);
            }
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
            $visionado->setUsuario($this);
        }

        return $this;
    }

    public function removeVisionado(Visionado $visionado): static
    {
        if ($this->visionado->removeElement($visionado)) {
            // set the owning side to null (unless already changed)
            if ($visionado->getUsuario() === $this) {
                $visionado->setUsuario(null);
            }
        }

        return $this;
    }

    public function getEstado(): ?EstadoUsuario
    {
        return $this->estado;
    }

    public function setEstado(EstadoUsuario $estado): static
    {
        $this->estado = $estado;

        return $this;
    }

    public function getMetodoPagoTipo(): ?MetodoPago
    {
        return $this->metodoPagoTipo;
    }

    public function setMetodoPagoTipo(MetodoPago $metodoPagoTipo): static
    {
        $this->metodoPagoTipo = $metodoPagoTipo;

        return $this;
    }
}
