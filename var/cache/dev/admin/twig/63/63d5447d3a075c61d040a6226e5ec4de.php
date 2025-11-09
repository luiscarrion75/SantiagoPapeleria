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

/* @PrestaShop/Admin/Improve/Design/Cms/Blocks/breadcrumb.html.twig */
class __TwigTemplate_2b686590f42b3ac293856df2e7d7d001 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/Cms/Blocks/breadcrumb.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/Cms/Blocks/breadcrumb.html.twig"));

        // line 25
        yield "
";
        // line 26
        if ( !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (isset($context["cmsPageView"]) || array_key_exists("cmsPageView", $context) ? $context["cmsPageView"] : (function () { throw new RuntimeError('Variable "cmsPageView" does not exist.', 26, $this->source); })()), "breadcrumb_tree", [], "any", false, false, false, 26))) {
            // line 27
            yield "  <div class=\"card\">
    <div class=\"card-body\">
      <nav>
        <ol class=\"breadcrumb\">
          ";
            // line 31
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["cmsPageView"]) || array_key_exists("cmsPageView", $context) ? $context["cmsPageView"] : (function () { throw new RuntimeError('Variable "cmsPageView" does not exist.', 31, $this->source); })()), "breadcrumb_tree", [], "any", false, false, false, 31));
            foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
                // line 32
                yield "            <li class=\"breadcrumb-item\">
              ";
                // line 33
                $context["cmsPageRouteParameters"] = [];
                // line 34
                yield "
              ";
                // line 35
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["category"], "cmsPageCategoryId", [], "any", false, false, false, 35), "value", [], "any", false, false, false, 35) != CoreExtension::getAttribute($this->env, $this->source, (isset($context["cmsPageView"]) || array_key_exists("cmsPageView", $context) ? $context["cmsPageView"] : (function () { throw new RuntimeError('Variable "cmsPageView" does not exist.', 35, $this->source); })()), "root_category_id", [], "any", false, false, false, 35))) {
                    // line 36
                    yield "                ";
                    $context["cmsPageRouteParameters"] = ["id_cms_category" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["category"], "cmsPageCategoryId", [], "any", false, false, false, 36), "value", [], "any", false, false, false, 36)];
                    // line 37
                    yield "              ";
                }
                // line 38
                yield "
              <a href=\"";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_cms_pages_index", (isset($context["cmsPageRouteParameters"]) || array_key_exists("cmsPageRouteParameters", $context) ? $context["cmsPageRouteParameters"] : (function () { throw new RuntimeError('Variable "cmsPageRouteParameters" does not exist.', 39, $this->source); })())), "html", null, true);
                yield "\">
                ";
                // line 40
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 40), "html", null, true);
                yield "
              </a>
            </li>
          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['category'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 44
            yield "        </ol>
      </nav>
    </div>
  </div>
";
        }
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@PrestaShop/Admin/Improve/Design/Cms/Blocks/breadcrumb.html.twig";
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
        return array (  96 => 44,  86 => 40,  82 => 39,  79 => 38,  76 => 37,  73 => 36,  71 => 35,  68 => 34,  66 => 33,  63 => 32,  59 => 31,  53 => 27,  51 => 26,  48 => 25,);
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

{% if cmsPageView.breadcrumb_tree is not empty %}
  <div class=\"card\">
    <div class=\"card-body\">
      <nav>
        <ol class=\"breadcrumb\">
          {% for category in cmsPageView.breadcrumb_tree %}
            <li class=\"breadcrumb-item\">
              {% set cmsPageRouteParameters = {} %}

              {% if category.cmsPageCategoryId.value != cmsPageView.root_category_id %}
                {% set cmsPageRouteParameters = {id_cms_category: category.cmsPageCategoryId.value} %}
              {% endif %}

              <a href=\"{{ path('admin_cms_pages_index', cmsPageRouteParameters) }}\">
                {{ category.name }}
              </a>
            </li>
          {% endfor %}
        </ol>
      </nav>
    </div>
  </div>
{% endif %}
", "@PrestaShop/Admin/Improve/Design/Cms/Blocks/breadcrumb.html.twig", "C:\\xampp\\htdocs\\prestashop\\src\\PrestaShopBundle\\Resources\\views\\Admin\\Improve\\Design\\Cms\\Blocks\\breadcrumb.html.twig");
    }
}
