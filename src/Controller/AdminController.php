<?php

namespace App\Controller;

use App\Entity\Actor;
use App\Entity\Mandate;
use App\Entity\PoliticalParty;
use App\Form\ImportType;
use App\Repository\ActorRepository;
use App\Repository\PoliticalPartyRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\SluggerInterface;

final class AdminController extends AbstractController
{
    #[Route('/admin/import', name: 'app_admin_import')]
    public function import(
        Request $request, 
        EntityManagerInterface $em, 
        ActorRepository $actorRepo, 
        PoliticalPartyRepository $partyRepo,
        SluggerInterface $slugger
    ): Response {
        $form = $this->createForm(ImportType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('file')->getData();
            $handle = fopen($file->getRealPath(), 'r');

            // Tableau enrichi avec les organeRef officiels (Législature 17)
            $partyStyles = [
                'GDR'     => ['color' => '#B51D24', 'orient' => 'GAUCHE', 'index' => 1,  'ref' => 'PO840026'],
                'LFI-NFP' => ['color' => '#E2001A', 'orient' => 'GAUCHE', 'index' => 2,  'ref' => 'PO840044'],
                'ECO'     => ['color' => '#23C121', 'orient' => 'GAUCHE', 'index' => 3,  'ref' => 'PO840032'],
                'SOC'     => ['color' => '#FF0000', 'orient' => 'GAUCHE', 'index' => 4,  'ref' => 'PO840062'],
                'LIOT'    => ['color' => '#F5B000', 'orient' => 'CENTRE', 'index' => 5,  'ref' => 'PO840038'],
                'Dem'     => ['color' => '#FF9900', 'orient' => 'CENTRE', 'index' => 6,  'ref' => 'PO840010'],
                'EPR'     => ['color' => '#FFD700', 'orient' => 'CENTRE', 'index' => 7,  'ref' => 'PO840056'],
                'HOR'     => ['color' => '#0080C0', 'orient' => 'CENTRE', 'index' => 8,  'ref' => 'PO840066'],
                'DR'      => ['color' => '#0066CC', 'orient' => 'DROITE', 'index' => 9,  'ref' => 'PO840021'],
                'UDR'     => ['color' => '#012E66', 'orient' => 'EXTRÊME-DROITE', 'index' => 10, 'ref' => 'PO840050'],
                'RN'      => ['color' => '#0D2039', 'orient' => 'EXTRÊME-DROITE', 'index' => 11, 'ref' => 'PO840015'],
                'NI'      => ['color' => '#999999', 'orient' => 'NON-INSCRITS', 'index' => 12, 'ref' => 'PO723569'],
            ];

            fgetcsv($handle, 0, ';');

            $count = 0;
            while (($data = fgetcsv($handle, 0, ';')) !== FALSE) {
                $data = array_map(fn($v) => mb_convert_encoding($v, 'UTF-8', 'Windows-1252'), $data);

                if (empty($data[0]) || count($data) < 9) continue;
                
                // Préfixe PA automatique si absent (pour la liaison avec les scrutins JSON)
                $idAn = (str_starts_with($data[0], 'PA')) ? $data[0] : 'PA' . $data[0];
                
                $firstName = $data[1];
                $lastName = $data[2];
                $region = $data[3];
                $dept = $data[4];
                $circonscription = $data[5];
                $profession = $data[6];
                $partyName = $data[7];
                $partyAcronym = $data[8];

                // 1. Gestion du Parti
                $party = $partyRepo->findOneBy(['acronym' => $partyAcronym]);
                if (!$party) {
                    $style = $partyStyles[$partyAcronym] ?? ['color' => '#CCCCCC', 'orient' => 'AUTRE', 'index' => 99, 'ref' => null];
                    
                    $party = new PoliticalParty();
                    $party->setName($partyName)
                        ->setAcronym($partyAcronym)
                        ->setColorCode($style['color'])
                        ->setOrientation($style['orient']);
                    
                    // On peuple le fameux organeRef
                    if (method_exists($party, 'setOrganeRef')) {
                        $party->setOrganeRef($style['ref']);
                    }

                    if (method_exists($party, 'setPositionIndex')) {
                        $party->setPositionIndex($style['index']);
                    }

                    $em->persist($party);
                    $em->flush(); 
                }

                // 2. Gestion de l'Acteur
                $actor = $actorRepo->findOneBy(['parliamentaryId' => $idAn]) ?? new Actor();
                $actor->setParliamentaryId($idAn)
                    ->setFirstName($firstName)
                    ->setLastName($lastName)
                    ->setSlug($slugger->slug($firstName.' '.$lastName)->lower())
                    ->setPhoto("https://www.assemblee-nationale.fr/static/tribun/photos/$idAn.jpg")
                    ->setBiography("Profession : $profession | Département : $dept ($region)");

                $em->persist($actor);

                // 3. Gestion du Mandat
                $currentMandate = null;
                foreach ($actor->getMandates() as $m) {
                    $isCurrentMethod = method_exists($m, 'isIsCurrent') ? 'isIsCurrent' : 'isCurrent';
                    if ($m->$isCurrentMethod()) { 
                        $currentMandate = $m; 
                        break; 
                    }
                }

                if (!$currentMandate) {
                    $currentMandate = new Mandate();
                    $currentMandate->setActor($actor)
                                ->setIsCurrent(true)
                                ->setType('DEPUTE')
                                ->setStartDate(new \DateTimeImmutable('2024-07-07'));
                    $em->persist($currentMandate);
                }

                $currentMandate->setPoliticalParty($party);
                
                if (method_exists($currentMandate, 'setCirconscription')) {
                    $currentMandate->setCirconscription($circonscription);
                }

                $count++;
            }

            fclose($handle);
            $em->flush();
            $this->addFlash('success', "$count députés et leurs partis (avec organeRef) traités !");
            
            return $this->redirectToRoute('app_scrutin_index'); // Redirection vers les votes
        }

        return $this->render('admin/import.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}