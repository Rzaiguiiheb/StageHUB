<?php

namespace App\Controller;

use App\Entity\Company;
use App\Form\CompanyType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/companies')]
class CompanyController extends AbstractController
{
    #[Route('', name: 'company_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $companies = $em->getRepository(Company::class)->findBy([], ['name' => 'ASC']);

        return $this->render('company/index.html.twig', ['companies' => $companies]);
    }

    #[Route('/new', name: 'company_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $company = new Company();
        $form = $this->createForm(CompanyType::class, $company);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->storeLogo($form->get('logoFile')->getData(), $company);
            $em->persist($company);
            $em->flush();

            $this->addFlash('success', 'Company created.');

            return $this->redirectToRoute('company_show', ['id' => $company->getId()]);
        }

        return $this->render('company/form.html.twig', [
            'form' => $form,
            'title' => 'New company',
        ]);
    }

    #[Route('/{id<\d+>}', name: 'company_show', methods: ['GET'])]
    public function show(Company $company): Response
    {
        return $this->render('company/show.html.twig', ['company' => $company]);
    }

    #[Route('/{id<\d+>}/edit', name: 'company_edit', methods: ['GET', 'POST'])]
    public function edit(Company $company, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CompanyType::class, $company);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->storeLogo($form->get('logoFile')->getData(), $company);
            $em->flush();

            $this->addFlash('success', 'Company updated.');

            return $this->redirectToRoute('company_show', ['id' => $company->getId()]);
        }

        return $this->render('company/form.html.twig', [
            'form' => $form,
            'title' => 'Edit company',
            'company' => $company,
        ]);
    }

    #[Route('/{id<\d+>}/delete', name: 'company_delete', methods: ['POST'])]
    public function delete(Company $company, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete'.$company->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }

        $this->deleteLogoFile($company);
        $em->remove($company);
        $em->flush();

        $this->addFlash('success', 'Company deleted.');

        return $this->redirectToRoute('company_index');
    }

    /**
     * Saves an uploaded logo under public/uploads/companies/logos and records its path.
     * The previous logo file is removed when a new one replaces it.
     */
    private function storeLogo(?UploadedFile $file, Company $company): void
    {
        if ($file === null) {
            return;
        }

        $this->deleteLogoFile($company);

        $dir = $this->getParameter('upload_dir').'/companies/logos';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = bin2hex(random_bytes(8)).'.'.$file->guessExtension();
        $file->move($dir, $name);

        $company->setLogoPath('uploads/companies/logos/'.$name);
    }

    private function deleteLogoFile(Company $company): void
    {
        if ($company->getLogoPath() === null) {
            return;
        }

        $path = $this->getParameter('kernel.project_dir').'/public/'.$company->getLogoPath();
        if (is_file($path)) {
            unlink($path);
        }
    }
}
