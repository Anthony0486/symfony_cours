<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class ProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $inputClass = 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:bg-white transition';
        $fileInputClass = 'block w-full text-sm text-slate-600 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:bg-white file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 file:cursor-pointer transition';
        $labelClass = 'block text-sm font-semibold text-slate-700 mb-1.5';
        $buttonClass = 'w-full py-3 px-6 bg-sky-600 text-white font-semibold rounded-xl shadow-md hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition cursor-pointer';

        $builder
            ->add('firstname', TextType::class, [
                'label' => 'Modifier votre Prénom',
                'required' => true,
                'label_attr' => ['class' => $labelClass],
                'attr' => [
                    'class' => $inputClass,
                    'placeholder' => 'Ex : Jean',
                ],
            ])
            ->add('lastname', TextType::class, [
                'label' => 'Modifier votre Nom',
                'required' => true,
                'label_attr' => ['class' => $labelClass],
                'attr' => [
                    'class' => $inputClass,
                    'placeholder' => 'Ex : Dupont',
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Modifier votre Adresse e-mail',
                'required' => true,
                'label_attr' => ['class' => $labelClass],
                'attr' => [
                    'class' => $inputClass,
                    'placeholder' => 'jean.dupont@exemple.fr',
                ],
            ])
            ->add('icon', FileType::class, [
                'label' => 'Modifier votre image de profil (PNG / JPG)',
                'mapped' => false,
                'required' => false,
                'label_attr' => ['class' => $labelClass],
                'attr' => [
                    'class' => $fileInputClass,
                    'accept' => 'image/png,image/jpeg',
                ],
                'constraints' => [
                    new Assert\File(
                        maxSize: '1024k',
                        extensions: ['png', 'jpg', 'jpeg'],
                        extensionsMessage: 'Veuillez envoyer une image valide (PNG ou JPG).',
                    ),
                ],
            ])
            ->add('edit', SubmitType::class, [
                'label' => 'Éditer',
                'attr' => [
                    'class' => $buttonClass,
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}