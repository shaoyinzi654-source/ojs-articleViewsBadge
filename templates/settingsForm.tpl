{**
 * templates/settingsForm.tpl
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * Settings form for the articleViewsBadge plugin.
 *}
<script>
	$(function() {ldelim}
		$('#articleViewsBadgeSettingsForm').pkpHandler('$.pkp.controllers.form.AjaxFormHandler');
	{rdelim});
</script>

<form class="pkp_form" id="articleViewsBadgeSettingsForm" method="post" action="{url router=PKP\core\PKPApplication::ROUTE_COMPONENT op="manage" category="generic" plugin=$pluginName verb="settings" save=true}">
	{csrf}
	{include file="controllers/notification/inPlaceNotification.tpl" notificationId="articleViewsBadgeSettingsFormNotification"}

	<div id="description">{translate key="plugins.generic.articleViewsBadge.manager.settings.description"}</div>

	{fbvFormArea id="articleViewsBadgeSettingsFormArea"}
		{fbvElement type="checkbox" id="show_views" value=1 checked=$show_views label="plugins.generic.articleViewsBadge.manager.settings.show_views"}
		{fbvElement type="checkbox" id="show_downloads" value=1 checked=$show_downloads label="plugins.generic.articleViewsBadge.manager.settings.show_downloads"}
		{fbvElement type="checkbox" id="hide_if_empty" value=1 checked=$hide_if_empty label="plugins.generic.articleViewsBadge.manager.settings.hide_if_empty"}
	{/fbvFormArea}

	{fbvFormButtons}

	<p><span class="formRequired">{translate key="common.requiredField"}</span></p>
</form>
