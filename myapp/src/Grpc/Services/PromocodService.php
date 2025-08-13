<?php

namespace App\Grpc\Services;

use DateTime;
use Promocode\Error;
use Promocode\FindQuery;
use Promocode\PromEvent;
use Promocode\Promocode;
use App\Form\PromoCodeType;
use Promocode\CreateRequest;
use Promocode\DeleteRequest;
use Promocode\UpdateRequest;
use Promocode\CreateResponse;
use Promocode\DeleteResponse;
use Promocode\PromocodeQuery;
use Promocode\UpdateResponse;
use App\Entity\PromoCodeEvent;
use Promocode\PromEvtResponse;
use Promocode\PromocodeResponse;
use Promocode\PromocodInterface;
use Promocode\PromocodePageQuery;
use Promocode\PromocodeEventQuery;
use Promocode\CreatePromEvtRequest;
use Promocode\UpdatePromEvtRequest;
use Promocode\CreatePromEvtResponse;
use Promocode\PromocodePageResponse;
use Promocode\UpdatePromEvtResponse;
use Promocode\PromocodeEventResponse;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\PromoCode as EntityPromoCode;
use Spiral\RoadRunner\GRPC\ContextInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;


class PromocodService  extends AbstractController implements PromocodInterface
{
    private $em;

    public function __construct(EntityManagerInterface $doctrine)
    {
        $this->em = $doctrine;
    }

    public function findPromocodes(ContextInterface $ctx, FindQuery $in): PromocodeResponse
    {
        $promoName = $in->getName();
        $dateEvent = $in->getDate();
        $result = $this->em->getRepository(EntityPromoCode::class)->findPromocode($promoName, $dateEvent);
        $promocodelist = [];

        foreach ($result as $promocode) {
            $promocodelist[] = new Promocode([
                'id' => $promocode->getId(),
                'name' => $promocode->getName(),
                'type' => $promocode->getType(),
                'mode' => $promocode->getMode(),
                'amount_fixed' => $promocode->getAmountFixed(),
                'count' => $promocode->getCount(),
                'max_usage' => $promocode->getMaxUsage(),
                'percentage' => $promocode->getPercentage(),
                'max_threshold' => $promocode->getMaxThreshold(),
                'validity_date_from' => $promocode->getValidityDateFrom()->format('Y-m-d H:i:s'),
                'validity_date_to' => $promocode->getValidityDateTo()->format('Y-m-d H:i:s'),
                'active' => $promocode->isActive(),
                'min_amount' => $promocode->getMinAmount(),
                'create_date' => $promocode->getCreateDate()->format('Y-m-d H:i:s'),
                'write_date' => $promocode->getWriteDate()->format('Y-m-d H:i:s'),
                'create_uid' => $promocode->getCreateUid(),
                'write_uid' => $promocode->getWriteUid(),
                'per_ticket' => $promocode->isPerTicket(),
            ]);
        }

        $response = new PromocodeResponse();
        $response->setPromocode($promocodelist);

        return $response;
    }

    public function getPromocodes(ContextInterface $ctx, PromocodeQuery $in): PromocodeResponse
    {
        $id = $in->getId();

        $promocodelist = [];

        if ($id != null) {
            $result = $this->em->getRepository(EntityPromoCode::class)->find($id);

            if ($result !== null) {
                $promocodelist[] = new Promocode([
                    'id' => $result->getId(),
                    'name' => $result->getName(),
                    'type' => $result->getType(),
                    'mode' => $result->getMode(),
                    'amount_fixed' => $result->getAmountFixed(),
                    'count' => $result->getCount(),
                    'max_usage' => $result->getMaxUsage(),
                    'percentage' => $result->getPercentage(),
                    'max_threshold' => $result->getMaxThreshold(),
                    'validity_date_from' => $result->getValidityDateFrom()->format('Y-m-d H:i:s'),
                    'validity_date_to' => $result->getValidityDateTo()->format('Y-m-d H:i:s'),
                    'active' => $result->isActive(),
                    'min_amount' => $result->getMinAmount(),
                    'create_date' => $result->getCreateDate()->format('Y-m-d H:i:s'),
                    'write_date' => $result->getWriteDate()->format('Y-m-d H:i:s'),
                    'create_uid' => $result->getCreateUid(),
                    'write_uid' => $result->getWriteUid(),
                    'per_ticket' => $result->isPerTicket(),
                ]);
            }
        } else {
            $result = $this->em->getRepository(EntityPromoCode::class)->findAll();

            foreach ($result as $promocode) {
                $promocodelist[] = new Promocode([
                    'id' => $promocode->getId(),
                    'name' => $promocode->getName(),
                    'type' => $promocode->getType(),
                    'mode' => $promocode->getMode(),
                    'amount_fixed' => $promocode->getAmountFixed(),
                    'count' => $promocode->getCount(),
                    'max_usage' => $promocode->getMaxUsage(),
                    'percentage' => $promocode->getPercentage(),
                    'max_threshold' => $promocode->getMaxThreshold(),
                    'validity_date_from' => $promocode->getValidityDateFrom()->format('Y-m-d H:i:s'),
                    'validity_date_to' => $promocode->getValidityDateTo()->format('Y-m-d H:i:s'),
                    'active' => $promocode->isActive(),
                    'min_amount' => $promocode->getMinAmount(),
                    'create_date' => $promocode->getCreateDate()->format('Y-m-d H:i:s'),
                    'write_date' => $promocode->getWriteDate()->format('Y-m-d H:i:s'),
                    'create_uid' => $promocode->getCreateUid(),
                    'write_uid' => $promocode->getWriteUid(),
                    'per_ticket' => $promocode->isPerTicket(),
                ]);
            }
        }

        // Créez une réponse FindAllResponse avec le tableau de Promoline
        $response = new PromocodeResponse();
        $response->setPromocode($promocodelist);

        return $response;
    }

    public function getAllPromocodeByPage(ContextInterface $ctx, PromocodePageQuery $in): PromocodePageResponse
    {
        $page = !empty($in->getPage()) && $in->getPage() ? $in->getPage() : 1;

        $itemsPerPage = !empty($in->getItemsPerPage()) && $in->getItemsPerPage() ? $in->getItemsPerPage() : 5;

        $promocodelist = [];

        $result = $this->em->getRepository(EntityPromoCode::class)->getPromocodesByPage($page, $itemsPerPage);

        foreach ($result as $promocode) {
            $promocodelist[] = new Promocode([
                'id' => $promocode->getId(),
                'name' => $promocode->getName(),
                'type' => $promocode->getType(),
                'mode' => $promocode->getMode(),
                'amount_fixed' => $promocode->getAmountFixed(),
                'count' => $promocode->getCount(),
                'max_usage' => $promocode->getMaxUsage(),
                'percentage' => $promocode->getPercentage(),
                'max_threshold' => $promocode->getMaxThreshold(),
                'validity_date_from' => $promocode->getValidityDateFrom()->format('Y-m-d H:i:s'),
                'validity_date_to' => $promocode->getValidityDateTo()->format('Y-m-d H:i:s'),
                'active' => $promocode->isActive(),
                'min_amount' => $promocode->getMinAmount(),
                'create_date' => $promocode->getCreateDate()->format('Y-m-d H:i:s'),
                'write_date' => $promocode->getWriteDate()->format('Y-m-d H:i:s'),
                'create_uid' => $promocode->getCreateUid(),
                'write_uid' => $promocode->getWriteUid(),
                'per_ticket' => $promocode->isPerTicket(),
            ]);
        }

        $response = new PromocodePageResponse();
        $response->setPromocode($promocodelist);

        return $response;
    }

    public function getPromocodeEvent(ContextInterface $ctx, PromocodeEventQuery $in): PromocodeEventResponse
    {
        $page = !empty($in->getPage()) && $in->getPage() ? $in->getPage() : 1;

        $items = !empty($in->getItemsPerPage()) && $in->getItemsPerPage() ? $in->getItemsPerPage() : 5;

        $promocodeEventlist = [];

        $result = $this->em->getRepository(PromoCodeEvent::class)->getPromocodesByPage($page, $items);

        foreach ($result as $promocodeEvet) {
            $promocodes = $promocodeEvet->getPromocodeId();
            foreach ($promocodes as $promId) {
                $promocodeId = $promId->getId();
            }

            $promocodeEventlist[] = new PromEvent([
                'id' => $promocodeEvet->getId(),
                'promocode_id' => $promocodeId,
                'event_id' => $promocodeEvet->getEventId(),
                'create_date' => $promocodeEvet->getCreateDate()->format('Y-m-d H:i:s'),
                'write_date' => $promocodeEvet->getWriteDate()->format('Y-m-d H:i:s'),
            ]);
        }

        $response = new PromocodeEventResponse();
        $response->setPromocodeEvent($promocodeEventlist);

        return $response;
    }

    public function getPromEvtByEventid(ContextInterface $ctx, PromocodeQuery $in): PromEvtResponse
    {
        $id = $in->getId();

        $promocodelist = [];

        if ($id != null) {

            $result = $this->em->getRepository(PromoCodeEvent::class)->findBy(['eventId' =>  $id]);

            if ($result !== null) {
                foreach ($result as $promocodeEvet) {
                    $promocodes = $promocodeEvet->getPromocodeId();
                    foreach ($promocodes as $promId) {
                        $promocodeId = $promId->getId();
                    }

                    $promocodelist[] = new PromEvent([
                        'id' => $promocodeEvet->getId(),
                        'promocode_id' => $promocodeId,
                        'event_id' => $promocodeEvet->getEventId(),
                        'create_date' => $promocodeEvet->getCreateDate()->format('Y-m-d H:i:s'),
                        'write_date' => $promocodeEvet->getWriteDate()->format('Y-m-d H:i:s'),
                    ]);
                }
            } else {
                return new PromEvtResponse();
            }
        }
        $response = new PromEvtResponse();

        $response->setPromocodeEvent($promocodelist);

        return $response;
    }

    public function deletePromocodeEvent(ContextInterface $ctx, DeleteRequest $in): DeleteResponse
    {
        $id = $in->getId();

        $result = $this->em->getRepository(PromoCodeEvent::class)->find($id);

        if (!$result) {
            return new DeleteResponse('No promocodeEvent found for id' . $id);
        }

        $this->em->getRepository(EntityPromoCode::class)->remove($result, true);

        return new DeleteResponse([
            'id' => $id
        ]);
    }

    public function deletePromocode(ContextInterface $ctx, DeleteRequest $in): DeleteResponse
    {
        $id = $in->getId();

        $result = $this->em->getRepository(EntityPromoCode::class)->find($id);

        if (!$result) {
            return new DeleteResponse('No promocodeLine found for id' . $id);
        }

        $this->em->getRepository(EntityPromoCode::class)->remove($result, true);

        return new DeleteResponse([
            'id' => $id
        ]);
    }

    public function createPromocode(ContextInterface $ctx, CreateRequest $in): CreateResponse
    {

        $promocodeRequest = [
            'name' => $in->getName(),
            'type' => $in->getType(),
            'mode' => $in->getMode(),
            'amountFixed' => $in->getAmountFixed(),
            'count' => $in->getCount(),
            'maxUsage' => $in->getMaxUsage(),
            'percentage' => $in->getPercentage(),
            'maxThreshold' => $in->getMaxThreshold(),
            'validityDateFrom' => $in->getValidityDateFrom(),
            'validityDateTo' => $in->getValidityDateTo(),
            'active' => $in->getActive(),
            'minAmount' => $in->getMinAmount(),
            'createUid' => $in->getCreateUid(),
            'writeUid' => $in->getWriteUid(),
            'perTicket' => $in->getPerTicket()
        ];

        $promocode = new EntityPromoCode();
        $promoCodeRepository = $this->em->getRepository(EntityPromoCode::class);

        $form = $this->createForm(PromoCodeType::class, $promocode);
        $form->submit($promocodeRequest);

        if (!($form->isSubmitted() && $form->isValid())) {
            $errors = $form->getErrors(true, true);
            $fieldErrors = [];

            foreach ($errors as $error) {
                $field = $error->getOrigin()->getName();
                $message = $error->getMessage();

                $errorObject = new Error();
                $errorObject->setKey($field);
                $errorObject->setValue($message);

                $fieldErrors[] = $errorObject;
            }

            $responseMess = new CreateResponse();
            $responseMess->setErrorFields($fieldErrors);

            return $responseMess;
        }

        $dateNow = new DateTime();

        $promocode->setValidityDateFrom(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getValidityDateFrom()));
        $promocode->setValidityDateTo(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getValidityDateTo()));
        $promocode->setCreateDate($dateNow);
        $promocode->setWriteDate($dateNow);

        $promoCodeRepository->save($promocode, true);

        return new CreateResponse([
            'id' => $promocode->getId(),
            'name' => $promocode->getName(),
            'type' => $promocode->getType(),
            'mode' => $promocode->getMode(),
            'amount_fixed' => $promocode->getAmountFixed(),
            'count' => $promocode->getCount(),
            'max_usage' => $promocode->getMaxUsage(),
            'percentage' => $promocode->getPercentage(),
            'max_threshold' => $promocode->getMaxThreshold(),
            'validity_date_from' => $promocode->getValidityDateFrom()->format('Y-m-d H:i:s'),
            'validity_date_to' => $promocode->getValidityDateTo()->format('Y-m-d H:i:s'),
            'active' => $promocode->isActive(),
            'min_amount' => $promocode->getMinAmount(),
            'create_date' => $promocode->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $promocode->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $promocode->getCreateUid(),
            'write_uid' => $promocode->getWriteUid(),
            'per_ticket' => $promocode->isPerTicket()
        ]);
    }

    public function createPromocodeEvent(ContextInterface $ctx, CreatePromEvtRequest $in): CreatePromEvtResponse
    {
        $id = $in->getPromoCodeId();

        $promocodeId = $this->em->getRepository(EntityPromoCode::class)->findOneBy(['id' =>  $id]);
        $promocodeEvent = new PromoCodeEvent();

        $promocodeEvent->setEventId($in->getEventId());
        $promocodeEvent->addPromocodeId($promocodeId);
        $promocodeEvent->setCreateDate(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getCreateDate()));
        $promocodeEvent->setWriteDate(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getWriteDate()));

        $promoCodeRepository = $this->em->getRepository(PromoCodeEvent::class);

        $promoCodeRepository->save($promocodeEvent, true);

        return new CreatePromEvtResponse([
            'id' => $promocodeEvent->getId(),
            'event_id' => $promocodeEvent->getEventId(),
            'promocode_id' => $promocodeId->getId(),
            'create_date' => $promocodeEvent->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $promocodeEvent->getWriteDate()->format('Y-m-d H:i:s'),
        ]);
    }

    public function updatePromocodeEvent(ContextInterface $ctx, UpdatePromEvtRequest $in): UpdatePromEvtResponse
    {
        $id = $in->getPromoCodeId();
        $idProEvt = $in->getId();

        $promocodeId = $this->em->getRepository(PromoCode::class)->find($id);

        $promocodeEvent = $this->em->getRepository(PromoCodeEvent::class)->find($idProEvt);

        $promocodeEvent->setEventId($in->getEventId());
        $promocodeEvent->addPromocodeId($promocodeId);
        $promocodeEvent->setCreateDate(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getCreateDate()));
        $promocodeEvent->setWriteDate(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getWriteDate()));

        $promoCodeRepository = $this->em->getRepository(EntityPromoCode::class);

        $promoCodeRepository->save($promocodeEvent, true);

        return new UpdatePromEvtResponse([
            'id' => $promocodeEvent->getId(),
            'event_id' => $promocodeEvent->getEventId(),
            'promocode_id' => $promocodeEvent->getPromocodeId(),
            'create_date' => $promocodeEvent->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $promocodeEvent->getWriteDate()->format('Y-m-d H:i:s'),
        ]);
    }

    public function updatePromocode(ContextInterface $ctx, UpdateRequest $in): UpdateResponse
    {
        $id = $in->getId();

        $promocode = $this->em->getRepository(EntityPromoCode::class)->find($id);


        $promocodeRequest = [
            'name' => $in->getName(),
            'type' => $in->getType(),
            'mode' => $in->getMode(),
            'amountFixed' => $in->getAmountFixed(),
            'count' => $in->getCount(),
            'maxUsage' => $in->getMaxUsage(),
            'percentage' => $in->getPercentage(),
            'maxThreshold' => $in->getMaxThreshold(),
            'validityDateFrom' => $in->getValidityDateFrom(),
            'validityDateTo' => $in->getValidityDateTo(),
            'active' => $in->getActive(),
            'minAmount' => $in->getMinAmount(),
            'createUid' => $in->getCreateUid(),
            'writeUid' => $in->getWriteUid(),
            'perTicket' => $in->getPerTicket(),

        ];

        $form = $this->createForm(PromoCodeType::class, $promocode);
        $form->submit($promocodeRequest);

        if (!($form->isSubmitted() && $form->isValid())) {
            $errors = $form->getErrors(true, true);
            $fieldErrors = [];

            foreach ($errors as $error) {
                $field = $error->getOrigin()->getName();
                $message = $error->getMessage();

                $errorObject = new Error();
                $errorObject->setKey($field);
                $errorObject->setValue($message);

                $fieldErrors[] = $errorObject;
            }

            $responseMess = new UpdateResponse();
            $responseMess->setErrorFields($fieldErrors);

            return $responseMess;
        }

        $dateNow = new DateTime();

        $promocode->setValidityDateFrom(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getValidityDateFrom()));
        $promocode->setValidityDateTo(\DateTime::createFromFormat('Y-m-d H:i:s', $in->getValidityDateTo()));
        $promocode->setWriteDate($dateNow);

        $promoCodeRepository = $this->em->getRepository(EntityPromoCode::class);

        // don't forget to save

        $promoCodeRepository->save($promocode, true);

        return new UpdateResponse([
            'id' => $promocode->getId(),
            'name' => $promocode->getName(),
            'type' => $promocode->getType(),
            'mode' => $promocode->getMode(),
            'amount_fixed' => $promocode->getAmountFixed(),
            'count' => $promocode->getCount(),
            'max_usage' => $promocode->getMaxUsage(),
            'percentage' => $promocode->getPercentage(),
            'max_threshold' => $promocode->getMaxThreshold(),
            'validity_date_from' => $promocode->getValidityDateFrom()->format('Y-m-d H:i:s'),
            'validity_date_to' => $promocode->getValidityDateTo()->format('Y-m-d H:i:s'),
            'active' => $promocode->isActive(),
            'min_amount' => $promocode->getMinAmount(),
            'create_date' => $promocode->getCreateDate()->format('Y-m-d H:i:s'),
            'write_date' => $promocode->getWriteDate()->format('Y-m-d H:i:s'),
            'create_uid' => $promocode->getCreateUid(),
            'write_uid' => $promocode->getWriteUid(),
            'per_ticket' => $promocode->isPerTicket()
        ]);
    }
}
