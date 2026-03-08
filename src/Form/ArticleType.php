<?php

namespace App\Form;

use App\Entity\Article;
use App\Entity\Famille;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ArticleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('designation', null, ['label' => 'Désignation'])
            ->add('seuil', null, ['label' => 'Seuil'])
            ->add('quantite', null, ['label' => 'Quantité'])
            ->add('famille',EntityType::class,[
                'class' => Famille::class,
                'choice_label' => 'libelle',
                'label' => 'Famille'
                
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Article::class,
        ]);
    }
}
