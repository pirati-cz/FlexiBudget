<?php

declare(strict_types=1);

/**
 * This file is part of the FlexiBudget package
 *
 * https://github.com/pirati-cz/FlexiBudget
 *
 * (c) Vítězslav Dvořák <http://vitexsoftware.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FlexiBudget\Ui;

/**
 * jsTree view of the budget structure.
 */
class Tree extends \Ease\Html\DivTag
{
    public function __construct(string $id)
    {
        parent::__construct(null, ['id' => $id]);
    }

    public function finalize(): void
    {
        $page = \Ease\WebPage::singleton();
        $page->includeJavaScript('js/jstree.min.js');
        $page->includeCss('css/tree/default/style.css');
        $selector = '#'.$this->getTagID();
        $user = \Ease\Shared::user();
        $admin = $user instanceof \FlexiBudget\User && $user->isAdmin();
        $editable = $admin ? 'true' : 'false';
        $plugins = json_encode($admin ? ['state', 'dnd', 'contextmenu', 'wholerow'] : ['state', 'wholerow']);
        $page->addJavaScript(<<<JS
            const send = function (operation, data) {
                return $.post('treedatasource.php?operation=' + operation, data);
            };
            $('{$selector}')
                .jstree({
                    core: {
                        data: {url: 'treedatasource.php?operation=get_node', data: function (node) { return {id: node.id}; }},
                        check_callback: {$editable},
                        force_text: true,
                        themes: {responsive: false}
                    },
                    plugins: {$plugins}
                })
                .on('activate_node.jstree', function (e, data) {
                    const href = data.node.a_attr.href;
                    if (href && href !== '#') { window.location.href = href; }
                })
                .on('delete_node.jstree', function (e, data) {
                    send('delete_node', {id: data.node.id}).fail(function () { data.instance.refresh(); });
                })
                .on('create_node.jstree', function (e, data) {
                    send('create_node', {id: data.node.parent, position: data.position, text: data.node.text})
                        .done(function (d) { data.instance.set_id(data.node, d.id); })
                        .fail(function () { data.instance.refresh(); });
                })
                .on('rename_node.jstree', function (e, data) {
                    send('rename_node', {id: data.node.id, text: data.text}).fail(function () { data.instance.refresh(); });
                })
                .on('move_node.jstree', function (e, data) {
                    send('move_node', {id: data.node.id, parent: data.parent, position: data.position}).fail(function () { data.instance.refresh(); });
                })
                .on('copy_node.jstree', function (e, data) {
                    send('copy_node', {id: data.original.id, parent: data.parent, position: data.position}).always(function () { data.instance.refresh(); });
                });
            JS, null, true);
        parent::finalize();
    }
}
