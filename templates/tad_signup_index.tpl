<div class="mod-tad_signup">
    <{* toolbar 為 PHP 產生的 HTML，不 escape *}>
    <{$toolbar|default:''}>
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>
