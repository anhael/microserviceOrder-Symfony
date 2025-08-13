<?php

namespace App\Form;

use App\Entity\Orders;
use App\Entity\OrderLine;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class OrderLineType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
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
            ->add('eventId', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('ticketTypeId', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('qty', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('priceUnit', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('priceReduce', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('priceSubtotal', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('discount', IntegerType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                ],
                'required' => true,
            ])
            ->add('section', TextType::class, [
                'constraints' => [
                    new NotBlank(['message' => 'Le nom de la catégorie est obligatoire.']),
                    new Length([
                        'min' => 3,
                        'max' => 3,
                        'exactMessage' => 'Le champ doit contenir exactement {{ limit }} caractères.',
                    ]),
                ],
            ])
            ->add('place')
            ->add('isAdmission')
            ->add('orders', EntityType::class, [
                'class' => Orders::class,
                'choice_label' => 'name'
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => OrderLine::class,
            'csrf_protection' => false,
        ]);
    }
}
