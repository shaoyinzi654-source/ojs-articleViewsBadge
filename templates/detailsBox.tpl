{**
 * templates/detailsBox.tpl
 *
 * Copyright (c) 2026 Bugles (shaoyinzi654-source)
 * Distributed under the GNU GPL v3. For full terms see the file LICENSE.
 *
 * Injection point for the articleViewsBadge plugin article-page output.
 *}
{$pMarkup}
{if $pCssUrl}<link rel="stylesheet" href="{$pCssUrl|escape}">{/if}
{if $pJsUrl}<script>window.{$pCfgName} = {$pConfig};</script>
<script src="{$pJsUrl|escape}" defer></script>{/if}
