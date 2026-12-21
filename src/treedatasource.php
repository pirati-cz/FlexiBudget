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

namespace FlexiBudget;

require_once __DIR__.'/init.php';

header('Content-Type: application/json; charset=utf-8');

function respond(mixed $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($data);

    exit;
}

$user = \Ease\Shared::user();

if (!method_exists($user, 'isLogged') || !$user->isLogged()) {
    respond(['error' => 'Forbidden'], 403);
}

$operation = (string) ($_GET['operation'] ?? '');
$request = $_POST + $_GET;
$id = (int) ($request['id'] ?? 0);
$parent = (int) ($request['parent'] ?? 0);
$position = isset($request['position']) ? (int) $request['position'] : null;
$text = trim((string) ($request['text'] ?? ''));
$tree = new TreeData();

// Everything which changes the tree has to be a POST request.
if ($operation !== 'get_node' && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(['error' => 'POST required'], 405);
}

// The tree is shared by all budgets.
if ($operation !== 'get_node' && !($user instanceof User && $user->isAdmin())) {
    respond(['error' => 'Forbidden'], 403);
}

try {
    switch ($operation) {
        case 'get_node':
            respond(array_map(static fn (array $node): array => [
                'id' => (int) $node['id'],
                'text' => (string) $node['nm'],
                'icon' => $node['icon'] ?: true,
                'a_attr' => ['href' => $node['url'] ?: '#'],
                'children' => (int) $node['rgt'] - (int) $node['lft'] > 1,
            ], $tree->getChildren($id)));

            // no break
        case 'create_node':
            respond(['id' => $tree->addNode($text === '' ? _('New node') : $text, '', '', $id, $position)]);

            // no break
        case 'rename_node':
            $tree->rename($id, $text);
            respond(['status' => 'OK']);

            // no break
        case 'move_node':
            $tree->move($id, $parent, $position);
            respond(['status' => 'OK']);

            // no break
        case 'copy_node':
            respond(['id' => $tree->copy($id, $parent, $position)]);

            // no break
        case 'delete_node':
            $tree->remove($id);
            respond(['status' => 'OK']);

            // no break
        default:
            respond(['error' => 'Unsupported operation'], 400);
    }
} catch (\InvalidArgumentException $exc) {
    respond(['error' => $exc->getMessage()], 400);
}
