<?php

namespace App\Form;

use App\Entity\Company;
use App\Entity\InternshipOffer;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class InternshipOfferType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class)
            ->add('description', TextareaType::class, [
                'required' => false,
                'help' => 'Write a description, or upload a PDF catalog below. You can use both.',
                'attr' => ['rows' => 6],
            ])
            ->add('catalogFile', FileType::class, [
                'label' => 'PDF catalog',
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File(
                        maxSize: '10M',
                        mimeTypes: ['application/pdf'],
                        mimeTypesMessage: 'Please upload a PDF file.',
                    ),
                ],
            ])
            ->add('company', EntityType::class, [
                'class' => Company::class,
                'choice_label' => 'name',
            ])
            ->add('type', ChoiceType::class, [
                'choices' => [
                    'Initiation' => InternshipOffer::TYPE_INITIATION,
                    'PFE tech' => InternshipOffer::TYPE_PFE_TECH,
                    'PFE ing' => InternshipOffer::TYPE_PFE_ING,
                    'PFE perfectionnement' => InternshipOffer::TYPE_PFE_PERFECTIONNEMENT,
                ],
            ])
            ->add('startDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('endDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('durationWeeks', IntegerType::class)
            ->add('city', TextType::class)
            ->add('nbStudents', IntegerType::class)
            ->add('skillsText', TextType::class, [
                'label' => 'Skills',
                'mapped' => false,
                'required' => false,
                'help' => 'Separate skills with commas, for example: PHP, Symfony, Docker. New skills are added automatically.',
                'attr' => [
                    'list' => 'skill-list',
                    'placeholder' => 'PHP, Symfony, Docker',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => InternshipOffer::class]);
    }
}
