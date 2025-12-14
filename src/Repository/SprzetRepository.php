<?php
namespace App\Repository;

use App\Entity\Sprzet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class SprzetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sprzet::class);
    }

    public function szukaj(string $txt): array
    {
        return $this->createQueryBuilder('s')
            ->andWhere('s.naz LIKE :val OR s.ser LIKE :val')
            ->setParameter('val', '%'.$txt.'%')
            ->orderBy('s.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}