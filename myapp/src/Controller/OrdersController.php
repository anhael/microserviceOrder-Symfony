<?php

namespace App\Controller;

use App\Entity\Orders;
use App\Form\OrdersType;
use App\Repository\OrdersRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class OrdersController extends AbstractController
{

    private $ordersRepository;
    private $serializer;

    public function __construct(OrdersRepository $ordersRepository, SerializerInterface $serializer)
    {
        $this->ordersRepository = $ordersRepository;
        $this->serializer = $serializer;
    }

    #[Route('/orders/{id<\d+>?}', name: 'orders_list', methods: ['GET'])]
    public function getOrders($id): Response
    {
        $ordersList = $this->ordersRepository->findAll();

        if ($id != null) {
            $ordersList = $this->ordersRepository->find($id);
        }

        if ($ordersList == null) {
            return $this->json([
                "status" => 404,
                "errorMessage" => "Order not found."
            ]);
        }

        $orderList = $this->serializer->serialize($ordersList, 'json');

        return new JsonResponse($orderList, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/orders', name: 'orders_create', methods: ['POST'])]
    public function createOrder(Request $request): Response
    {
        $formData = $request->request->all();
        $order = new Orders();
        $form = $this->createForm(OrdersType::class, $order);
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
        $this->ordersRepository->save($order, true);
        return $this->json([
            'successMessage' => 'Create order success.',
            'data' => $order,
            'promoCodeId' => $order->getId(),
            'status' => 200
        ]);
    }

    #[Route('/{id}', name: 'orders_show', methods: ['GET'])]
    public function getOrder($id): Response
    {
        $orderById = $this->ordersRepository->find($id);
        $order = $this->serializer->serialize($orderById, 'json');

        return new JsonResponse($order, JsonResponse::HTTP_OK, [], true);
    }

    #[Route('/orders/{id}', name: 'orders_edit', methods: ['PUT', 'PATCH'])]
    public function editOrder(Request $request, $id): Response
    {
        $formData = $request->request->all();
        $order = $this->ordersRepository->find($id);
        $form = $this->createForm(OrdersType::class, $order);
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
        $this->ordersRepository->save($order, true);
        return $this->json([
            'successMessage' => 'Create order with success.',
            'data' => $order,
            'promoCodeId' => $order->getId(),
            'status' => 200
        ]);
    }

    #[Route('orders/{id}', name: 'orders_delete', methods: ['DELETE'])]
    public function deleteOrder($id): Response
    {
        $order = $this->ordersRepository->find($id);

        if (!$order) {
            return $this->json('No promocode found for id' . $id, 404);
        }

        $this->ordersRepository->remove($order, true);

        return $this->json('Deleted a promocode successfully with id ' . $id);
    }
}
