<?php

namespace App\Form;

use App\Entity\Orders;
use App\Entity\PromoCode;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class OrdersType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 30,
                        'minMessage' => 'Le champ doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le champ ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('partnerId', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('state', TextType::class, [
                'required' => false,
            ])
            ->add('dateOrder', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date de l\'événement',
                'required' => false,
            ])
            ->add('createDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date de l\'événement',
                'required' => false,
            ])
            ->add('writeDate', DateTimeType::class, [
                'widget' => 'single_text',
                'label' => 'Date de l\'événement',
                'required' => false,
            ])
            ->add('createUid', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('writeUid', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('amountTotal',  TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 30,
                        'minMessage' => 'Le champ doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le champ ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('note',  TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 30,
                        'minMessage' => 'Le champ doit contenir au moins {{ limit }} caractères.',
                        'maxMessage' => 'Le champ ne peut pas dépasser {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('promoCodeId', EntityType::class, [
                'class' => PromoCode::class,
                'choice_label' => 'name'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Orders::class,
            'csrf_protection' => false,
        ]);
    }
}
