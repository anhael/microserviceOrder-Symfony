<?php

namespace App\Grpc\Services;

use Order\Orders;
use Order\ApplyQuery;
use Order\CheckQuery;
use Order\OrderQuery;
use DateTimeImmutable;
use Order\FindRequest;
use Order\ApplyResponse;
use Order\CheckResponse;
use Order\CreateRequest;
use Order\DeleteRequest;
use Order\OrderResponse;
use Order\UpdateRequest;
use App\Entity\PromoCode;
use Order\CreateResponse;
use Order\DeleteResponse;
use Order\OrderInterface;
use Order\UpdateResponse;
use App\Entity\Orders as EntityOrders;
use Doctrine\ORM\EntityManagerInterface;
use Spiral\RoadRunner\GRPC\ContextInterface;

class OrderService implements OrderInterface
{
    private $em;

    public function __construct(EntityManagerInterface $doctrine)
    {
        $this->em = $doctrine;
    }

    public function applyPromocode(ContextInterface $ctx, ApplyQuery $in): ApplyResponse
    {
        return new ApplyResponse();
    }

    public function checkDiscount(ContextInterface $ctx, CheckQuery $in): CheckResponse
    {
        $promoName = $in->getName();
        $idOrder = $in->getIdOrder();

        $promoResult = $this->em->getRepository(PromoCode::class)->findPromocode($promoName);
        $orderResult = $this->em->getRepository(EntityOrders::class)->find($idOrder);

        foreach ($promoResult as $promocode) {
            $count = $promocode->getCount();
            $max_usage = $promocode->getMaxUsage();
            $validityDateFrom = $promocode->getValidityDateFrom();
            $validityDateTo = $promocode->getValidityDateTo();
            $active = $promocode->isActive();
        }
        $createDate = $orderResult->getCreateDate();

        if ($validityDateFrom <= $createDate && $createDate <= $validityDateTo && $count <= $max_usage && $active == true) {

            $response = new CheckResponse([
                'status' => true,
                'id_promocode' => $orderResult->getId(),
                'alert_message' => 'order checked'
            ]);
        } else {
            $response = new CheckResponse([
                'status' => false,
                'id_promocode' => $orderResult->getId(),
                'alert_message' => 'invalid Promocode',
            ]);
        }

        return $response;
    }

    /*public function applyPromocode(ContextInterface $ctx, UpdatecheckRequest $in): UpdateResponse
    {
        $orderId = $in->getOrderId();
        $promocodeId = $in->getPromocodeId();


        $order = $this->em->getRepository(EntityOrders::class)->find($orderId);
        $orderLines = $this->em->getRepository(OrderLine::class)->findBy(['ordersId' =>  $orderId]);
        $promocode = $this->em->getRepository(PromoCode::class)->find($promocodeId);
        $promocodeLines = $this->em->getRepository(PromoCodeLine::class)->findBy(['ordersId' =>  $orderId]);

        $type = $promocode->getType();
        $mode = $promocode->getMode();
        $amountFixed = $promocode->getAmountFixed();
        $percentage = $promocode->getPercentage();

        $amounTtl = $order->getAmountTotal();
        $perc = $promocode->getPercentage();
        $isPerTicket = $promocode->isPerTicket();
        $percentage = $perc / 100; 

        if(($type == 'global') && ($mode =='percentage')){
           $amountTotal = $amounTtl * $percentage;
        }
        if(($type == 'global') && ($mode =='fixed-amount')){
            if($isPerTicket == true){
                $amountTotalt = sum($prixUnit - $montant);
            }elseif($isPerTicket == false){
                $amountTotalt = $priceSubTotal - $montant;
            }
        }
        if(($type == 'ticket-type') && ($mode =='percentage')){
            select * from ordeline, promocodeline where ticketType.orderline = ticketType.promocodeline

            
        }
        

      //  $order->get

        $order->setName($in->getName());
        $order->setPartnerId($in->getPartnerId());
        $order->setState($in->getState());
        $order->setDateOrder(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getDateOrder()));
        $order->setNote($in->getNote());
        $order->setAmountTotal($in->getAmountTotal());
        $order->setCreateDate(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getCreateDate()));
        $order->setWriteDate(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getWriteDate()));
        $order->setCreateUid($in->getCreateUid());
        $order->setWriteUid($in->getWriteUid());

        $orderRepository = $this->em->getRepository(EntityOrders::class);

        $orderRepository->save($order, true);

        return new UpdateResponse([
            'id' => $order->getId(),
            'name' => $order->getName(),
            'partner_id' => $order->getPartnerId(),
            'state' => $order->getState(),
            'date_order' => $order->getDateOrder()->format('Y-m-d H:i:s'),
            'note' => $order->getNote(),
            'amount_total' => $order->getAmountTotal(),
            'create_date' => $order->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $order->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $order->getCreateUid(),
            'write_uid' => $order->getWriteUid(),
        ]);
    }*/

    public function getOrders(ContextInterface $ctx, OrderQuery $in): OrderResponse
    {

        $id = $in->getId();

        $page = !empty($in->getPage()) && $in->getPage() ? $in->getPage() : 1;

        $itemsPerPage = !empty($in->getItemsPerPage()) && $in->getItemsPerPage() ? $in->getItemsPerPage() : 5;

        $orderList = [];

        if ($id != null) {
            $result = $this->em->getRepository(EntityOrders::class)->find($id);

            if ($result !== null) {
                $orderList[] = new Orders([
                    'id' => $result->getId(),
                    'name' => $result->getName(),
                    'partner_id' => $result->getPartnerId(),
                    'state' => 'DRAFT',
                    'date_order' => $result->getDateOrder()->format('Y-m-d H:i:s'),
                    'note' => $result->getNote(),
                    'amount_total' => $result->getAmountTotal(),
                    'create_date' => $result->getCreateDate()->format('Y-m-d H:i:s'),
                    'write_date' => $result->getWriteDate()->format('Y-m-d H:i:s'),
                    'create_uid' => $result->getCreateUid(),
                    'write_uid' => $result->getWriteUid(),
                    'source' => $result->getSource(),
                    'buyer_name' => $result->getBuyerName(),
                    'buyer_email' => $result->getBuyerEmail(),
                    'buyer_phone' => $result->getBuyerPhone(),
                    'random_code_order' => $result->getRandomCodeOrder(),
                ]);
            }
        } else {

            $result = $this->em->getRepository(EntityOrders::class)->getOrdersByPage($page, $itemsPerPage);

            if ($result !== null) {

                foreach ($result as $order) {
                    $orderList[] = new Orders([
                        'id' => $order->getId(),
                        'name' => $order->getName(),
                        'partner_id' => $order->getPartnerId(),
                        'state' => $order->getState(),
                        'date_order' => $order->getDateOrder()->format('Y-m-d H:i:s'),
                        'note' => $order->getNote(),
                        'amount_total' => $order->getAmountTotal(),
                        'create_date' => $order->getCreateDate()->format('Y-m-d H:i:s'),
                        'write_date' => $order->getWriteDate()->format('Y-m-d H:i:s'),
                        'create_uid' => $order->getCreateUid(),
                        'write_uid' => $order->getWriteUid(),
                        'source' => $order->getSource(),
                        'buyer_name' => $order->getBuyerName(),
                        'buyer_email' => $order->getBuyerEmail(),
                        'buyer_phone' => $order->getBuyerPhone(),
                        'random_code_order' => $order->getRandomCodeOrder(),
                    ]);
                }
            } else {
                return new OrderResponse();
            }
        }

        // Créez une réponse FindAllResponse avec le tableau de Promoline
        $response = new OrderResponse();
        $response->setOrder($orderList);

        return $response;
    }

    public function getOrdersByCreateUid(ContextInterface $ctx, OrderQuery $in): OrderResponse
    {
        $id = $in->getId();

        $state = "CONFIRMED";

        $orderList = [];

        if ($id != null) {

            $result = $this->em->getRepository(EntityOrders::class)->getOrdersConfirmed($id, $state);
            if ($result !== null) {
                foreach ($result as $order) {
                    $orderList[] = new Orders([
                        'id' => $order->getId(),
                        'name' => $order->getName(),
                        'partner_id' => $order->getPartnerId(),
                        'state' => $order->getState(),
                        'date_order' => $order->getDateOrder()->format('Y-m-d H:i:s'),
                        'note' => $order->getNote(),
                        'amount_total' => $order->getAmountTotal(),
                        'create_date' => $order->getCreateDate()->format('Y-m-d H:i:s'),
                        'write_date' => $order->getWriteDate()->format('Y-m-d H:i:s'),
                        'create_uid' => $order->getCreateUid(),
                        'write_uid' => $order->getWriteUid(),
                        'source' => $order->getSource(),
                        'buyer_name' => $order->getBuyerName(),
                        'buyer_email' => $order->getBuyerEmail(),
                        'buyer_phone' => $order->getBuyerPhone(),
                        'random_code_order' => $order->getRandomCodeOrder(),
                    ]);
                }
            }
        }
        $response = new OrderResponse();

        $response->setOrder($orderList);

        return $response;
    }

    public function deleteOrder(ContextInterface $ctx, DeleteRequest $in): DeleteResponse
    {
        $id = $in->getId();

        $result = $this->em->getRepository(EntityOrders::class)->find($id);

        if (!$result) {
            return new DeleteResponse('No promocodeLine found for id' . $id);
        }

        $this->em->getRepository(EntityOrders::class)->remove($result, true);

        return new DeleteResponse([
            'id' => $id
        ]);
    }

    public function createOrder(ContextInterface $ctx, CreateRequest $in): CreateResponse
    {
        $order = new EntityOrders();
        $dateNow = new DateTimeImmutable();

        $date = new DateTimeImmutable();
        $dateOrder = $date->setTime(0, 0, 0, 0);

        $order->setName($in->getName());
        $order->setPartnerId($in->getPartnerId());
        $order->setState($in->getState());
        $order->setDateOrder($dateOrder);
        $order->setNote($in->getNote());
        $order->setAmountTotal($in->getAmountTotal());
        $order->setCreateDate($dateNow);
        $order->setWriteDate($dateNow);
        $order->setCreateUid($in->getCreateUid());
        $order->setWriteUid($in->getWriteUid());
        $order->setSource($in->getSource());
        $order->setBuyerName($in->getBuyerName());
        $order->setBuyerEmail($in->getBuyerEmail());
        $order->setBuyerPhone($in->getBuyerPhone());

        $orderRepository = $this->em->getRepository(EntityOrders::class);

        $orderRepository->save($order, true);

        return new CreateResponse([
            'id' => $order->getId(),
            'name' => $order->getName(),
            'partner_id' => $order->getPartnerId(),
            'state' => $order->getState(),
            'date_order' => $order->getDateOrder()->format('Y-m-d H:i:s'),
            'note' => $order->getNote(),
            'amount_total' => $order->getAmountTotal(),
            'create_date' => $order->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $order->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $order->getCreateUid(),
            'write_uid' => $order->getWriteUid(),
            'source' => $order->getSource(),
            'buyer_name' => $order->getBuyerName(),
            'buyer_email' => $order->getBuyerEmail(),
            'buyer_phone' => $order->getBuyerPhone(),
            'random_code_order' => $order->getRandomCodeOrder(),
        ]);
    }

    public function updateOrder(ContextInterface $ctx, UpdateRequest $in): UpdateResponse
    {
        $id = $in->getId();

        $dateNow = new DateTimeImmutable();

        $order = $this->em->getRepository(EntityOrders::class)->find($id);

        $order->setName($in->getName());
        $order->setPartnerId($in->getPartnerId());
        $order->setState($in->getState());
        $order->setDateOrder($dateNow);
        $order->setNote($in->getNote());
        $order->setAmountTotal($in->getAmountTotal());
        $order->setWriteDate($dateNow);
        $order->setCreateUid($in->getCreateUid());
        $order->setWriteUid($in->getWriteUid());
        $order->setSource($in->getSource());
        $order->setBuyerName($in->getBuyerName());
        $order->setBuyerEmail($in->getBuyerEmail());
        $order->setBuyerPhone($in->getBuyerPhone());

        $orderRepository = $this->em->getRepository(EntityOrders::class);

        $orderRepository->save($order, true);

        return new UpdateResponse([
            'id' => $order->getId(),
            'name' => $order->getName(),
            'partner_id' => $order->getPartnerId(),
            'state' => $order->getState(),
            'date_order' => $order->getDateOrder()->format('Y-m-d H:i:s'),
            'note' => $order->getNote(),
            'amount_total' => $order->getAmountTotal(),
            'create_date' => $order->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $order->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $order->getCreateUid(),
            'write_uid' => $order->getWriteUid(),
            'source' => $order->getSource(),
            'buyer_name' => $order->getBuyerName(),
            'buyer_email' => $order->getBuyerEmail(),
            'buyer_phone' => $order->getBuyerPhone(),
            'random_code_order' => $order->getRandomCodeOrder(),
        ]);
    }

    public function findOrder(ContextInterface $ctx, FindRequest $in): OrderResponse
    {
        $id = $in->getId();
        $page = $in->getPage();
        $fieldNames = $in->getFieldName();
        $fieldValues = $in->getFieldValue();
        $dateFrom = $in->getDateFrom();
        $dateTo = $in->getDateTo();
        $buyerName = $in->getBuyerName();

        $orderList = [];

        if ($id) {
            $result = $this->em->getRepository(EntityOrders::class)->findOrderByFields($id);
        } elseif ($buyerName) {
            $result = $this->em->getRepository(EntityOrders::class)->findBy(['buyerName' => $buyerName]);
        } elseif ($page) {
            $result = $this->em->getRepository(EntityOrders::class)->findOrderByFields(null, $page);
        } elseif ($fieldNames && $fieldValues) {
            $result = $this->em->getRepository(EntityOrders::class)->findOrderByFields(null, null, $fieldNames, $fieldValues);
        } elseif ($dateFrom && $dateTo) {
            $result = $this->em->getRepository(EntityOrders::class)->findOrderByFields(null, null, null, null, $dateFrom, $dateTo);
        }

        foreach ($result as $order) {
            $orderList[] = new Orders([
                'id' => $order->getId(),
                'name' => $order->getName(),
                'partner_id' => $order->getPartnerId(),
                'state' => $order->getState(),
                'date_order' => $order->getDateOrder()->format('Y-m-d H:i:s'),
                'note' => $order->getNote(),
                'amount_total' => $order->getAmountTotal(),
                'create_date' => $order->getCreateDate()->format('Y-m-d H:i:s'),
                'write_date' => $order->getWriteDate()->format('Y-m-d H:i:s'),
                'create_uid' => $order->getCreateUid(),
                'write_uid' => $order->getWriteUid(),
                'source' => $order->getSource(),
                'buyer_name' => $order->getBuyerName(),
                'buyer_email' => $order->getBuyerEmail(),
                'buyer_phone' => $order->getBuyerPhone(),
                'random_code_order' => $order->getRandomCodeOrder(),
            ]);
        }
        $response = new OrderResponse();
        $response->setOrder($orderList);

        return $response;
    }
}
