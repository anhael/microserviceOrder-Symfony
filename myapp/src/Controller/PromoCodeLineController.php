<?php

namespace App\Controller;

use App\Entity\PromoCodeLine;
use App\Form\PromoCodeLineType;
use App\Repository\PromoCodeLineRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class PromoCodeLineController extends AbstractController
{
    private $promoCodeLineRepository;
    private $serializer;

    public function __construct(PromoCodeLineRepository $promoCodeLineRepository, SerializerInterface $serializer)
    {
        $this->promoCodeLineRepository = $promoCodeLineRepository;
        $this->serializer = $serializer;
    }

    #[Route('/promocode/line/{id<\d+>?}', name: 'promo_code_line_list', methods: ['GET'])]
    public function getPromoCodeLines($id)
    {
        $promoLineList = $this->promoCodeLineRepository->findAll();

        if ($id != null) {
            $promoLineList = $this->promoCodeLineRepository->find($id);
        }

        if ($promoLineList == null) {
            return $this->json([
                "status" => 404,
                "errorMessage" => "Promocode line not found."
            ]);
        }

        $promocodeLineList = $this->serializer->serialize($promoLineList, 'json');

        return new JsonResponse($promocodeLineList, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/promocode/line', name: 'promo_code_line_create', methods: ['POST'])]
    public function createPromoCodeLine(Request $request): Response
    {
        $formData = $request->request->all();
        $promoCodeLine = new PromoCodeLine();
        $form = $this->createForm(PromoCodeLineType::class, $promoCodeLine);
        $form->submit($formData);

        if (!($form->isSubmitted() && $form->isValid())) {
            $errors = $form->getErrors(true, true);
            $fieldErrors = [];
            foreach ($errors as $error) {
                $field = $error->getOrigin()->getName(); // Obtenez le nom du champ associé à l'erreur
                $message = $error->getMessage();
                $fieldErrors[$field][] = $message;
            }
            return $this->json([
                'errors' => $fieldErrors
            ], JsonResponse::HTTP_BAD_REQUEST);
        }
        $this->promoCodeLineRepository->save($promoCodeLine, true);
        return $this->json([
            'successMessage' => 'Create promo code line success.',
            'data' => $promoCodeLine,
            'promoCodeId' => $promoCodeLine->getId(),
            'status' => 200
        ]);
    }

    #[Route('/promocode/line/{id}', name: 'promo_code_line_show', methods: ['GET'])]
    public function getPromoCodeLine($id): Response
    {
        $promoLineList = $this->promoCodeLineRepository->find($id);
        $promocodeLineList = $this->serializer->serialize($promoLineList, 'json');

        return new JsonResponse($promocodeLineList, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/promocode/line/{id}/', name: 'promo_code_line_edit', methods: ['PUT', 'PATCH'])]
    public function editPromoCodeLine($id, Request $request): Response
    {
        $formData = $request->request->all();
        $promocodeLine = $this->promoCodeLineRepository->find($id);
        $form = $this->createForm(PromoCodeLineType::class, $promocodeLine);
        $form->submit($formData);

        if (!($form->isSubmitted() && $form->isValid())) {
            $errors = $form->getErrors(true, true);
            $fieldErrors = [];
            foreach ($errors as $error) {
                $field = $error->getOrigin()->getName(); // Obtenez le nom du champ associé à l'erreur
                $message = $error->getMessage();
                $fieldErrors[$field][] = $message;
            }
            return $this->json([
                'errors' => $fieldErrors
            ], JsonResponse::HTTP_BAD_REQUEST);
        }
        $this->promoCodeLineRepository->save($promocodeLine, true);
        return $this->json([
            'successMessage' => 'Update promocode Line with.',
            'data' => $promocodeLine,
            'promoCodeId' => $promocodeLine->getId(),
            'status' => 200
        ]);
    }

    #[Route('/promocode/line/{id}', name: 'app_promo_code_line_delete', methods: ['DELETE'])]
    public function deletePromoCodeLine($id): Response
    {
        $promocodeLine = $this->promoCodeLineRepository->find($id);

        if (!$promocodeLine) {
            return $this->json('No promocodeLine found for id' . $id, 404);
        }

        $this->promoCodeLineRepository->remove($promocodeLine, true);

        return $this->json('Deleted a promocode successfully with id ' . $id);
    }
}
