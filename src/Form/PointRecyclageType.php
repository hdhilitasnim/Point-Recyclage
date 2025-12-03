<?php

namespace App\Form;

use App\Entity\PointRecyclage;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PointRecyclageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nomPoint', null, [
                'label' => 'Nom du point de recyclage',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Point Centre-Ville'
                ]
            ])
            ->add('adresse', TextareaType::class, [
                'label' => 'Adresse complète (physique)',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4,
                    'placeholder' => "Exemple :\n15 Rue de la République\n75001 PARIS\n(Entrée côté cour, bâtiment A)",
                    'style' => 'font-family: monospace; line-height: 1.5;'
                ],
                'help' => 'Indiquez l\'adresse physique exacte pour la localisation'
            ])
            ->add('capaciteMax', NumberType::class, [
                'label' => 'Capacité maximale (kg)',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                    'min' => 0.01,
                    'step' => '0.01',
                    'placeholder' => 'Ex: 1000',
                    'id' => 'capacite_max'
                ]
            ])
            ->add('capaciteActuelle', NumberType::class, [
                'label' => 'Capacité actuelle (kg)',
                'html5' => true,
                'attr' => [
                    'class' => 'form-control',
                    'min' => 0,
                    'step' => '0.01',
                    'placeholder' => 'Ex: 450',
                    'id' => 'capacite_actuelle'
                ]
            ])
            ->add('statut', TextType::class, [
                'label' => 'Statut (calculé automatiquement)',
                'disabled' => true,
                'attr' => [
                    'class' => 'form-control',
                    'readonly' => true,
                    'id' => 'statut_field'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => PointRecyclage::class,
        ]);
    }
}