<?php

namespace App\Entity;

use App\Repository\CommentaireRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CommentaireRepository::class)]
class Commentaire
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $contenu = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $datePublication = null;
//relation commentaire user manytoone ya3ni user wa7d yajm ya3ml barcha cmtrs |set null ya3ni itha user tfas5 el cmtr yab9a
    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(name: 'user_id', nullable: true, onDelete: 'SET NULL')]
    private ?User $user = null;
//relation commentaire question manytoone ya3ni question wa7d yajm fyh barcha cmtrs |nullable false ya3ni question_id lazm ykoun mawjoud 5tr cmntr lazm tab3 l question|cascade ytha question tfase5  tous les cmntrs lies ytfas5ou auto
    #[ORM\ManyToOne(inversedBy: 'commentaires')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Question $question = null;

    //date tt7at auto mch l user yktbha 
    public function __construct() { $this->datePublication = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getContenu(): ?string { return $this->contenu; }
    public function setContenu(string $contenu): static { $this->contenu = $contenu; return $this; }
    public function getDatePublication(): ?\DateTimeImmutable { return $this->datePublication; }
    public function setDatePublication(\DateTimeImmutable $datePublication): static { $this->datePublication = $datePublication; return $this; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }
    public function getQuestion(): ?Question { return $this->question; }
    public function setQuestion(?Question $question): static { $this->question = $question; return $this; }
}
