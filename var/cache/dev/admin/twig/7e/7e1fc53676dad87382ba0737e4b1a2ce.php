<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @PrestaShop/Admin/Improve/Design/MailTheme/Blocks/configuration_form.html.twig */
class __TwigTemplate_47b18f489e0b62b79092ed8c740c3628 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'mailThemeConfigurationFormBlock' => [$this, 'block_mailThemeConfigurationFormBlock'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/MailTheme/Blocks/configuration_form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/MailTheme/Blocks/configuration_form.html.twig"));

        // line 25
        $macros["ps"] = $this->macros["ps"] = $this->loadTemplate("@PrestaShop/Admin/macros.html.twig", "@PrestaShop/Admin/Improve/Design/MailTheme/Blocks/configuration_form.html.twig", 25)->unwrap();
        // line 26
        yield "
";
        // line 27
        yield from $this->unwrap()->yieldBlock('mailThemeConfigurationFormBlock', $context, $blocks);
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_mailThemeConfigurationFormBlock(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "mailThemeConfigurationFormBlock"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "mailThemeConfigurationFormBlock"));

        // line 28
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["mailThemeConfigurationForm"]) || array_key_exists("mailThemeConfigurationForm", $context) ? $context["mailThemeConfigurationForm"] : (function () { throw new RuntimeError('Variable "mailThemeConfigurationForm" does not exist.', 28, $this->source); })()), 'form_start', ["action" => $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_mail_theme_save_configuration")]);
        yield "
<div class=\"card\">
  <h3 class=\"card-header\">
    <i class=\"material-icons\">settings</i>
    ";
        // line 32
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Configuration", [], "Admin.Global"), "html", null, true);
        yield "
  </h3>

  <div class=\"card-body\">
    <div class=\"form-wrapper\">
      <div class=\"form-group row\">
        ";
        // line 38
        yield $macros["ps"]->getTemplateForMacro("macro_label_with_help", $context, 38, $this->getSourceContext())->macro_label_with_help(...[$this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Select your default email theme", [], "Admin.Design.Feature"), $this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("This won't regenerate email templates, it only sets the default email theme for future generation (when a language is installed for example).", [], "Admin.Design.Help")]);
        // line 41
        yield "
        <div class=\"col-sm\">
          ";
        // line 43
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mailThemeConfigurationForm"]) || array_key_exists("mailThemeConfigurationForm", $context) ? $context["mailThemeConfigurationForm"] : (function () { throw new RuntimeError('Variable "mailThemeConfigurationForm" does not exist.', 43, $this->source); })()), "defaultTheme", [], "any", false, false, false, 43), 'errors');
        yield "
          ";
        // line 44
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock(CoreExtension::getAttribute($this->env, $this->source, (isset($context["mailThemeConfigurationForm"]) || array_key_exists("mailThemeConfigurationForm", $context) ? $context["mailThemeConfigurationForm"] : (function () { throw new RuntimeError('Variable "mailThemeConfigurationForm" does not exist.', 44, $this->source); })()), "defaultTheme", [], "any", false, false, false, 44), 'widget');
        yield "
        </div>
      </div>
    </div>
  </div>

  <div class=\"card-footer\">
    <div class=\"d-flex justify-content-end\">
      <button class=\"btn btn-primary\" id=\"save-configuration-form\">
        <span>";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Save", [], "Admin.Actions"), "html", null, true);
        yield "</span>
      </button>
    </div>
  </div>
</div>
";
        // line 58
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["mailThemeConfigurationForm"]) || array_key_exists("mailThemeConfigurationForm", $context) ? $context["mailThemeConfigurationForm"] : (function () { throw new RuntimeError('Variable "mailThemeConfigurationForm" does not exist.', 58, $this->source); })()), 'form_end');
        yield "
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PrestaShop/Admin/Improve/Design/MailTheme/Blocks/configuration_form.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  123 => 58,  115 => 53,  103 => 44,  99 => 43,  95 => 41,  93 => 38,  84 => 32,  77 => 28,  54 => 27,  51 => 26,  49 => 25,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{# **
 * Copyright since 2007 PrestaShop SA and Contributors
 * PrestaShop is an International Registered Trademark & Property of PrestaShop SA
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * https://opensource.org/licenses/OSL-3.0
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * DISCLAIMER
 *
 * Do not edit or add to this file if you wish to upgrade PrestaShop to newer
 * versions in the future. If you wish to customize PrestaShop for your
 * needs please refer to https://devdocs.prestashop.com/ for more information.
 *
 * @author    PrestaShop SA and Contributors <contact@prestashop.com>
 * @copyright Since 2007 PrestaShop SA and Contributors
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 * #}
{% import '@PrestaShop/Admin/macros.html.twig' as ps %}

{% block mailThemeConfigurationFormBlock %}
{{ form_start(mailThemeConfigurationForm, {action: path('admin_mail_theme_save_configuration')}) }}
<div class=\"card\">
  <h3 class=\"card-header\">
    <i class=\"material-icons\">settings</i>
    {{ 'Configuration'|trans({}, 'Admin.Global') }}
  </h3>

  <div class=\"card-body\">
    <div class=\"form-wrapper\">
      <div class=\"form-group row\">
        {{ ps.label_with_help(
          ('Select your default email theme'|trans({}, 'Admin.Design.Feature')),
          ('This won\\'t regenerate email templates, it only sets the default email theme for future generation (when a language is installed for example).'|trans({}, 'Admin.Design.Help'))
        ) }}
        <div class=\"col-sm\">
          {{ form_errors(mailThemeConfigurationForm.defaultTheme) }}
          {{ form_widget(mailThemeConfigurationForm.defaultTheme) }}
        </div>
      </div>
    </div>
  </div>

  <div class=\"card-footer\">
    <div class=\"d-flex justify-content-end\">
      <button class=\"btn btn-primary\" id=\"save-configuration-form\">
        <span>{{ 'Save'|trans({}, 'Admin.Actions') }}</span>
      </button>
    </div>
  </div>
</div>
{{ form_end(mailThemeConfigurationForm) }}
{% endblock %}
", "@PrestaShop/Admin/Improve/Design/MailTheme/Blocks/configuration_form.html.twig", "C:\\xampp\\htdocs\\prestashop\\src\\PrestaShopBundle\\Resources\\views\\Admin\\Improve\\Design\\MailTheme\\Blocks\\configuration_form.html.twig");
    }
}
