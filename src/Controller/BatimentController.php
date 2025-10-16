<?php

namespace App\Controller;

use App\Entity\Batiment;
use App\Form\AddEditBatimentType;
use App\Repository\BatimentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\FormulaireType; 





final class BatimentController extends AbstractController
{
    #[Route('/batiment', name: 'app_batiment')]
    public function index(): Response
    {
        return $this->render('batiment/index.html.twig', [
            'controller_name' => 'BatimentController',
        ]);
    }
#[Route('/batiment/list', name: 'app_batiment_list')]
public function list(BatimentRepository $batimentRepository): Response
{     
    $batiments = $batimentRepository->findAll();

    return $this->render('batiment/list.html.twig', [
        'batiments' => $batiments, 
    ]);
}

    #[Route('/batiment/add/{nom}', name: 'app_batiment_add')]
    public function addBatiment(Request $request, $nom, EntityManagerInterface $em){
    $batiment = new Batiment();
    $batiment->setNom($nom);
    $batiment->setNbetage(5);
    $batiment->setDateconstruction(new \DateTime('2020-01-01'));
    $batiment->setDisponible('Oui');
    $em->persist($batiment);
    $em->flush();
    dd($batiment);
}
    #[Route('/batiment/create', name:'app_batiment_create')]
public function createBatiment(Request $request, EntityManagerInterface $em){
    $batiment = new Batiment();
    $form = $this->createForm(FormulaireType::class, $batiment);
    $form->handleRequest($request);
    if($form->isSubmitted()){
        $em->persist($batiment);
        $em->flush();
        return $this->redirectToRoute('app_batiment_list');
    }
    return $this->render('batiment/form.html.twig', [
        "title" => "Create Batiment",
        "form" => $form
    ]);
}

#[Route('/batiment/delete/{id}', name:'app_batiment_delete')]
public function deleteBatiment($id, EntityManagerInterface $em, BatimentRepository $batimentRepository){
    $batiment = $batimentRepository->find($id);
    if (!$batiment) {
        throw $this->createNotFoundException('Batiment not found');
    }
    $em->remove($batiment);
    $em->flush();
    return $this->redirectToRoute('app_batiment_list');
}



#[Route('/batiment/update/{id}', name:'app_batiment_update')]
public function updateBatiment($id, Request $request, BatimentRepository $batimentRepository, EntityManagerInterface $em){
    $batiment = $batimentRepository->find($id);
    if (!$batiment) {
        throw $this->createNotFoundException('Batiment not found');
    }
    $form = $this->createForm(FormulaireType::class, $batiment);
    $form->handleRequest($request);
    if ($form->isSubmitted() && $form->isValid()) {
        $em->flush();
        return $this->redirectToRoute('app_batiment_list');
    }
    return $this->render('batiment/form.html.twig', [
        'title' => 'Update Batiment',
        'form' => $form->createView()
    ]);
}

#[Route('/batiment/details/{nom}', name:'app_batiment_details')]
public function detailsBatiment($nom, BatimentRepository $batimentRepository): Response {
    $batiment = $batimentRepository->findOneBy(['nom' => $nom]);
    if (!$batiment) {
        throw $this->createNotFoundException('Batiment not found');
    }
    return $this->render('batiment/details.html.twig', [
        'batiment' => $batiment
    ]);
}


}





