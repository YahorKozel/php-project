<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', null, ['label' => 'Adres Email'])
            ->add('displayName', TextType::class, ['label' => 'Nazwa wyświetlana (Imię)'])
            ->add('roles', ChoiceType::class, [
                'label' => 'Poziom uprawnień',
                'choices' => [
                    'Pracownik (Tylko odczyt + dodawanie)' => 'ROLE_WORKER',
                    'Manager (Pełny dostęp)' => 'ROLE_MANAGER',
                ],
                'multiple' => true,
                'expanded' => true,
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Hasło',
                'mapped' => false,
                'required' => $options['is_new'],
                'attr' => ['autocomplete' => 'new-password', 'placeholder' => $options['is_new'] ? '' : 'Zostaw puste, aby nie zmieniać'],
                'constraints' => $options['is_new'] ? [
                    new NotBlank(['message' => 'Wpisz hasło']),
                    new Length(['min' => 5, 'minMessage' => 'Hasło musi mieć min. 5 znaków']),
                ] : [],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'is_new' => false,
        ]);
    }
}