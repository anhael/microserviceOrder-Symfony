<?php

namespace App\Form;

use App\Entity\PromoCode;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Expression;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class PromoCodeType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name',  TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom du code promotionnel est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 20,
                        'minMessage' => 'Le champ doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le champ ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('type',  TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 15,
                        'minMessage' => 'Le champ doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le champ ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('mode',  TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 30,
                        'minMessage' => 'Le champ doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le champ ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('amountFixed', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('count', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('maxUsage', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('percentage')
            ->add('maxThreshold', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('validityDateFrom', DateTimeType::class, [
                'constraints' => [
                    new Expression([
                        'expression' => 'this.getParent().getData().getValidityDateTo() === null || value <= this.getParent().getData().getValidityDateTo()',
                        'message' => 'La date de fin de vente doit être postérieure ou égale à la date de début de vente.',
                    ]),
                ],
                'widget' => 'single_text',
                'required' => true,
            ])
            ->add('validityDateTo', DateTimeType::class, [
                'widget' => 'single_text',
                'required' => true,
            ])
            ->add('active')
            ->add('minAmount', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Entrer le minimum du montant obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('createUid', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('writeUid', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Ce champ est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('perTicket');

        $builder->remove('createDate')
            ->remove('writeDate');
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PromoCode::class,
            'csrf_protection' => false,
        ]);
    }
}
