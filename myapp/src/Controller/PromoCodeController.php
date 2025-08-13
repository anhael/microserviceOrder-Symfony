<?php

namespace App\Controller;

use DateTimeImmutable;
use App\Entity\PromoCode;
use App\Form\PromoCodeType;
use App\Repository\PromoCodeRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class PromoCodeController extends AbstractController
{
    private $promoCodeRepository;
    private $serializer;

    public function __construct(PromoCodeRepository $promoCodeRepository, SerializerInterface $serializer)
    {
        $this->promoCodeRepository = $promoCodeRepository;
        $this->serializer = $serializer;
    }

    #[Route('/promo/code/{id<\d+>?}', name: 'promo_code_list', methods: ['GET'])]
    public function getPromoCodes($id)
    {
        $promoList = $this->promoCodeRepository->findAll();

        if ($id != null) {
            $promoList = $this->promoCodeRepository->find($id);
        }

        if ($promoList == null) {
            return $this->json([
                "status" => 404,
                "errorMessage" => "Promo code not found."
            ]);
        }

        $promocodeList = $this->serializer->serialize($promoList, 'json');

        return new JsonResponse($promocodeList, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/promo/code', name: 'promo_code_create', methods: ['POST'])]
    public function createPromoCode(Request $request): Response
    {
        $dateNow = new DateTimeImmutable();
        $formData = $request->request->all();
        $promoCode = new PromoCode();
        $form = $this->createForm(PromoCodeType::class, $promoCode);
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
                'errorsFields' => $fieldErrors,
                'status' => 404
            ]);
        }
        $promoCode->setCreateDate($dateNow);
        $promoCode->setWriteDate($dateNow);
        $this->promoCodeRepository->save($promoCode, true);
        return $this->json([
            'successMessage' => 'Create promoCode success.',
            'data' => $promoCode,
            'promoCodeId' => $promoCode->getId(),
            'status' => 200
        ]);
    }

    #[Route('promo/code/{id}', name: 'promo_code_show', methods: ['GET'])]
    public function getPromoCode($id): Response
    {
        $promocode = $this->promoCodeRepository->find($id);
        $promoCode = $this->serializer->serialize($promocode, 'json');

        return new JsonResponse($promoCode, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('promo/code/{id}', name: 'promo_code_edit', methods: ['PUT', 'PATCH'])]
    public function editPromoCode(Request $request, $id): Response
    {
        $dateNow = new DateTimeImmutable();
        $formData = $request->request->all();
        $promocode = $this->promoCodeRepository->find($id);
        $form = $this->createForm(PromoCodeType::class, $promocode);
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
        $promocode->setCreateDate($dateNow);
        $promocode->setWriteDate($dateNow);
        $this->promoCodeRepository->save($promocode, true);
        return $this->json([
            'successMessage' => 'Update promoCode success.',
            'data' => $promocode,
            'promoCodeId' => $promocode->getId(),
            'status' => 200
        ]);
    }

    #[Route('/promo/code/{id}', name: 'promo_code_delete', methods: ['DELETE'])]
    public function deletePromoCode($id): Response
    {
        $promocode = $this->promoCodeRepository->find($id);

        if (!$promocode) {
            return $this->json('No promocode found for id' . $id, 404);
        }

        $this->promoCodeRepository->remove($promocode, true);

        return $this->json('Deleted a promocode successfully with id ' . $id);
    }
    #[Route('/promo/codetest', name: 'promo_code_test', methods: ['POST'])]
    public function testPost(): Response
    {
        return $this->json([
            'successMessage' => 'connexion etablished.',
            'status' => 200
        ]);
    }
}
