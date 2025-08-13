<?php

namespace App\Grpc\Services;

use Orderline\Orderlines;
use DateTimeImmutable;
use Orderline\CreateRequest;
use Orderline\DeleteRequest;
use Orderline\UpdateRequest;
use Orderline\CreateResponse;
use Orderline\DeleteResponse;
use Orderline\OrderlineQuery;
use Orderline\UpdateResponse;
use Orderline\OrderlineResponse;
use Orderline\OrderlineInterface;
use Doctrine\ORM\EntityManagerInterface;
use Spiral\RoadRunner\GRPC\ContextInterface;
use App\Entity\OrderLine as EntityOrderlines;
use App\Entity\Orders;

class OrderlineService implements OrderlineInterface
{
    private $em;

    public function __construct(EntityManagerInterface $doctrine)
    {
        $this->em = $doctrine;
    }

    public function getOrderlines(ContextInterface $ctx, OrderlineQuery $in): OrderlineResponse
    {
        $id = $in->getId();

        $orderlineList = [];

        if ($id != null) {
            $result = $this->em->getRepository(EntityOrderlines::class)->find($id);

            if ($result !== null) {
                $orderlineList[] = new Orderlines([
                    'id' => $result->getId(),
                    'order_id' => $result->getOrders()->getId(),
                    'event_id' => $result->getEventId(),
                    'is_admission' => $result->isIsAdmission(),
                    'ticket_type_id' => $result->getTicketTypeId(),
                    'qty' => $result->getQty(),
                    'create_date' => $result->getCreateDate()->format('Y-m-d H:i:s'),
                    'write_date' => $result->getWriteDate()->format('Y-m-d H:i:s'),
                    'create_uid' => $result->getCreateUid(),
                    'write_uid' => $result->getWriteUid(),
                    'price_unit' => $result->getPriceUnit(),
                    'price_reduce' => $result->getPriceReduce(),
                    'price_sub_total' => $result->getPriceSubTotal(),
                    'discount' => $result->getDiscount(),
                    'section' => $result->getSection(),
                    'place' => $result->getPlace(),
                ]);
            }
        } else {
            $result = $this->em->getRepository(EntityOrderlines::class)->findAll();

            foreach ($result as $orderline) {
                $orderlineList[] = new Orderlines([
                    'id' => $orderline->getId(),
                    'order_id' => $orderline->getOrders()->getId(),
                    'event_id' => $orderline->getEventId(),
                    'is_admission' => $orderline->isIsAdmission(),
                    'ticket_type_id' => $orderline->getTicketTypeId(),
                    'qty' => $orderline->getQty(),
                    'create_date' => $orderline->getCreateDate()->format('Y-m-d H:i:s'),
                    'write_date' => $orderline->getWriteDate()->format('Y-m-d H:i:s'),
                    'create_uid' => $orderline->getCreateUid(),
                    'write_uid' => $orderline->getWriteUid(),
                    'price_unit' => $orderline->getPriceUnit(),
                    'price_reduce' => $orderline->getPriceReduce(),
                    'price_sub_total' => $orderline->getPriceSubTotal(),
                    'discount' => $orderline->getDiscount(),
                    'section' => $orderline->getSection(),
                    'place' => $orderline->getPlace(),
                ]);
            }
        }

        // Créez une réponse FindAllResponse avec le tableau de Promoline
        $response = new OrderlineResponse();
        $response->setOrderline($orderlineList);

        return $response;
    }

    public function getOrderlinesByOrderId(ContextInterface $ctx, OrderlineQuery $in): OrderlineResponse
    {
        $id = $in->getId();

        $orderlineList = [];

        if ($id != null) {

            $result = $this->em->getRepository(EntityOrderlines::class)->findBy(['orders' =>  $id]);

            if ($result !== null) {
                foreach ($result as $orderline) {
                    $orderlineList[] = new Orderlines([
                        'id' => $orderline->getId(),
                        'order_id' => $orderline->getOrders()->getId(),
                        'event_id' => $orderline->getEventId(),
                        'is_admission' => $orderline->isIsAdmission(),
                        'ticket_type_id' => $orderline->getTicketTypeId(),
                        'qty' => $orderline->getQty(),
                        'create_date' => $orderline->getCreateDate()->format('Y-m-d H:i:s'),
                        'write_date' => $orderline->getWriteDate()->format('Y-m-d H:i:s'),
                        'create_uid' => $orderline->getCreateUid(),
                        'write_uid' => $orderline->getWriteUid(),
                        'price_unit' => $orderline->getPriceUnit(),
                        'price_reduce' => $orderline->getPriceReduce(),
                        'price_sub_total' => $orderline->getPriceSubTotal(),
                        'discount' => $orderline->getDiscount(),
                        'section' => $orderline->getSection(),
                        'place' => $orderline->getPlace(),
                    ]);
                }
            }
        }

        $response = new OrderlineResponse();

        $response->setOrderline($orderlineList);

        return $response;
    }

    public function deleteOrderline(ContextInterface $ctx, DeleteRequest $in): DeleteResponse
    {
        $id = $in->getId();

        $result = $this->em->getRepository(EntityOrderlines::class)->find($id);

        if (!$result) {
            return new DeleteResponse('No promocodeLine found for id' . $id);
        }

        $this->em->getRepository(EntityOrderlines::class)->remove($result, true);

        return new DeleteResponse([
            'id' => $id
        ]);
    }

    public function createOrderline(ContextInterface $ctx, CreateRequest $in): CreateResponse
    {
        $id = $in->getOrderId();

        $dateNow = new DateTimeImmutable();

        $orderId = $this->em->getRepository(Orders::class)->find($id);

        $orderline = new EntityOrderlines();
        $orderline->setOrders($orderId);
        $orderline->setEventId($in->getEventId());
        $orderline->setIsAdmission($in->getIsAdmission());
        $orderline->setTicketTypeId($in->getTicketTypeId());
        $orderline->setCreateDate($dateNow);
        $orderline->setWriteDate($dateNow);
        $orderline->setQty($in->getQty());
        $orderline->setWriteUid($in->getWriteUid());
        $orderline->setCreateUid($in->getCreateUid());
        $orderline->setPriceUnit($in->getPriceUnit());
        $orderline->setPriceReduce($in->getPriceReduce());
        $orderline->setPriceSubTotal($in->getPriceSubTotal());
        $orderline->setDiscount($in->getDiscount());
        $orderline->setSection($in->getSection());
        $orderline->setPlace($in->getPlace());

        $OrderlineRepository = $this->em->getRepository(EntityOrderlines::class);

        $OrderlineRepository->save($orderline, true);

        return new CreateResponse([
            'id' => $orderline->getId(),
            'order_id' => $orderline->getOrders()->getId(),
            'event_id' => $orderline->getEventId(),
            'is_admission' => $orderline->isIsAdmission(),
            'ticket_type_id' => $orderline->getTicketTypeId(),
            'qty' => $orderline->getQty(),
            'create_date' => $orderline->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $orderline->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $orderline->getCreateUid(),
            'write_uid' => $orderline->getWriteUid(),
            'price_unit' => $orderline->getPriceUnit(),
            'price_reduce' => $orderline->getPriceReduce(),
            'price_sub_total' => $orderline->getPriceSubTotal(),
            'discount' => $orderline->getDiscount(),
            'section' => $orderline->getSection(),
            'place' => $orderline->getPlace(),
        ]);
        return new CreateResponse();
    }

    public function updateOrderline(ContextInterface $ctx, UpdateRequest $in): UpdateResponse
    {
        $order = $in->getOrderId();
        $dateNow = new DateTimeImmutable();

        $id = $in->getId();

        $orderline = $this->em->getRepository(EntityOrderlines::class)->find($id);

        $orderId = $this->em->getRepository(Orders::class)->find($order);

        $orderline->setOrders($orderId);
        $orderline->setEventId($in->getEventId());
        $orderline->setIsAdmission($in->getIsAdmission());
        $orderline->setTicketTypeId($in->getTicketTypeId());
        $orderline->setWriteDate($dateNow);
        $orderline->setQty($in->getQty());
        $orderline->setWriteUid($in->getWriteUid());
        $orderline->setCreateUid($in->getCreateUid());
        $orderline->setPriceUnit($in->getPriceUnit());
        $orderline->setPriceReduce($in->getPriceReduce());
        $orderline->setPriceSubTotal($in->getPriceSubTotal());
        $orderline->setDiscount($in->getDiscount());
        $orderline->setSection($in->getSection());
        $orderline->setPlace($in->getPlace());

        $OrderlineRepository = $this->em->getRepository(EntityOrderlines::class);

        $OrderlineRepository->save($orderline, true);

        return new UpdateResponse([
            'id' => $orderline->getId(),
            'order_id' => $orderline->getOrders()->getId(),
            'event_id' => $orderline->getEventId(),
            'is_admission' => $orderline->isIsAdmission(),
            'ticket_type_id' => $orderline->getTicketTypeId(),
            'qty' => $orderline->getQty(),
            'create_date' => $orderline->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $orderline->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $orderline->getCreateUid(),
            'write_uid' => $orderline->getWriteUid(),
            'price_unit' => $orderline->getPriceUnit(),
            'price_reduce' => $orderline->getPriceReduce(),
            'price_sub_total' => $orderline->getPriceSubTotal(),
            'discount' => $orderline->getDiscount(),
            'section' => $orderline->getSection(),
            'place' => $orderline->getPlace(),
        ]);
    }
}
