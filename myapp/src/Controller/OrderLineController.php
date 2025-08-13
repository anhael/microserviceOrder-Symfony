<?php

namespace App\Controller;

use App\Entity\OrderLine;
use App\Form\OrderLineType;
use App\Repository\OrderLineRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class OrderLineController extends AbstractController
{
    private $orderLineRepository;
    private $serializer;

    public function __construct(OrderLineRepository $orderLineRepository, SerializerInterface $serializer)
    {
        $this->orderLineRepository = $orderLineRepository;
        $this->serializer = $serializer;
    }

    #[Route('/order-line/{id<\d+>?}', name: 'order_line_list', methods: ['GET'])]
    public function getOrderLines($id)
    {
        $orderlines = $this->orderLineRepository->findAll();

        if ($id != null) {
            $orderlines = $this->orderLineRepository->find($id);
        }

        if ($orderlines == null) {
            return $this->json([
                "status" => 404,
                "errorMessage" => "Order Line not found."
            ]);
        }

        $orderlineList = $this->serializer->serialize($orderlines, 'json');

        return new JsonResponse($orderlineList, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/order-line', name: 'order_line_create', methods: ['POST'])]
    public function createOrderLine(Request $request): Response
    {
        $formData = $request->request->all();
        $orderLine = new OrderLine();
        $form = $this->createForm(OrderLineType::class, $orderLine);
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
        $this->orderLineRepository->save($orderLine, true);
        return $this->json([
            'successMessage' => 'Create orderLine with success.',
            'data' => $orderLine,
            'promoCodeId' => $orderLine->getId(),
            'status' => 200
        ]);
    }

    #[Route('/order-line/{id}', name: 'order_line_show', methods: ['GET'])]
    public function getOrderLine($id): Response
    {
        $orderLin = $this->orderLineRepository->find($id);
        $orderLine = $this->serializer->serialize($orderLin, 'json');

        return new JsonResponse($orderLine, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/order-line/{id}', name: 'order_line_edit', methods: ['PUT', 'PATCH'])]
    public function editOrderLine(Request $request, $id): Response
    {
        $formData = $request->request->all();
        $orderLine = $this->orderLineRepository->find($id);
        $form = $this->createForm(OrderLineType::class, $orderLine);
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
        $this->orderLineRepository->save($orderLine, true);
        return $this->json([
            'successMessage' => 'Update orderLine success.',
            'data' => $orderLine,
            'orderLineId' => $orderLine->getId(),
            'status' => 200
        ]);
    }

    #[Route('/order-line/{id}', name: 'order_line_delete', methods: ['DELETE'])]
    public function deleteOrderLine($id): Response
    {
        $orderLine = $this->orderLineRepository->find($id);
        if (!$orderLine) {
            return $this->json('No orderLine found for id' . $id, 404);
        }

        $this->orderLineRepository->remove($orderLine, true);

        return $this->json('Deleted a orderLine successfully with id ' . $id);
    }
}
