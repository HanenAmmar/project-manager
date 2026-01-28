<?php

namespace App\Entity;

use App\Repository\ProjectRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $filename = null;

    #[ORM\Column]
    private ?int $tasks = null;

    #[ORM\Column(length: 50)]
    private ?string $status = null;

    #[ORM\Column(type: 'text')]
    private ?string $description = null;

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): self {
        $this->title = $title;
        return $this;
    }

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): self {
        $this->image = $image;
        return $this;
    }

    public function getFilename(): ?string { return $this->filename; }
    public function setFilename(?string $filename): self {
        $this->filename = $filename;
        return $this;
    }

    public function getTasks(): ?int { return $this->tasks; }
    public function setTasks(int $tasks): self {
        $this->tasks = $tasks;
        return $this;
    }

    public function getStatus(): ?string { return $this->status; }
    public function setStatus(string $status): self {
        $this->status = $status;
        return $this;
    }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): self {
        $this->description = $description;
        return $this;
    }
}
