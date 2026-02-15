<?php

namespace App\Controller;

use App\Entity\IndividualVote;
use App\Entity\Scrutin;
use App\Form\ScrutinImportType;
use App\Repository\ActorRepository;
use App\Repository\ScrutinRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ScrutinController extends AbstractController
{
    #[Route('/assemblee', name: 'app_scrutin_index')]
    public function index(ScrutinRepository $scrutinRepo): Response
    {
        return $this->render('scrutin/index.html.twig', [
            'scrutins' => $scrutinRepo->findBy([], ['date' => 'DESC']),
        ]);
    }

    #[Route('/assemblee/vote/{id}', name: 'app_scrutin_show')]
    public function show(Scrutin $scrutin, EntityManagerInterface $em): Response
    {
        // On récupère les stats par groupe via une requête SQL DQL pour ne pas saturer la RAM
        $statsByGroup = $em->createQuery('
            SELECT p.acronym, p.colorCode, p.orientation, v.position, COUNT(v.id) as total
            FROM App\Entity\IndividualVote v
            JOIN v.actor a
            JOIN v.scrutin s
            JOIN App\Entity\Mandate m WITH m.actor = a
            JOIN m.politicalParty p
            WHERE s.id = :scrutinId AND m.isCurrent = true
            GROUP BY p.id, v.position
            ORDER BY p.positionIndex ASC
        ')
        ->setParameter('scrutinId', $scrutin->getId())
        ->getResult();

        // On transforme le résultat pour Twig (regroupement par Parti)
        $groupedResults = [];
        foreach ($statsByGroup as $row) {
            $acronym = $row['acronym'];
            if (!isset($groupedResults[$acronym])) {
                $groupedResults[$acronym] = [
                    'party' => $row,
                    'POUR' => 0, 'CONTRE' => 0, 'ABSTENTION' => 0
                ];
            }
            $groupedResults[$acronym][$row['position']] = $row['total'];
        }

        return $this->render('scrutin/show.html.twig', [
            'scrutin' => $scrutin,
            'groupedResults' => $groupedResults
        ]);
    }

    #[Route('/admin/scrutin/import', name: 'app_admin_scrutin_import')]
    public function import(Request $request, EntityManagerInterface $em, ActorRepository $actorRepo): Response
    {
        $form = $this->createForm(ScrutinImportType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $files = $form->get('scrutinFile')->getData(); 
            $count = 0;

            foreach ($files as $file) {
                try {
                    // 1. On lit l'UID avant de lancer le process pour vérifier le doublon
                    $content = json_decode(file_get_contents($file->getRealPath()), true);
                    $uid = $content['scrutin']['uid'] ?? null;

                    if ($uid) {
                        $existing = $em->getRepository(Scrutin::class)->findOneBy(['externalId' => $uid]);
                        if ($existing) {
                            // On passe au suivant sans erreur si déjà là
                            continue; 
                        }
                    }

                    // 2. On traite le fichier
                    $this->processJsonImport($file, $em, $actorRepo);
                    $count++;

                } catch (\Exception $e) {
                    // On affiche l'erreur mais on ne bloque pas la boucle
                    $this->addFlash('error', "Fichier ignoré : " . $e->getMessage());
                }
            }

            $this->addFlash('success', "$count nouveau(x) scrutin(s) importé(s) !");
            return $this->redirectToRoute('app_admin_scrutin_import');
        }

        return $this->render('admin/scrutin_import.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * TA LOGIQUE EXACTE (REPRISE À 100%)
     */
    private function processJsonImport($file, EntityManagerInterface $em, ActorRepository $actorRepo): string
    {
        $data = json_decode(file_get_contents($file->getRealPath()), true);
        $s = $data['scrutin'];

        $scrutin = new Scrutin();
        $scrutin->setExternalId($s['uid'])
                ->setNumber((int)$s['numero'])
                ->setTitle($s['titre'])
                ->setOfficialTitle($s['objet']['libelle'] ?? $s['titre'])
                ->setDate(new \DateTimeImmutable($s['dateScrutin']))
                ->setResult($s['sort']['code'])
                ->setTypeVote($s['typeVote']['libelleTypeVote'])
                ->setDemandeur($s['demandeur']['texte'] ?? null);

        $synthese = $s['syntheseVote'];
        $decompte = $synthese['decompte'];

        $scrutin->setTotalFor((int)($decompte['pour'] ?? 0))
                ->setTotalAgainst((int)($decompte['contre'] ?? 0))
                ->setTotalAbstain((int)($decompte['abstentions'] ?? 0));

        $suffrages = $synthese['suffragesExprimes'] 
                    ?? $decompte['suffragesExprimes'] 
                    ?? ($scrutin->getTotalFor() + $scrutin->getTotalAgainst());

        $scrutin->setSuffragesExprimes((int)$suffrages);
        
        $em->persist($scrutin);

        $groupes = $s['ventilationVotes']['organe']['groupes']['groupe'];

        foreach ($groupes as $g) {
            $decompteNominatif = $g['vote']['decompteNominatif'];
            
            $positions = [
                'POUR' => $decompteNominatif['pours']['votant'] ?? null,
                'CONTRE' => $decompteNominatif['contres']['votant'] ?? null,
                'ABSTENTION' => $decompteNominatif['abstentions']['votant'] ?? null,
            ];

            foreach ($positions as $label => $votants) {
                if (!$votants) continue;

                $votantsArray = isset($votants['acteurRef']) ? [$votants] : $votants;

                foreach ($votantsArray as $v) {
                    $paId = $v['acteurRef']; 
                    $actor = $actorRepo->findOneBy(['parliamentaryId' => $paId]);

                    if (!$actor) {
                        $shortId = str_replace('PA', '', $paId);
                        $actor = $actorRepo->findOneBy(['parliamentaryId' => $shortId]);
                    }

                    if ($actor) {
                        $vote = new IndividualVote();
                        $vote->setActor($actor)
                             ->setScrutin($scrutin)
                             ->setPosition($label);
                        $em->persist($vote);
                    }
                }
            }
        }

        $em->flush();
        return $s['uid'];
    }
}
