<?php
/*
** Copyright (C) 2001-2026 Zabbix SIA
**
** This program is free software: you can redistribute it and/or modify it under the terms of
** the GNU Affero General Public License as published by the Free Software Foundation, version 3.
**
** This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
** without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
** See the GNU Affero General Public License for more details.
**
** You should have received a copy of the GNU Affero General Public License along with this program.
** If not, see <https://www.gnu.org/licenses/>.
**/


/**
 * @var CPartial $this
 * @var array $data
 */

$table = (new CTableInfo())->setHeadingColumn(0);

$header[] = $data['is_template_dashboard'] ? _('Host') : _('Hosts');

foreach ($data['items'] as $item_name => $item_data) {
	foreach ($item_data as $columns_data) {
		$header[] = (new CVertical($item_name))->setTitle($item_name);
	}
}

// --- Added for the URL column ---
$header[] = $data['inventory_column_name'];

$table->setHeader($header);

foreach ($data['hosts'] as $hostid => $host) {
	$name = (new CLinkAction($host['name']))->setMenuPopup(CMenuPopupHelper::getHost($hostid));
	$row = [(new CColHeader($name))->addClass(ZBX_STYLE_NOWRAP)];

	foreach ($data['items'] as $item_name => $columns_data) {
		foreach ($columns_data as $column_data) {
			if (array_key_exists($host['name'], $column_data)) {
				$item = $column_data[$host['name']];
				$row[] = getItemDataOverviewCell($item, $item['trigger']);
			}
			else {
				$row[] = new CCol();
			}
		}
	}

	// --- Added for the URL column: hyperlink that opens in a new tab. ---
	$url = trim((string) ($host['inventory_url'] ?? ''));

	$row[] = $url !== ''
		? (new CCol(
			(new CLink($url, $url))
				->setTarget('_blank')
				->setAttribute('rel', 'noopener noreferrer')
		))
		: new CCol();

	$table->addRow($row);
}

if ($data['has_hidden_data']) {
	$table->setFooter([
		(new CCol(_('Not all results are displayed. Please provide more specific search criteria.')))
			->setColSpan($table->getNumCols())
			->addClass(ZBX_STYLE_LIST_TABLE_FOOTER)
	]);
}

echo $table;
