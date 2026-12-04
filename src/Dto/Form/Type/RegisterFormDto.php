<?php

declare(strict_types=1);

namespace App\Dto\Form\Type;

use App\Enum\Fruit;
use Symfony\Component\Form\Attribute\AsFormType;
use Symfony\Component\Form\Attribute\FormField;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\CountryType;
use Symfony\Component\Form\Extension\Core\Type\CurrencyType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Since Symfony 8.2, a form can be declared with attributes on its data class: no form
 * type class is needed, use this class as the form type in createForm(). The buttons are
 * in the template, as recommended by the Symfony best practices.
 *
 * The client-side validation is disabled in the Twig template, you can also disable it
 * here with: #[AsFormType(options: ['attr' => ['novalidate' => 'novalidate']])].
 *
 * @see FormAction
 * @see templates/App/Controller/FormAction.html.twig
 * @see https://www.strangebuzz.com/en/blog/disable-the-html5-validation-of-all-your-symfony-forms-with-a-feature-flag
 */
#[AsFormType]
final class RegisterFormDto
{
    // no type given: it is guessed (TextType here)
    #[FormField]
    #[Assert\NotBlank]
    public ?string $name = null;

    #[FormField(EmailType::class)]
    #[Assert\NotBlank]
    #[Assert\Email]
    public ?string $email = null;

    #[FormField(CountryType::class)]
    #[Assert\NotNull]
    #[Assert\Country]
    public ?string $country = null;

    #[FormField(CurrencyType::class)]
    #[Assert\NotNull]
    #[Assert\Currency]
    public ?string $currency = null;

    #[FormField(BirthdayType::class, ['widget' => 'single_text', 'input' => 'datetime_immutable'])]
    #[Assert\NotNull]
    #[Assert\LessThanOrEqual('today')]
    public ?\DateTimeImmutable $birthday = null;

    #[FormField(EnumType::class, ['class' => Fruit::class, 'placeholder' => 'Choose a fruit'])]
    #[Assert\NotNull]
    public ?Fruit $fruit = null;
}
