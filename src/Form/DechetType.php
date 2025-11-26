<?php

namespace App\Form;

use App\Entity\Dechet;
use App\Entity\DechetVendu;
use App\Entity\PointRecyclage;
use App\Entity\TransporteurDechet;
use App\Entity\TypeDechet;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class DechetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('designation')
            ->add('poids')
            ->add('dateDepot')
            ->add('typeDechet', EntityType::class, [
                'class' => TypeDechet::class,
                'choice_label' => 'id',
            ])
            ->add('pointRecyclage', EntityType::class, [
                'class' => PointRecyclage::class,
                'choice_label' => 'id',
            ])
            ->add('userDepot', EntityType::class, [
                'class' => User::class,
                'choice_label' => 'id',
            ])
            ->add('transporteur', EntityType::class, [
                'class' => TransporteurDechet::class,
                'choice_label' => 'id',
            ])
            ->add('dechetVendu', EntityType::class, [
                'class' => DechetVendu::class,
                'choice_label' => 'id',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Dechet::class,
        ]);
    }
}
