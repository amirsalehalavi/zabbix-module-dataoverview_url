<?php declare(strict_types = 0);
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


namespace Modules\DataOverUrl\Includes;

use Zabbix\Widgets\CWidgetForm;
use Zabbix\Widgets\CWidgetField;

use Zabbix\Widgets\Fields\{
	CWidgetFieldCheckBox,
	CWidgetFieldMultiSelectGroup,
	CWidgetFieldMultiSelectHost,
	CWidgetFieldMultiSelectOverrideHost,
	CWidgetFieldRadioButtonList,
	CWidgetFieldSelect,
	CWidgetFieldTags,
	CWidgetFieldTextBox
};

/**
 * Data overview (+URL) widget form.
 */
class WidgetForm extends CWidgetForm {

	public function addFields(): self {
		return $this
			->addField($this->isTemplateDashboard()
				? null
				: new CWidgetFieldMultiSelectGroup('groupids', _('Host groups'))
			)
			->addField($this->isTemplateDashboard()
				? null
				: new CWidgetFieldMultiSelectHost('hostids', _('Hosts'))
			)
			->addField(
				(new CWidgetFieldRadioButtonList('evaltype', _('Item tags'), [
					TAG_EVAL_TYPE_AND_OR => _('And/Or'),
					TAG_EVAL_TYPE_OR => _('Or')
				]))->setDefault(TAG_EVAL_TYPE_AND_OR)
			)
			->addField(
				new CWidgetFieldTags('tags')
			)
			->addField(
				new CWidgetFieldCheckBox('show_suppressed', _('Show suppressed problems'))
			)
			->addField(
				(new CWidgetFieldRadioButtonList(
					'style',
					$this->isTemplateDashboard() ? _('Host location') : _('Hosts location'),
					[
						STYLE_LEFT => _('Left'),
						STYLE_TOP => _('Top')
					]
				))->setDefault(STYLE_LEFT)
			)
			->addField(
				new CWidgetFieldMultiSelectOverrideHost()
			)
			// --- Added for the URL column ---
			->addField(
				(new CWidgetFieldSelect('inventory_field', _('Inventory URL field'), $this->getInventoryFieldOptions()))
					->setDefault($this->getUrlAFieldNr())
					->setFlags(CWidgetField::FLAG_NOT_EMPTY)
			)
			->addField(
				(new CWidgetFieldTextBox('inventory_column_name', _('URL column name')))
					->setDefault(_('URL'))
			);
	}

	/**
	 * CWidgetFieldSelect stores its value as int32, so options must be keyed by the
	 * inventory field's numeric "nr", not by its string db_field name (e.g. 'url_a').
	 * WidgetView.php translates nr back to db_field via getHostInventories() when querying the API.
	 */
	private function getInventoryFieldOptions(): array {
		$options = [];

		foreach (getHostInventories() as $nr => $field) {
			$options[$nr] = $field['title'];
		}

		return $options;
	}

	private function getUrlAFieldNr(): int {
		foreach (getHostInventories() as $nr => $field) {
			if ($field['db_field'] === 'url_a') {
				return $nr;
			}
		}

		return 0;
	}
}
