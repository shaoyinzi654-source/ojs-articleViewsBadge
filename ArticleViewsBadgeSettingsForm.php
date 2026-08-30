<?php
/**
 * @file plugins/generic/articleViewsBadge/ArticleViewsBadgeSettingsForm.php
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * @class ArticleViewsBadgeSettingsForm
 *
 * @brief Settings form for the articleViewsBadge plugin.
 */

namespace APP\plugins\generic\articleViewsBadge;

use APP\template\TemplateManager;
use PKP\form\Form;

class ArticleViewsBadgeSettingsForm extends Form
{
    /** @var int */
    public $_contextId;

    /** @var object */
    public $_plugin;

    public function __construct($plugin, $contextId)
    {
        $this->_contextId = $contextId;
        $this->_plugin = $plugin;

        parent::__construct($plugin->getTemplateResource('settingsForm.tpl'));


        $this->addCheck(new \PKP\form\validation\FormValidatorPost($this));
        $this->addCheck(new \PKP\form\validation\FormValidatorCSRF($this));
    }

    public function initData()
    {
        $this->_data = [
			'show_views' => (bool) $this->_plugin->getSetting($this->_contextId, 'show_views'),
			'show_downloads' => (bool) $this->_plugin->getSetting($this->_contextId, 'show_downloads'),
			'hide_if_empty' => (bool) $this->_plugin->getSetting($this->_contextId, 'hide_if_empty'),
        ];
        parent::initData();
    }

    public function readInputData()
    {
        $this->readUserVars([
			'show_views',
			'show_downloads',
			'hide_if_empty',
        ]);
    }

    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign('pluginName', $this->_plugin->getName());
        return parent::fetch($request, $template, $display);
    }

    public function execute(...$functionArgs)
    {
			$this->_plugin->updateSetting($this->_contextId, 'show_views', (bool) $this->getData('show_views'), 'bool');
			$this->_plugin->updateSetting($this->_contextId, 'show_downloads', (bool) $this->getData('show_downloads'), 'bool');
			$this->_plugin->updateSetting($this->_contextId, 'hide_if_empty', (bool) $this->getData('hide_if_empty'), 'bool');
        parent::execute(...$functionArgs);
    }
}

if (!PKP_STRICT_MODE) {
    class_alias('\APP\plugins\generic\articleViewsBadge\ArticleViewsBadgeSettingsForm', '\ArticleViewsBadgeSettingsForm');
}
