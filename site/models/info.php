<?php
/*
 * @package Joomla
 * @copyright Copyright (C) 2005 Open Source Matters. All rights reserved.
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL, see LICENSE.php
 *
 * @component Phoca Gallery
 * @copyright Copyright (C) Jan Pavelka www.phoca.cz
 * @license http://www.gnu.org/copyleft/gpl.html GNU/GPL
 */

// Check to ensure this file is included in Joomla!
defined('_JEXEC') or die();
use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Factory;

jimport('joomla.application.component.model');
phocagalleryimport('phocagallery.access.access');

class PhocaGalleryModelInfo extends BaseDatabaseModel
{

	function __construct() {
		parent::__construct();
		$app	= Factory::getApplication();
		$id 	= $app->getInput()->get('id', 0, 'int');
		$this->setId((int)$id);
		//$post	= $app->getInput()->get('get');
	}

	function setId($id){
		$this->_id			= $id;
		$this->_data		= null;
	}

	function &getData() {
		// Load the Phoca gallery data
		if (!$this->_loadData()) {
			$this->_initData();
		}
		return $this->_data;
	}

	function _loadData() {
		$app	= Factory::getApplication();
		$user 		= Factory::getUser();
		// Lets load the content if it doesn't already exist
		if (empty($this->_data)) {
			// First try to get image data
			$query = 'SELECT a.title, a.filename, a.description, a.exto, a.extid, a.metakey, a.metadesc, c.access AS cataccess, c.accessuserid AS cataccessuserid,'
				.' CASE WHEN CHAR_LENGTH(c.alias) THEN CONCAT_WS(\':\', c.id, c.alias) ELSE c.id END as catslug,'
				.' CASE WHEN CHAR_LENGTH(a.alias) THEN CONCAT_WS(\':\', a.id, a.alias) ELSE a.id END as slug'
				.' FROM #__phocagallery AS a'
				.' LEFT JOIN #__phocagallery_categories AS c ON c.id = a.catid'
				.' WHERE a.id = '. (int) $this->_id
				.' AND a.published = 1 AND a.approved = 1 AND c.published = 1 AND c.approved = 1';
			$this->_db->setQuery($query, 0, 1);
			$this->_data 	= $this->_db->loadObject();
			if (!$this->_hasAccess($this->_data)) {
				$this->_data = null;
			} else {
				unset($this->_data->cataccess, $this->_data->cataccessuserid);
			}

			/*
			if (isset($image->description) && $image->description != '') {
				$this->_data['description'] = $image->description;
			} else {
				$this->_data['description'] = '';
			}*/

			return (boolean) $this->_data;
		}
		return true;
	}


	/*
	 * Image / category data are returned only if the category and the item are published and approved
	 * and the user has the access right (same rules as in the detail view)
	 */
	protected function _hasAccess($item) {
		if (empty($item)) {
			return false;
		}
		return PhocaGalleryAccess::canViewCategoryItem($item->cataccess, $item->cataccessuserid);
	}

	function _initData() {
		if (empty($this->_data)) {
			$this->_data	= '';
			return (boolean) $this->_data;
		}
		return true;
	}
}
?>
