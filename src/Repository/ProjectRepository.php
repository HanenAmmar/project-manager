<?php

namespace App\Repository;

use App\Entity\Project;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Project::class);
    }

    public function filterProjects(?string $title, ?string $status, ?string $filename)
    {
        $qb = $this->createQueryBuilder('p');

        if ($title) {
            $qb->andWhere('p.title LIKE :title')
               ->setParameter('title', '%'.$title.'%');
        }

        if ($status) {
            $qb->andWhere('p.status = :status')
               ->setParameter('status', $status);
        }

        if ($filename) {
            $qb->andWhere('p.filename LIKE :filename')
               ->setParameter('filename', '%'.$filename.'%');
        }

        return $qb->orderBy('p.id', 'DESC')->getQuery()->getResult();
    }

    public function filterProjectsQuery(?string $title, ?string $status, ?string $filename)
{
    $qb = $this->createQueryBuilder('p');

    if ($title) {
        $qb->andWhere('p.title LIKE :title')
           ->setParameter('title', '%'.$title.'%');
    }

    if ($status) {
        $qb->andWhere('p.status = :status')
           ->setParameter('status', $status);
    }

    if ($filename) {
        $qb->andWhere('p.filename LIKE :filename')
           ->setParameter('filename', '%'.$filename.'%');
    }

    return $qb->orderBy('p.id', 'DESC')->getQuery();
}

}
