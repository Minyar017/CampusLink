<?php

namespace App\Entity;

use App\Repository\FavoriRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FavoriRepository::class)]
#[ORM\UniqueConstraint(//ya3ni fel bd lazm combin(user_id w ressource_id) unique
    name: 'uniq_favori_user_ressource',
    columns: ['user_id', 'ressource_id']
)]//bch tt7atch ressource martyn f favori
class Favori
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $dateAjout = null;

    //relation favori user |user wa7d ynjm andou barcha favoris
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_id', nullable: false, onDelete: 'CASCADE')]
    //nullable ya3ni kol favori lazm ykoun 3andou user w cascade ytha user tfasa5 ses favoris ytfas5ou
    private ?User $user = null;
//w hethy relation favori bel ressource kol favori marbouta b ressource
    #[ORM\ManyToOne(targetEntity: Ressource::class)]
    #[ORM\JoinColumn(name: 'ressource_id', nullable: false, onDelete: 'CASCADE')]
    private ?Ressource $ressource = null;

    //date dajout de favori auto
    public function __construct()
    {
        $this->dateAjout = new \DateTimeImmutable();
    }

    //hethom getters setters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDateAjout(): ?\DateTimeImmutable
    {
        return $this->dateAjout;
    }

    public function setDateAjout(\DateTimeImmutable $dateAjout): static
    {
        $this->dateAjout = $dateAjout;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getRessource(): ?Ressource
    {
        return $this->ressource;
    }

    public function setRessource(Ressource $ressource): static
    {
        $this->ressource = $ressource;

        return $this;
    }
}