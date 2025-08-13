<?php

namespace App\Form;

use App\Entity\PromoCode;
use App\Entity\PromoCodeLine;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PromoCodeLineType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ticketTypeId', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Choisissez un type de billet']),
                ],
                'required' => true,
            ])
            ->add('amount',  IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Définissez le montant.']),
                ],
                'required' => true,
            ])
            ->add('percentage',  IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Définissez la pourcentage de reduction']),
                ],
                'required' => true,
            ])
            ->add('perTicket')
            ->add('maxThreshold', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => false,
            ])
            ->add('promocodes', EntityType::class, [
                'class' => PromoCode::class,
                'choice_label' => 'name',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PromoCodeLine::class,
            'csrf_protection' => false,
        ]);
    }
}
