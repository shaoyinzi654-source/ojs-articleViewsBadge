<?php
/**
 * @file plugins/generic/articleViewsBadge/ArticleViewsBadgePlugin.php
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * @class ArticleViewsBadgePlugin
 *
 * @brief Displays abstract views and file download counts on article pages.
 */

namespace APP\plugins\generic\articleViewsBadge;

use APP\core\Application;
use APP\template\TemplateManager;
use PKP\core\JSONMessage;
use PKP\linkAction\LinkAction;
use PKP\linkAction\request\AjaxModal;
use PKP\plugins\GenericPlugin;
use PKP\plugins\Hook;

class ArticleViewsBadgePlugin extends GenericPlugin
{
    public function register($category, $path, $mainContextId = null): bool
    {
        $success = parent::register($category, $path, $mainContextId);
        if ($success && !Application::isUnderMaintenance() && $this->getEnabled($mainContextId)) {
            Hook::add('Templates::Article::Details', [$this, 'injectDetails']);
        }
        return $success;
    }

    public function getDisplayName(): string
    {
        return __('plugins.generic.articleViewsBadge.displayName');
    }

    public function getDescription(): string
    {
        return __('plugins.generic.articleViewsBadge.description');
    }

    public function getActions($request, $verb)
    {
        $router = $request->getRouter();
        return array_merge(
            $this->getEnabled() ? [
                new LinkAction(
                    'settings',
                    new AjaxModal(
                        $router->url($request, null, null, 'manage', null, ['verb' => 'settings', 'plugin' => $this->getName(), 'category' => 'generic']),
                        $this->getDisplayName()
                    ),
                    __('manager.plugins.settings'),
                    null
                ),
            ] : [],
            parent::getActions($request, $verb)
        );
    }

    public function manage($args, $request)
    {
        switch ($request->getUserVar('verb')) {
            case 'settings':
                $context = $request->getContext();
                $templateMgr = TemplateManager::getManager($request);
                $templateMgr->registerPlugin('function', 'plugin_url', $this->smartyPluginUrl(...));

                $form = new ArticleViewsBadgeSettingsForm($this, $context->getId());

                if ($request->getUserVar('save')) {
                    $form->readInputData();
                    if ($form->validate()) {
                        $form->execute();
                        return new JSONMessage(true);
                    }
                } else {
                    $form->initData();
                }
                return new JSONMessage(true, $form->fetch($request));
        }
        return parent::manage($args, $request);
    }

    /**
     * Build the URL for a file shipped with this plugin.
     */
    protected function assetUrl($request, string $relative): string
    {
        return $request->getBaseUrl() . '/' . $this->getPluginPath() . '/' . $relative;
    }

    /**
     * Fetch one of this plugin's context settings, falling back to the
     * declared default before a manager has saved the settings form.
     */
    protected function setting($request, string $key)
    {
        $context = $request->getContext();
        $value = $this->getSetting($context ? $context->getId() : \PKP\core\PKPApplication::CONTEXT_ID_NONE, $key);
        if ($value === null || $value === '') {
            $defaults = $this->getDefaultSettings();
            if (array_key_exists($key, $defaults)) {
                return $defaults[$key];
            }
        }
        return $value;
    }

    /**
     * Default values for all settings, used until the settings form is saved.
     */
    public function getDefaultSettings(): array
    {
        return [
            'show_views' => true,
            'show_downloads' => true,
            'hide_if_empty' => true,
        ];
    }

    /**
     * Fetch a template shipped with this plugin, with variables assigned.
     */
    protected function fetchTemplate($templateMgr, string $name, array $vars = []): string
    {
        foreach ($vars as $k => $v) {
            $templateMgr->assign($k, $v);
        }
        return $templateMgr->fetch($this->getTemplateResource($name));
    }

    /**
     * True when the current request is a public frontend page.
     */
    protected function isFrontendPage($request): bool
    {
        $router = $request->getRouter();
        if (!$router instanceof \PKP\core\PKPPageRouter) {
            return false;
        }
        $page = $router->getRequestedPage($request);
        $backendPages = ['admin', 'manager', 'user', 'login', 'signout', 'profile', 'dashboard', 'submissions', 'payment', 'library', 'api', 'pages'];
        return !in_array($page, $backendPages, true);
    }

    /**
     * Add the views/downloads badge to the article details column.
     */
    public function injectDetails(string $hookName, array $args): bool
    {
        $output = &$args[2];
        $request = Application::get()->getRequest();
        $templateMgr = TemplateManager::getManager($request);
        $article = $templateMgr->getTemplateVars('article');
        $context = $request->getContext();
        if (!$article || !$article->getCurrentPublication() || !$context) {
            return Hook::CONTINUE;
        }
        try {
            $totals = (new \APP\services\StatsPublicationService())
                ->getTotalsByType($article->getId(), $context->getId(), null, null);
        } catch (\Throwable $e) {
            return Hook::CONTINUE;
        }
        $views = (int) $totals['abstract'];
        $downloads = (int) $totals['pdf'] + (int) $totals['html'] + (int) $totals['other'] + (int) $totals['suppFileViews'];
        if ((bool) $this->setting($request, 'hide_if_empty') && $views === 0 && $downloads === 0) {
            return Hook::CONTINUE;
        }
        $parts = [];
        if ((bool) $this->setting($request, 'show_views')) {
            $parts[] = '👁 <b>' . $views . '</b> ' . htmlspecialchars(__('plugins.generic.articleViewsBadge.ui.views'), ENT_QUOTES, 'UTF-8');
        }
        if ((bool) $this->setting($request, 'show_downloads')) {
            $parts[] = '⬇ <b>' . $downloads . '</b> ' . htmlspecialchars(__('plugins.generic.articleViewsBadge.ui.downloads'), ENT_QUOTES, 'UTF-8');
        }
        if (empty($parts)) {
            return Hook::CONTINUE;
        }
        $markup = '<div class="otk-views-badge">' . implode(' <span aria-hidden="true">·</span> ', $parts) . '</div>';
        $output .= $this->fetchTemplate($templateMgr, 'detailsBox.tpl', [
            'pMarkup' => $markup,
            'pCssUrl' => $this->assetUrl($request, 'css/style.css'),
            'pJsUrl' => '',
            'pConfig' => '{}',
            'pCfgName' => 'OjsArticleViewsBadge',
        ]);
        return Hook::CONTINUE;
    }

}

if (!PKP_STRICT_MODE) {
    class_alias('\APP\plugins\generic\articleViewsBadge\ArticleViewsBadgePlugin', '\ArticleViewsBadgePlugin');
}
