<?php

namespace App\Grpc\Services;

use App\Entity\PromoCode;
use App\Entity\PromoCodeLine;
use Promocodeline\Promocodeln;
use Promocodeline\CreateRequest;
use Promocodeline\DeleteRequest;
use Promocodeline\UpdateRequest;
use Promocodeline\CreateResponse;
use Promocodeline\DeleteResponse;
use Promocodeline\UpdateResponse;
use Promocodeline\PromocodelineQuery;
use Doctrine\ORM\EntityManagerInterface;
use Promocodeline\PromocodelineResponse;
use Promocodeline\PromocodelineInterface;
use Spiral\RoadRunner\GRPC\ContextInterface;

class PromocodelineService implements PromocodelineInterface
{
    private $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function getPromocodeLines(ContextInterface $ctx, PromocodelineQuery $in): PromocodelineResponse
    {
        $id = $in->getId();

        $promocodelist = [];

        if ($id != null) {
            $result = $this->em->getRepository(PromoCodeLine::class)->find($id);

            if ($result !== null) {
                $promocodelist[] = new Promocodeln([
                    'id' => $result->getId(),
                    'promo_code_id' => $result->getPromocodes()->getId(),
                    'ticket_type_id' => $result->getTicketTypeId(),
                    'amount' => $result->getAmount(),
                    'percentage' => $result->getPercentage(),
                    'per_ticket' => $result->isPerTicket(),
                    'max_threshold' =>  $result->getMaxThreshold(),
                ]);
            }
        } else {
            $result = $this->em->getRepository(PromoCodeLine::class)->findAll();

            foreach ($result as $promocodeline) {
                $promocodelist[] = new Promocodeln([
                    'id' => $promocodeline->getId(),
                    'promo_code_id' => $promocodeline->getPromocodes()->getId(),
                    'ticket_type_id' => $promocodeline->getTicketTypeId(),
                    'amount' => $promocodeline->getAmount(),
                    'percentage' => $promocodeline->getPercentage(),
                    'per_ticket' => $promocodeline->isPerTicket(),
                    'max_threshold' =>  $promocodeline->getMaxThreshold(),
                ]);
            }
        }

        // Créez une réponse FindAllResponse avec le tableau de Promoline
        $response = new PromocodelineResponse();
        $response->setPromocodeln($promocodelist);

        return $response;
    }

    public function deletePromocodelines(ContextInterface $ctx, DeleteRequest $in): DeleteResponse
    {
        $id = $in->getId();

        $result = $this->em->getRepository(PromoCodeLine::class)->find($id);

        if (!$result) {
            return new DeleteResponse('No promocodeLine found for id' . $id);
        }

        $this->em->getRepository(PromoCodeLine::class)->remove($result, true);

        return new DeleteResponse([
            'id' => $id
        ]);
    }

    public function getPromocodeLinesByPromocodeid(ContextInterface $ctx, PromocodelineQuery $in): PromocodelineResponse
    {
        $id = $in->getId();

        $promocodelist = [];

        $result = $this->em->getRepository(PromoCodeLine::class)->findBy(['promocodes' =>  $id]);

        foreach ($result as $promocodeline) {
            $promocodelist[] = new Promocodeln([
                'id' => $promocodeline->getId(),
                'promo_code_id' => $promocodeline->getPromocodes()->getId(),
                'ticket_type_id' => $promocodeline->getTicketTypeId(),
                'amount' => $promocodeline->getAmount(),
                'percentage' => $promocodeline->getPercentage(),
                'per_ticket' => $promocodeline->isPerTicket(),
                'max_threshold' =>  $promocodeline->getMaxThreshold(),
            ]);
        }
        $response = new PromocodelineResponse();
        $response->setPromocodeln($promocodelist);

        return $response;
    }

    public function createPromocodelines(ContextInterface $ctx, CreateRequest $in): CreateResponse
    {
        $id = $in->getPromoCodeId();

        $promocodeId = $this->em->getRepository(PromoCode::class)->find($id);

        $promocodeline = new Promocodeline();
        $promocodeline->setPromocodes($promocodeId);
        $promocodeline->setTicketTypeId($in->getTicketTypeId());
        $promocodeline->setAmount($in->getAmount());
        $promocodeline->setPercentage($in->getPercentage());
        $promocodeline->setPerTicket($in->getPerTicket());
        $promocodeline->setMaxThreshold($in->getMaxThreshold());

        $promoCodeLineRepository = $this->em->getRepository(PromoCodeLine::class);

        $promoCodeLineRepository->save($promocodeline, true);

        return new CreateResponse([
            'id' => $promocodeline->getId(),
            'promo_code_id' => $promocodeline->getPromocodes()->getId(),
            'ticket_type_id' => $promocodeline->getTicketTypeId(),
            'amount' => $promocodeline->getAmount(),
            'percentage' => $promocodeline->getPercentage(),
            'per_ticket' => $promocodeline->isPerTicket(),
            'max_threshold' =>  $promocodeline->getMaxThreshold(),
        ]);
    }

    public function updtatePromocodelines(ContextInterface $ctx, UpdateRequest $in): UpdateResponse
    {
        $id = $in->getId();

        $idPromocodees = $in->getPromoCodeId();

        $promocodeline = $this->em->getRepository(PromoCodeLine::class)->find($id);

        $promocodeId = $this->em->getRepository(PromoCode::class)->find($idPromocodees);

        $promocodeline->setPromocodes($promocodeId);
        $promocodeline->setTicketTypeId($in->getTicketTypeId());
        $promocodeline->setAmount($in->getAmount());
        $promocodeline->setPercentage($in->getPercentage());
        $promocodeline->setPerTicket($in->getPerTicket());
        $promocodeline->setMaxThreshold($in->getMaxThreshold());

        $promoCodeLineRepository = $this->em->getRepository(PromoCodeLine::class);

        $promoCodeLineRepository->save($promocodeline, true);

        return new UpdateResponse([
            'id' => $promocodeline->getId(),
            'promo_code_id' => $promocodeline->getPromocodes()->getId(),
            'ticket_type_id' => $promocodeline->getTicketTypeId(),
            'amount' => $promocodeline->getAmount(),
            'percentage' => $promocodeline->getPercentage(),
            'per_ticket' => $promocodeline->isPerTicket(),
            'max_threshold' =>  $promocodeline->getMaxThreshold(),
        ]);
    }
}
