<?php

namespace App\Repository;

use App\Entity\Projet;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Projet>
 */
class ProjetRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Projet::class);
    }

//    /**
//     * @return Projet[] Returns an array of Projet objects
//     */
//    public function findByExampleField($value): array
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->orderBy('p.id', 'ASC')
//            ->setMaxResults(10)
//            ->getQuery()
//            ->getResult()
//        ;
//    }

//    public function findOneBySomeField($value): ?Projet
//    {
//        return $this->createQueryBuilder('p')
//            ->andWhere('p.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }

    /**
     * Retourne un tableau associatif [YYYY-MM => count] pour les 12 derniers mois
     */
    public function countByMonthLastYear(): array
    {
        $date = (new \DateTime('-11 months'))->modify('first day of this month');
        $qb = $this->createQueryBuilder('p')
            ->where('p.created >= :date')
            ->setParameter('date', $date)
            ->orderBy('p.created', 'ASC');

        $projets = $qb->getQuery()->getResult();

        // Générer tous les mois sur 12 mois
        $period = new \DatePeriod(
            $date,
            new \DateInterval('P1M'),
            (new \DateTime('first day of next month'))
        );
        $data = [];
        foreach ($period as $dt) {
            $key = $dt->format('Y-m');
            $data[$key] = 0;
        }
        foreach ($projets as $projet) {
            /** @var \DateTime $created */
            $created = $projet->getCreated();
            if ($created) {
                $key = $created->format('Y-m');
                if (isset($data[$key])) {
                    $data[$key]++;
                }
            }
        }
        return $data;
    }
}
