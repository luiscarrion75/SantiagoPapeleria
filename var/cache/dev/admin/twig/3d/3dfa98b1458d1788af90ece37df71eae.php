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

/* @PrestaShop/Admin/Improve/Design/positions.html.twig */
class __TwigTemplate_a94d6c22d768d453bf8cdd35486b627e extends Template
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

        $this->blocks = [
            'content' => [$this, 'block_content'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 25
        return "@PrestaShop/Admin/layout.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/positions.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@PrestaShop/Admin/Improve/Design/positions.html.twig"));

        $this->parent = $this->loadTemplate("@PrestaShop/Admin/layout.html.twig", "@PrestaShop/Admin/Improve/Design/positions.html.twig", 25);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 28
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "content"));

        // line 29
        yield "    ";
        if ((isset($context["isSingleShopContext"]) || array_key_exists("isSingleShopContext", $context) ? $context["isSingleShopContext"] : (function () { throw new RuntimeError('Variable "isSingleShopContext" does not exist.', 29, $this->source); })())) {
            // line 30
            yield "      <div class=\"row\">
        <div class=\"col-md-3 order-first order-md-last\">
          <div class=\"card\" id=\"modules-position-selection-panel\">
            <h3 class=\"card-header\">
              <i class=\"material-icons\">check</i>
              ";
            // line 35
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Selection", [], "Admin.Global"), "html", null, true);
            yield "</h3>
            <div class=\"card-body\">
              <p>
                <span id=\"modules-position-single-selection\">";
            // line 38
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("1 module selected", [], "Admin.Design.Feature"), "html", null, true);
            yield "</span>
                <span id=\"modules-position-multiple-selection\">
                  <span id=\"modules-position-selection-count\"></span>
                  ";
            // line 41
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("modules selected", [], "Admin.Design.Feature"), "html", null, true);
            yield "
                </span>
              </p>
              <div>
                <button class=\"btn btn-primary\">
                  <i class=\"icon-remove\"></i>
                  ";
            // line 47
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Unhook the selection", [], "Admin.Design.Feature"), "html", null, true);
            yield "</button>
              </div>
            </div>
          </div>
        </div>
        <div class=\"col-md-9 order-md-first\">
          <div class=\"card card-body\">
            <div class=\"card bg-light p-3\">
              <form id=\"position-filters\">
                <div class=\"row\">
                  <div class=\"col-lg-6 mb-2\">
                    <div class=\"row align-items-center\">
                      <label class=\"form-control-label col-md-4 text-left text-lg-center\">";
            // line 59
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Show", [], "Admin.Actions"), "html", null, true);
            yield "</label>
                      <div class=\"col-md-8\">
                        <select id=\"show-modules\" class=\"filter\">
                          <option value=\"all\">";
            // line 62
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("All modules", [], "Admin.Design.Feature"), "html", null, true);
            yield "&nbsp;</option>
                          ";
            // line 63
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["modules"]) || array_key_exists("modules", $context) ? $context["modules"] : (function () { throw new RuntimeError('Variable "modules" does not exist.', 63, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["module"]) {
                // line 64
                yield "                            <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["module"], "id", [], "any", false, false, false, 64), "html", null, true);
                yield "\" ";
                if (((isset($context["selectedModule"]) || array_key_exists("selectedModule", $context) ? $context["selectedModule"] : (function () { throw new RuntimeError('Variable "selectedModule" does not exist.', 64, $this->source); })()) == CoreExtension::getAttribute($this->env, $this->source, $context["module"], "id", [], "any", false, false, false, 64))) {
                    yield " selected=\"selected\" ";
                }
                yield ">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["module"], "displayName", [], "any", false, false, false, 64), "html", null, true);
                yield "</option>
                          ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['module'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 66
            yield "                        </select>
                      </div>
                    </div>
                  </div>

                  <div class=\"col-lg-6 mb-2\">
                    <div class=\"row align-items-center\">
                      <label class=\"form-control-label col-md-4 text-left text-lg-center\">";
            // line 73
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Search for a hook", [], "Admin.Design.Feature"), "html", null, true);
            yield "</label>
                      <div class=\"input-group col-md-8\">
                        <div class=\"input-group-prepend\">
                          <div class=\"input-group-text\">
                            <i class=\"material-icons\">search</i>
                          </div>
                        </div>
                        <input type=\"text\" class=\"form-control\" id=\"hook-search\" name=\"hook-search\" placeholder=\"\">
                      </div>
                    </div>
                  </div>
                </div>

                <p class=\"checkbox mt-3 mb-0\">
                  <label class=\"form-control-label\" for=\"hook-position\">
                    <input type=\"checkbox\" id=\"hook-position\"/>
                    <label class=\"selectbox\" for=\"hook-position\">
                      <i class=\"material-icons done\">done</i>
                    </label>
                    ";
            // line 92
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Display non-positionable hooks", [], "Admin.Design.Feature"), "html", null, true);
            yield "
                  </label>
                </p>
              </form>
            </div>

            <form id=\"module-positions-form\" method=\"post\"
                  action=\"";
            // line 99
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_modules_positions_unhook");
            yield "\"
                  data-update-url=\"";
            // line 100
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("api_improve_design_positions_update");
            yield "\"
                  data-togglestatus-url=\"";
            // line 101
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_modules_positions_toggle_status");
            yield "\">
              ";
            // line 102
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["hooks"]) || array_key_exists("hooks", $context) ? $context["hooks"] : (function () { throw new RuntimeError('Variable "hooks" does not exist.', 102, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["hook"]) {
                // line 103
                yield "                <section
                  class=\"hook-panel";
                // line 104
                if ( !CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "position", [], "array", false, false, false, 104)) {
                    yield " hook-position";
                } else {
                    yield " hook-visible";
                }
                yield "\" ";
                if ( !CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "position", [], "array", false, false, false, 104)) {
                    yield " style=\"display:none;\" ";
                }
                // line 105
                yield "                  data-hook-name=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "name", [], "array", false, false, false, 105), "html", null, true);
                yield "\">
                  <a name=\"";
                // line 106
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "name", [], "array", false, false, false, 106), "html", null, true);
                yield "\"></a>
                  <header class=\"hook-panel-header\">
                    <span class=\"hook-status\">
                      <input class=\"switch-input-md hook-switch-action\"
                             data-toggle=\"switch\"
                             data-hook-id=\"";
                // line 111
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 111), "html", null, true);
                yield "\"
                             type=\"checkbox\"
                             value=\"";
                // line 113
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "active", [], "array", false, false, false, 113), "html", null, true);
                yield "\"
                             ";
                // line 114
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "active", [], "array", false, false, false, 114)) ? ("checked=\"checked\"") : (""));
                yield "
                      />
                    </span>
                    <span class=\"hook-name\">";
                // line 117
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "name", [], "array", false, false, false, 117), "html", null, true);
                yield "</span>
                    ";
                // line 118
                if (CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "title", [], "array", true, true, false, 118)) {
                    // line 119
                    yield "                      <span class=\"help-box\" data-toggle=\"popover\" data-trigger=\"hover\" data-html=\"true\" data-content=\"";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "title", [], "array", false, false, false, 119), "html", null, true);
                    yield "\" data-placement=\"top\">
 </span>
                    ";
                }
                // line 122
                yield "                    <label class=\"badge badge-pill float-right\">
                      ";
                // line 123
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 123) && (isset($context["isSingleShopContext"]) || array_key_exists("isSingleShopContext", $context) ? $context["isSingleShopContext"] : (function () { throw new RuntimeError('Variable "isSingleShopContext" does not exist.', 123, $this->source); })()))) {
                    // line 124
                    yield "                        <input type=\"checkbox\" class=\"hook-checker\"
                               id=\"Ghook";
                    // line 125
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 125), "html", null, true);
                    yield "\"
                               data-hook-id=\"";
                    // line 126
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 126), "html", null, true);
                    yield "\"
                        />
                        <label class=\"selectbox\" for=\"Ghook";
                    // line 128
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 128), "html", null, true);
                    yield "\">
                          <i class=\"material-icons done\">done</i>
                        </label>
                      ";
                }
                // line 132
                yield "
                      ";
                // line 133
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 133), "html", null, true);
                yield "
                      ";
                // line 134
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans((((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 134) > 1)) ? ("Modules") : ("Module")), [], "Admin.Global"), "html", null, true);
                yield "
                    </label>

                    ";
                // line 137
                if (CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "description", [], "array", true, true, false, 137)) {
                    // line 138
                    yield "                      <div class=\"hook_description\">";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "description", [], "array", false, false, false, 138), "html", null, true);
                    yield "</div>
                    ";
                }
                // line 140
                yield "                  </header>

                  ";
                // line 142
                if (CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 142)) {
                    // line 143
                    yield "                    <section class=\"module-list";
                    if ( !CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "active", [], "array", false, false, false, 143)) {
                        yield "-disabled";
                    }
                    yield "\">
                      <ul class=\"list-unstyled";
                    // line 144
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 144) > 1)) {
                        yield " sortable";
                    }
                    yield "\">
                        ";
                    // line 145
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules", [], "array", false, false, false, 145), function ($__module__) use ($context, $macros) { $context["module"] = $__module__; return CoreExtension::getAttribute($this->env, $this->source, ($context["modules"] ?? null), CoreExtension::getAttribute($this->env, $this->source, $context["module"], "id_module", [], "array", false, false, false, 145), [], "array", true, true, false, 145); }));
                    $context['loop'] = [
                      'parent' => $context['_parent'],
                      'index0' => 0,
                      'index'  => 1,
                      'first'  => true,
                    ];
                    if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                        $length = count($context['_seq']);
                        $context['loop']['revindex0'] = $length - 1;
                        $context['loop']['revindex'] = $length;
                        $context['loop']['length'] = $length;
                        $context['loop']['last'] = 1 === $length;
                    }
                    foreach ($context['_seq'] as $context["_key"] => $context["module"]) {
                        // line 146
                        yield "                          ";
                        $context["moduleInstance"] = CoreExtension::getAttribute($this->env, $this->source, (isset($context["modules"]) || array_key_exists("modules", $context) ? $context["modules"] : (function () { throw new RuntimeError('Variable "modules" does not exist.', 146, $this->source); })()), CoreExtension::getAttribute($this->env, $this->source, $context["module"], "id_module", [], "array", false, false, false, 146), [], "array", false, false, false, 146);
                        // line 147
                        yield "                          <li id=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 147) . "_") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 147, $this->source); })()), "id", [], "any", false, false, false, 147)), "html", null, true);
                        yield "\"
                              class=\"module-position-";
                        // line 148
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 148, $this->source); })()), "id", [], "any", false, false, false, 148), "html", null, true);
                        yield " module-item";
                        if ((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 148) >= 2)) {
                            yield " draggable";
                        }
                        yield "\">

                            <div class=\"module-column-select\">
                              <i class=\"material-icons drag_indicator\">drag_indicator</i>
                              <input type=\"checkbox\"
                                     id=\"selecterbox";
                        // line 153
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 153) . "_") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 153, $this->source); })()), "id", [], "any", false, false, false, 153)), "html", null, true);
                        yield "\"
                                     data-hook-id=\"";
                        // line 154
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 154), "html", null, true);
                        yield "\"
                                     data-hook-module=\"";
                        // line 155
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 155, $this->source); })()), "name", [], "any", false, false, false, 155), "html", null, true);
                        yield "\"
                                     class=\"modules-position-checkbox hook";
                        // line 156
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 156), "html", null, true);
                        yield "\"
                                     name=\"unhooks[]\"
                                     value=\"";
                        // line 158
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 158) . "_") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 158, $this->source); })()), "id", [], "any", false, false, false, 158)), "html", null, true);
                        yield "\"
                              />
                              <label class=\"selectbox\" for=\"selecterbox";
                        // line 160
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 160) . "_") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 160, $this->source); })()), "id", [], "any", false, false, false, 160)), "html", null, true);
                        yield "\">
                                <i class=\"material-icons done\">done</i>
                              </label>
                            </div>

                            <div class=\"module-column-icon\">
                              <img src=\"";
                        // line 166
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl((("../modules/" . CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 166, $this->source); })()), "name", [], "any", false, false, false, 166)) . "/logo.png")), "html", null, true);
                        yield "\" alt=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 166, $this->source); })()), "displayName", [], "any", false, false, false, 166));
                        yield "\"/>
                            </div>

                            <div class=\"module-column-infos\">
                              <span class=\"module-name\">
                                ";
                        // line 171
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 171, $this->source); })()), "displayName", [], "any", false, false, false, 171));
                        yield "
                                ";
                        // line 172
                        if (CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 172, $this->source); })()), "version", [], "any", false, false, false, 172)) {
                            // line 173
                            yield "                                  <small class=\"text-muted\">&nbsp;-&nbsp;";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::sprintf("v%s", CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 173, $this->source); })()), "version", [], "any", false, false, false, 173)), "html", null, true);
                            yield "</small>
                                ";
                        }
                        // line 175
                        yield "                              </span>
                            </div>

                            <div class=\"module-column-description";
                        // line 178
                        if (( !(isset($context["selectedModule"]) || array_key_exists("selectedModule", $context) ? $context["selectedModule"] : (function () { throw new RuntimeError('Variable "selectedModule" does not exist.', 178, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 178) > 1))) {
                            yield " hasColumnPosition";
                        }
                        yield " d-none d-md-table-cell\">
                              <span class=\"module-description\">";
                        // line 179
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 179, $this->source); })()), "description", [], "any", false, false, false, 179));
                        yield "</span>
                            </div>

                            ";
                        // line 182
                        if (( !(isset($context["selectedModule"]) || array_key_exists("selectedModule", $context) ? $context["selectedModule"] : (function () { throw new RuntimeError('Variable "selectedModule" does not exist.', 182, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 182) > 1))) {
                            // line 183
                            yield "                              <div class=\"btn-toolbar text-center module-column-position";
                            if ((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "modules_count", [], "array", false, false, false, 183) >= 2)) {
                                yield " dragHandle";
                            }
                            yield "\"
                                   id=\"td_";
                            // line 184
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(((CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 184) . "_") . CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 184, $this->source); })()), "id", [], "any", false, false, false, 184)), "html", null, true);
                            yield "\">
                                <div class=\"btn-group\">
                                  <span class=\"index-position\">";
                            // line 186
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 186), "html", null, true);
                            yield "</span>
                                </div>
                              </div>
                            ";
                        }
                        // line 190
                        yield "
                            <div class=\"module-column-actions\">
                              <div class=\"btn-group\">
                                ";
                        // line 193
                        $context["linkParams"] = ["id_module" => CoreExtension::getAttribute($this->env, $this->source,                         // line 194
(isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 194, $this->source); })()), "id", [], "any", false, false, false, 194), "id_hook" => CoreExtension::getAttribute($this->env, $this->source,                         // line 195
$context["hook"], "id_hook", [], "array", false, false, false, 195), "editGraft" => 1];
                        // line 198
                        yield "                                ";
                        if ((isset($context["selectedModule"]) || array_key_exists("selectedModule", $context) ? $context["selectedModule"] : (function () { throw new RuntimeError('Variable "selectedModule" does not exist.', 198, $this->source); })())) {
                            // line 199
                            yield "                                  ";
                            $context["linkParams"] = Twig\Extension\CoreExtension::merge((isset($context["linkParams"]) || array_key_exists("linkParams", $context) ? $context["linkParams"] : (function () { throw new RuntimeError('Variable "linkParams" does not exist.', 199, $this->source); })()), ["show_modules" => (isset($context["selectedModule"]) || array_key_exists("selectedModule", $context) ? $context["selectedModule"] : (function () { throw new RuntimeError('Variable "selectedModule" does not exist.', 199, $this->source); })())]);
                            // line 200
                            yield "                                ";
                        }
                        // line 201
                        yield "
                                <a class=\"btn tooltip-link\" href=\"";
                        // line 202
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['PrestaShopBundle\Twig\LayoutExtension']->getAdminLink("AdminModulesPositions", true, (isset($context["linkParams"]) || array_key_exists("linkParams", $context) ? $context["linkParams"] : (function () { throw new RuntimeError('Variable "linkParams" does not exist.', 202, $this->source); })())), "html", null, true);
                        yield "\"
                                   aria-label=\"";
                        // line 203
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Edit", [], "Admin.Actions"), "html", null, true);
                        yield "\" title=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Edit", [], "Admin.Actions"), "html", null, true);
                        yield "\">
                                  <i class=\"material-icons\">edit</i>
                                </a>

                                <a class=\"btn tooltip-link dropdown-toggle dropdown-toggle-dots dropdown-toggle-split no-rotate\"
                                   data-toggle=\"dropdown\"
                                   aria-haspopup=\"true\"
                                   aria-expanded=\"false\"
                                   data-reference=\"parent\">
                                </a>
                                <div class=\"dropdown-menu\">
                                  <a class=\"dropdown-item\" href=\"";
                        // line 214
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("admin_modules_positions_unhook", ["moduleId" => CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 214, $this->source); })()), "id", [], "any", false, false, false, 214), "hookId" => CoreExtension::getAttribute($this->env, $this->source, $context["hook"], "id_hook", [], "array", false, false, false, 214)]), "html", null, true);
                        yield "\">
                                    <i class=\"material-icons\">indeterminate_check_box</i>
                                    ";
                        // line 216
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Unhook", [], "Admin.Design.Feature"), "html", null, true);
                        yield "
                                  </a>
                                </div>
                              </div>
                            </div>

                            <div class=\"module-column-description d-block d-md-none w-100\">
                              <span class=\"module-description\">";
                        // line 223
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["moduleInstance"]) || array_key_exists("moduleInstance", $context) ? $context["moduleInstance"] : (function () { throw new RuntimeError('Variable "moduleInstance" does not exist.', 223, $this->source); })()), "description", [], "any", false, false, false, 223));
                        yield "</span>
                            </div>
                          </li>
                        ";
                        ++$context['loop']['index0'];
                        ++$context['loop']['index'];
                        $context['loop']['first'] = false;
                        if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                            --$context['loop']['revindex0'];
                            --$context['loop']['revindex'];
                            $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                        }
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['module'], $context['_parent'], $context['loop']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 227
                    yield "                      </ul>
                    </section>
                  ";
                }
                // line 230
                yield "                </section>
              ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['hook'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 232
            yield "
              <div id=\"unhook-button-position-bottom\">
                <button type=\"submit\" class=\"btn btn-default\" name=\"unhookform\">
                  <i class=\"material-icons\">indeterminate_check_box</i>
                  ";
            // line 236
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Unhook the selection", [], "Admin.Design.Feature"), "html", null, true);
            yield "
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    ";
        } else {
            // line 244
            yield "      <p class=\"alert alert-info alert-can-move\">
        ";
            // line 245
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\TranslationExtension']->trans("Note that this page is available in a single shop context only. Switch context to work on it.", [], "Admin.Notifications.Info"), "html", null, true);
            yield "
      </p>
    ";
        }
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 250
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 251
        yield "  ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
  <script src=\"";
        // line 252
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("themes/new-theme/public/improve_design_positions.bundle.js"), "html", null, true);
        yield "\"></script>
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
        return "@PrestaShop/Admin/Improve/Design/positions.html.twig";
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
        return array (  594 => 252,  589 => 251,  576 => 250,  561 => 245,  558 => 244,  547 => 236,  541 => 232,  534 => 230,  529 => 227,  511 => 223,  501 => 216,  496 => 214,  480 => 203,  476 => 202,  473 => 201,  470 => 200,  467 => 199,  464 => 198,  462 => 195,  461 => 194,  460 => 193,  455 => 190,  448 => 186,  443 => 184,  436 => 183,  434 => 182,  428 => 179,  422 => 178,  417 => 175,  411 => 173,  409 => 172,  405 => 171,  395 => 166,  386 => 160,  381 => 158,  376 => 156,  372 => 155,  368 => 154,  364 => 153,  352 => 148,  347 => 147,  344 => 146,  327 => 145,  321 => 144,  314 => 143,  312 => 142,  308 => 140,  302 => 138,  300 => 137,  294 => 134,  290 => 133,  287 => 132,  280 => 128,  275 => 126,  271 => 125,  268 => 124,  266 => 123,  263 => 122,  256 => 119,  254 => 118,  250 => 117,  244 => 114,  240 => 113,  235 => 111,  227 => 106,  222 => 105,  212 => 104,  209 => 103,  205 => 102,  201 => 101,  197 => 100,  193 => 99,  183 => 92,  161 => 73,  152 => 66,  137 => 64,  133 => 63,  129 => 62,  123 => 59,  108 => 47,  99 => 41,  93 => 38,  87 => 35,  80 => 30,  77 => 29,  64 => 28,  41 => 25,);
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
{% extends '@PrestaShop/Admin/layout.html.twig' %}
{% trans_default_domain 'Admin.Design.Feature' %}

{% block content %}
    {% if isSingleShopContext %}
      <div class=\"row\">
        <div class=\"col-md-3 order-first order-md-last\">
          <div class=\"card\" id=\"modules-position-selection-panel\">
            <h3 class=\"card-header\">
              <i class=\"material-icons\">check</i>
              {{ 'Selection'|trans({}, 'Admin.Global') }}</h3>
            <div class=\"card-body\">
              <p>
                <span id=\"modules-position-single-selection\">{{ '1 module selected'|trans }}</span>
                <span id=\"modules-position-multiple-selection\">
                  <span id=\"modules-position-selection-count\"></span>
                  {{ 'modules selected'|trans({}, 'Admin.Design.Feature') }}
                </span>
              </p>
              <div>
                <button class=\"btn btn-primary\">
                  <i class=\"icon-remove\"></i>
                  {{ 'Unhook the selection'|trans }}</button>
              </div>
            </div>
          </div>
        </div>
        <div class=\"col-md-9 order-md-first\">
          <div class=\"card card-body\">
            <div class=\"card bg-light p-3\">
              <form id=\"position-filters\">
                <div class=\"row\">
                  <div class=\"col-lg-6 mb-2\">
                    <div class=\"row align-items-center\">
                      <label class=\"form-control-label col-md-4 text-left text-lg-center\">{{ 'Show'|trans({}, 'Admin.Actions') }}</label>
                      <div class=\"col-md-8\">
                        <select id=\"show-modules\" class=\"filter\">
                          <option value=\"all\">{{ 'All modules'|trans }}&nbsp;</option>
                          {% for module in modules %}
                            <option value=\"{{ module.id }}\" {% if selectedModule == module.id %} selected=\"selected\" {% endif %}>{{ module.displayName }}</option>
                          {% endfor %}
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class=\"col-lg-6 mb-2\">
                    <div class=\"row align-items-center\">
                      <label class=\"form-control-label col-md-4 text-left text-lg-center\">{{ 'Search for a hook'|trans }}</label>
                      <div class=\"input-group col-md-8\">
                        <div class=\"input-group-prepend\">
                          <div class=\"input-group-text\">
                            <i class=\"material-icons\">search</i>
                          </div>
                        </div>
                        <input type=\"text\" class=\"form-control\" id=\"hook-search\" name=\"hook-search\" placeholder=\"\">
                      </div>
                    </div>
                  </div>
                </div>

                <p class=\"checkbox mt-3 mb-0\">
                  <label class=\"form-control-label\" for=\"hook-position\">
                    <input type=\"checkbox\" id=\"hook-position\"/>
                    <label class=\"selectbox\" for=\"hook-position\">
                      <i class=\"material-icons done\">done</i>
                    </label>
                    {{ 'Display non-positionable hooks'|trans }}
                  </label>
                </p>
              </form>
            </div>

            <form id=\"module-positions-form\" method=\"post\"
                  action=\"{{ path('admin_modules_positions_unhook') }}\"
                  data-update-url=\"{{ path('api_improve_design_positions_update') }}\"
                  data-togglestatus-url=\"{{ path('admin_modules_positions_toggle_status') }}\">
              {% for hook in hooks %}
                <section
                  class=\"hook-panel{% if not hook['position'] %} hook-position{% else %} hook-visible{% endif %}\" {% if not hook['position'] %} style=\"display:none;\" {% endif %}
                  data-hook-name=\"{{ hook['name'] }}\">
                  <a name=\"{{ hook['name'] }}\"></a>
                  <header class=\"hook-panel-header\">
                    <span class=\"hook-status\">
                      <input class=\"switch-input-md hook-switch-action\"
                             data-toggle=\"switch\"
                             data-hook-id=\"{{ hook['id_hook'] }}\"
                             type=\"checkbox\"
                             value=\"{{ hook['active'] }}\"
                             {{ hook['active'] ? 'checked=\"checked\"' : '' }}
                      />
                    </span>
                    <span class=\"hook-name\">{{ hook['name'] }}</span>
                    {% if hook['title'] is defined %}
                      <span class=\"help-box\" data-toggle=\"popover\" data-trigger=\"hover\" data-html=\"true\" data-content=\"{{ hook['title'] }}\" data-placement=\"top\">
 </span>
                    {% endif %}
                    <label class=\"badge badge-pill float-right\">
                      {% if hook['modules_count'] and isSingleShopContext %}
                        <input type=\"checkbox\" class=\"hook-checker\"
                               id=\"Ghook{{ hook['id_hook'] }}\"
                               data-hook-id=\"{{ hook['id_hook'] }}\"
                        />
                        <label class=\"selectbox\" for=\"Ghook{{ hook['id_hook'] }}\">
                          <i class=\"material-icons done\">done</i>
                        </label>
                      {% endif %}

                      {{ hook['modules_count'] }}
                      {{ ((hook['modules_count'] > 1) ? 'Modules' : 'Module')|trans({}, 'Admin.Global') }}
                    </label>

                    {% if hook['description'] is defined %}
                      <div class=\"hook_description\">{{ hook['description'] }}</div>
                    {% endif %}
                  </header>

                  {% if hook['modules_count'] %}
                    <section class=\"module-list{% if not hook['active'] %}-disabled{% endif %}\">
                      <ul class=\"list-unstyled{% if hook['modules_count'] > 1 %} sortable{% endif %}\">
                        {% for module in hook['modules']|filter(module => modules[module['id_module']] is defined) %}
                          {% set moduleInstance = modules[module['id_module']] %}
                          <li id=\"{{ hook['id_hook'] ~ '_' ~ moduleInstance.id }}\"
                              class=\"module-position-{{ moduleInstance.id }} module-item{% if hook['modules_count'] >= 2 %} draggable{% endif %}\">

                            <div class=\"module-column-select\">
                              <i class=\"material-icons drag_indicator\">drag_indicator</i>
                              <input type=\"checkbox\"
                                     id=\"selecterbox{{ hook['id_hook'] ~ '_' ~ moduleInstance.id }}\"
                                     data-hook-id=\"{{ hook['id_hook'] }}\"
                                     data-hook-module=\"{{ moduleInstance.name }}\"
                                     class=\"modules-position-checkbox hook{{ hook['id_hook'] }}\"
                                     name=\"unhooks[]\"
                                     value=\"{{ hook['id_hook'] ~ '_' ~ moduleInstance.id }}\"
                              />
                              <label class=\"selectbox\" for=\"selecterbox{{ hook['id_hook'] ~ '_' ~ moduleInstance.id }}\">
                                <i class=\"material-icons done\">done</i>
                              </label>
                            </div>

                            <div class=\"module-column-icon\">
                              <img src=\"{{ asset('../modules/' ~ moduleInstance.name ~ '/logo.png') }}\" alt=\"{{ moduleInstance.displayName|escape }}\"/>
                            </div>

                            <div class=\"module-column-infos\">
                              <span class=\"module-name\">
                                {{ moduleInstance.displayName|escape }}
                                {% if moduleInstance.version %}
                                  <small class=\"text-muted\">&nbsp;-&nbsp;{{ 'v%s'|format(moduleInstance.version) }}</small>
                                {% endif %}
                              </span>
                            </div>

                            <div class=\"module-column-description{% if not selectedModule and hook['modules_count'] > 1 %} hasColumnPosition{% endif %} d-none d-md-table-cell\">
                              <span class=\"module-description\">{{ moduleInstance.description|escape }}</span>
                            </div>

                            {% if not selectedModule and hook['modules_count'] > 1 %}
                              <div class=\"btn-toolbar text-center module-column-position{% if hook['modules_count'] >= 2 %} dragHandle{% endif %}\"
                                   id=\"td_{{ hook['id_hook'] ~ '_' ~ moduleInstance.id }}\">
                                <div class=\"btn-group\">
                                  <span class=\"index-position\">{{ loop.index }}</span>
                                </div>
                              </div>
                            {% endif %}

                            <div class=\"module-column-actions\">
                              <div class=\"btn-group\">
                                {% set linkParams = {
                                  id_module: moduleInstance.id,
                                  id_hook: hook['id_hook'],
                                  editGraft: 1
                                } %}
                                {% if selectedModule %}
                                  {% set linkParams = linkParams|merge({show_modules: selectedModule}) %}
                                {% endif %}

                                <a class=\"btn tooltip-link\" href=\"{{ getAdminLink('AdminModulesPositions', true, linkParams) }}\"
                                   aria-label=\"{{ 'Edit'|trans({}, 'Admin.Actions') }}\" title=\"{{ 'Edit'|trans({}, 'Admin.Actions') }}\">
                                  <i class=\"material-icons\">edit</i>
                                </a>

                                <a class=\"btn tooltip-link dropdown-toggle dropdown-toggle-dots dropdown-toggle-split no-rotate\"
                                   data-toggle=\"dropdown\"
                                   aria-haspopup=\"true\"
                                   aria-expanded=\"false\"
                                   data-reference=\"parent\">
                                </a>
                                <div class=\"dropdown-menu\">
                                  <a class=\"dropdown-item\" href=\"{{ path('admin_modules_positions_unhook', {moduleId: moduleInstance.id, hookId: hook['id_hook']}) }}\">
                                    <i class=\"material-icons\">indeterminate_check_box</i>
                                    {{ 'Unhook'|trans({}, 'Admin.Design.Feature') }}
                                  </a>
                                </div>
                              </div>
                            </div>

                            <div class=\"module-column-description d-block d-md-none w-100\">
                              <span class=\"module-description\">{{ moduleInstance.description|escape }}</span>
                            </div>
                          </li>
                        {% endfor %}
                      </ul>
                    </section>
                  {% endif %}
                </section>
              {% endfor %}

              <div id=\"unhook-button-position-bottom\">
                <button type=\"submit\" class=\"btn btn-default\" name=\"unhookform\">
                  <i class=\"material-icons\">indeterminate_check_box</i>
                  {{ 'Unhook the selection'|trans({}, 'Admin.Design.Feature') }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    {% else %}
      <p class=\"alert alert-info alert-can-move\">
        {{ 'Note that this page is available in a single shop context only. Switch context to work on it.'|trans({}, 'Admin.Notifications.Info') }}
      </p>
    {% endif %}
{% endblock %}

{% block javascripts %}
  {{ parent() }}
  <script src=\"{{ asset('themes/new-theme/public/improve_design_positions.bundle.js') }}\"></script>
{% endblock %}
", "@PrestaShop/Admin/Improve/Design/positions.html.twig", "C:\\xampp\\htdocs\\prestashop\\src\\PrestaShopBundle\\Resources\\views\\Admin\\Improve\\Design\\positions.html.twig");
    }
}
