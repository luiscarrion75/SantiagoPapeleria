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

/* @PrestaShop/Admin/Improve/Design/Cms/Blocks/form.html.twig */
class __TwigTemplate_f46e74449761027c4ad3131006e453bd extends Template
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
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/Cms/Blocks/form.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/Cms/Blocks/form.html.twig"));

        // line 25
        yield "
";
        // line 26
        $this->env->getRuntime("Symfony\\Component\\Form\\FormRenderer")->setTheme((isset($context["cmsPageForm"]) || array_key_exists("cmsPageForm", $context) ? $context["cmsPageForm"] : (function () { throw new RuntimeError('Variable "cmsPageForm" does not exist.', 26, $this->source); })()), ["@PrestaShop/Admin/TwigTemplateForm/prestashop_ui_kit.html.twig"], true);
        // line 27
        yield "
";
        // line 28
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["cmsPageForm"]) || array_key_exists("cmsPageForm", $context) ? $context["cmsPageForm"] : (function () { throw new RuntimeError('Variable "cmsPageForm" does not exist.', 28, $this->source); })()), 'form_start', ["attr" => ["data-id" => ((array_key_exists("cmsPageId", $context)) ? (Twig\Extension\CoreExtension::default((isset($context["cmsPageId"]) || array_key_exists("cmsPageId", $context) ? $context["cmsPageId"] : (function () { throw new RuntimeError('Variable "cmsPageId" does not exist.', 28, $this->source); })()), 0)) : (0))]]);
        yield "
<div class=\"card\">
  <h3 class=\"card-header\">
    ";
        // line 31
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Page", [], "Admin.Shopparameters.Feature"), "html", null, true);
        yield "
  </h3>
  <div class=\"card-body\">
    <div class=\"form-wrapper\">
      ";
        // line 35
        yield $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->searchAndRenderBlock((isset($context["cmsPageForm"]) || array_key_exists("cmsPageForm", $context) ? $context["cmsPageForm"] : (function () { throw new RuntimeError('Variable "cmsPageForm" does not exist.', 35, $this->source); })()), 'widget');
        yield "
    </div>
  </div>

  <div class=\"card-footer d-flex\">
    <a href=\"";
        // line 40
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_cms_pages_index", ["id_cms_category" => (isset($context["cmsCategoryParentId"]) || array_key_exists("cmsCategoryParentId", $context) ? $context["cmsCategoryParentId"] : (function () { throw new RuntimeError('Variable "cmsCategoryParentId" does not exist.', 40, $this->source); })())]), "html", null, true);
        yield "\" class=\"btn btn-outline-secondary\" id=\"cancel-link\">
      ";
        // line 41
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Cancel", [], "Admin.Actions"), "html", null, true);
        yield "
    </a>

    <div class=\"d-none d-lg-flex ml-auto \">
      <button type=\"submit\" class=\"btn btn-primary\" name=\"save-and-preview\" id=\"save-and-preview-button\">
        ";
        // line 46
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Save and preview", [], "Admin.Actions"), "html", null, true);
        yield "
      </button>
      <button type=\"submit\" class=\"btn btn-primary ml-3\" id=\"save-button\">";
        // line 48
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Save", [], "Admin.Actions"), "html", null, true);
        yield "</button>
    </div>

    <div class=\"d-lg-none ml-auto\">
      <div class=\"btn-group dropup\">
        <button type=\"submit\" class=\"btn btn-primary\" id=\"save-button-mobile\">";
        // line 53
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Save", [], "Admin.Actions"), "html", null, true);
        yield "</button>
        <button type=\"button\" class=\"btn btn-primary dropdown-toggle dropdown-toggle-split\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
          <span class=\"sr-only\">";
        // line 55
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Toggle dropdown", [], "Admin.Modules.Feature"), "html", null, true);
        yield "</span>
        </button>
        <div class=\"dropdown-menu dropdown-menu-right\">
          <button type=\"submit\" class=\"dropdown-item\" name=\"save-and-preview\" id=\"save-and-preview-button-mobile\">";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Save and preview", [], "Admin.Actions"), "html", null, true);
        yield "</button>
        </div>
      </div>
    </div>
  </div>

</div>
";
        // line 65
        yield         $this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderBlock((isset($context["cmsPageForm"]) || array_key_exists("cmsPageForm", $context) ? $context["cmsPageForm"] : (function () { throw new RuntimeError('Variable "cmsPageForm" does not exist.', 65, $this->source); })()), 'form_end');
        yield "
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PrestaShop/Admin/Improve/Design/Cms/Blocks/form.html.twig";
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
        return array (  123 => 65,  113 => 58,  107 => 55,  102 => 53,  94 => 48,  89 => 46,  81 => 41,  77 => 40,  69 => 35,  62 => 31,  56 => 28,  53 => 27,  51 => 26,  48 => 25,);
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

{% form_theme cmsPageForm '@PrestaShop/Admin/TwigTemplateForm/prestashop_ui_kit.html.twig' %}

{{ form_start(cmsPageForm, {attr: {'data-id': cmsPageId|default(0)}}) }}
<div class=\"card\">
  <h3 class=\"card-header\">
    {{ 'Page'|trans({}, 'Admin.Shopparameters.Feature') }}
  </h3>
  <div class=\"card-body\">
    <div class=\"form-wrapper\">
      {{ form_widget(cmsPageForm) }}
    </div>
  </div>

  <div class=\"card-footer d-flex\">
    <a href=\"{{ path('admin_cms_pages_index', {id_cms_category: cmsCategoryParentId}) }}\" class=\"btn btn-outline-secondary\" id=\"cancel-link\">
      {{ 'Cancel'|trans({}, 'Admin.Actions') }}
    </a>

    <div class=\"d-none d-lg-flex ml-auto \">
      <button type=\"submit\" class=\"btn btn-primary\" name=\"save-and-preview\" id=\"save-and-preview-button\">
        {{ 'Save and preview'|trans({}, 'Admin.Actions') }}
      </button>
      <button type=\"submit\" class=\"btn btn-primary ml-3\" id=\"save-button\">{{ 'Save'|trans({}, 'Admin.Actions') }}</button>
    </div>

    <div class=\"d-lg-none ml-auto\">
      <div class=\"btn-group dropup\">
        <button type=\"submit\" class=\"btn btn-primary\" id=\"save-button-mobile\">{{ 'Save'|trans({}, 'Admin.Actions') }}</button>
        <button type=\"button\" class=\"btn btn-primary dropdown-toggle dropdown-toggle-split\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
          <span class=\"sr-only\">{{ 'Toggle dropdown'|trans({}, 'Admin.Modules.Feature') }}</span>
        </button>
        <div class=\"dropdown-menu dropdown-menu-right\">
          <button type=\"submit\" class=\"dropdown-item\" name=\"save-and-preview\" id=\"save-and-preview-button-mobile\">{{ 'Save and preview'|trans({}, 'Admin.Actions') }}</button>
        </div>
      </div>
    </div>
  </div>

</div>
{{ form_end(cmsPageForm) }}
", "@PrestaShop/Admin/Improve/Design/Cms/Blocks/form.html.twig", "C:\\xampp\\htdocs\\prestashop\\src\\PrestaShopBundle\\Resources\\views\\Admin\\Improve\\Design\\Cms\\Blocks\\form.html.twig");
    }
}
