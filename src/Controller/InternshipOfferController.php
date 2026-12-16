<?php

namespace App\Controller;

use App\Entity\InternshipOffer;
use App\Form\InternshipOfferType;
use App\Repository\InternshipOfferRepository;
use App\Repository\SkillRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/offers')]
class InternshipOfferController extends AbstractController
{
    private const PER_PAGE = 10;

    /** Public catalog: published offers only, with search, filters and pagination. */
    #[Route('', name: 'offer_index', methods: ['GET'])]
    public function index(Request $request, InternshipOfferRepository $offers, SkillRepository $skills): Response
    {
        $criteria = [
            'q' => trim((string) $request->query->get('q', '')),
            'skill' => $request->query->getInt('skill') ?: null,
            'city' => trim((string) $request->query->get('city', '')),
            'minWeeks' => $request->query->getInt('minWeeks') ?: null,
            'maxWeeks' => $request->query->getInt('maxWeeks') ?: null,
        ];

        $page = max(1, $request->query->getInt('page', 1));
        $paginator = $offers->findPublishedByFilters($criteria, $page, self::PER_PAGE);
        $pages = max(1, (int) ceil(count($paginator) / self::PER_PAGE));

        return $this->render('offer/index.html.twig', [
            'offers' => $paginator,
            'skills' => $skills->findAllOrderedByName(),
            'criteria' => $criteria,
            'page' => $page,
            'pages' => $pages,
        ]);
    }

    /** Management list for administrators and company representatives: all statuses. */
    #[Route('/manage', name: 'offer_manage', methods: ['GET'])]
    public function manage(InternshipOfferRepository $offers): Response
    {
        return $this->render('offer/manage.html.twig', [
            'offers' => $offers->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/new', name: 'offer_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $offer = new InternshipOffer();
        $form = $this->createForm(InternshipOfferType::class, $offer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($offer);
            $em->flush();

            $this->addFlash('success', 'Offer saved as draft. Publish it when you are ready.');

            return $this->redirectToRoute('offer_manage');
        }

        return $this->render('offer/form.html.twig', [
            'form' => $form,
            'title' => 'New internship offer',
        ]);
    }

    #[Route('/{id<\d+>}', name: 'offer_show', methods: ['GET'])]
    public function show(InternshipOffer $offer): Response
    {
        return $this->render('offer/show.html.twig', ['offer' => $offer]);
    }

    #[Route('/{id<\d+>}/edit', name: 'offer_edit', methods: ['GET', 'POST'])]
    public function edit(InternshipOffer $offer, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(InternshipOfferType::class, $offer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Offer updated.');

            return $this->redirectToRoute('offer_manage');
        }

        return $this->render('offer/form.html.twig', [
            'form' => $form,
            'title' => 'Edit internship offer',
        ]);
    }

    /** Publishing is refused unless the offer's company is verified. */
    #[Route('/{id<\d+>}/publish', name: 'offer_publish', methods: ['POST'])]
    public function publish(InternshipOffer $offer, Request $request, EntityManagerInterface $em): Response
    {
        $this->checkCsrf($offer, 'publish', $request);

        try {
            $offer->publish();
            $em->flush();
            $this->addFlash('success', 'Offer published.');
        } catch (\LogicException $e) {
            $this->addFlash('danger', $e->getMessage());
        }

        return $this->redirectToRoute('offer_manage');
    }

    #[Route('/{id<\d+>}/close', name: 'offer_close', methods: ['POST'])]
    public function close(InternshipOffer $offer, Request $request, EntityManagerInterface $em): Response
    {
        $this->checkCsrf($offer, 'close', $request);

        $offer->close();
        $em->flush();
        $this->addFlash('success', 'Offer closed.');

        return $this->redirectToRoute('offer_manage');
    }

    #[Route('/{id<\d+>}/delete', name: 'offer_delete', methods: ['POST'])]
    public function delete(InternshipOffer $offer, Request $request, EntityManagerInterface $em): Response
    {
        $this->checkCsrf($offer, 'delete', $request);

        $em->remove($offer);
        $em->flush();
        $this->addFlash('success', 'Offer deleted.');

        return $this->redirectToRoute('offer_manage');
    }

    private function checkCsrf(InternshipOffer $offer, string $action, Request $request): void
    {
        if (!$this->isCsrfTokenValid($action.$offer->getId(), $request->getPayload()->getString('_token'))) {
            throw $this->createAccessDeniedException('Invalid CSRF token.');
        }
    }
}
