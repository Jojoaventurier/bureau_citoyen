<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\All; // IMPORTANT pour le multiple
use Symfony\Component\Validator\Constraints\File;

class ScrutinImportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('scrutinFile', FileType::class, [
                'label' => 'Fichiers Scrutins (JSON)',
                'mapped' => false,
                'multiple' => true, 
                'constraints' => [
                    // On entoure la contrainte File par All() car on reçoit un tableau
                    new All([
                        'constraints' => [
                            new File([
                                'maxSize' => '5M', // Augmenté un peu car certains JSON sont lourds
                                'mimeTypes' => ['application/json', 'text/plain'],
                                'mimeTypesMessage' => 'Veuillez uploader des fichiers JSON valides',
                            ])
                        ]
                    ])
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
        'csrf_protection' => false, // ⚠️ Désactive la sécu CSRF (temporaire !)
    ]);
    }
}