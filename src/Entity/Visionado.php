<?php

namespace App\Entity;

use App\Enum\OrigenVisionado;
use App\Repository\VisionadoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VisionadoRepository::class)]
class Visionado
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $fecha = null;

    #[ORM\Column]
    private ?bool $terminada = null;

    #[ORM\Column]
    private ?int $marcaTiempoMin = null;

    #[ORM\Column(nullable: true)]
    private ?int $valoracion = null;

    #[ORM\ManyToOne(inversedBy: 'visionado')]
    private ?Pelicula $pelicula = null;

    #[ORM\ManyToOne(inversedBy: 'visionado')]
    private ?ListaReproduccion $listaReproduccion = null;

    #[ORM\ManyToOne(inversedBy: 'visionado')]
    private ?Usuario $usuario = null;

    #[ORM\Column(enumType: OrigenVisionado::class)]
    private ?OrigenVisionado $origen = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFecha(): ?\DateTime
    {
        return $this->fecha;
    }

    public function setFecha(\DateTime $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }

    public function isTerminada(): ?bool
    {
        return $this->terminada;
    }

    public function setTerminada(bool $terminada): static
    {
        $this->terminada = $terminada;

        return $this;
    }

    public function getMarcaTiempoMin(): ?int
    {
        return $this->marcaTiempoMin;
    }

    public function setMarcaTiempoMin(int $marcaTiempoMin): static
    {
        $this->marcaTiempoMin = $marcaTiempoMin;

        return $this;
    }

    public function getValoracion(): ?int
    {
        return $this->valoracion;
    }

    public function setValoracion(?int $valoracion): static
    {
        $this->valoracion = $valoracion;

        return $this;
    }

    public function getPelicula(): ?Pelicula
    {
        return $this->pelicula;
    }

    public function setPelicula(?Pelicula $pelicula): static
    {
        $this->pelicula = $pelicula;

        return $this;
    }

    public function getListaReproduccion(): ?ListaReproduccion
    {
        return $this->listaReproduccion;
    }

    public function setListaReproduccion(?ListaReproduccion $listaReproduccion): static
    {
        $this->listaReproduccion = $listaReproduccion;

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

    public function getOrigen(): ?OrigenVisionado
    {
        return $this->origen;
    }

    public function setOrigen(OrigenVisionado $origen): static
    {
        $this->origen = $origen;

        return $this;
    }
}
